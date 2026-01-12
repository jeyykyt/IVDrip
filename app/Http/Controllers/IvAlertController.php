<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class IvAlertController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'device_id'    => 'required|string',   // e.g. "bed-1"
            'status'       => 'required|string',   // e.g. "LEVEL_CRITICAL", "BLOCKED_HW", "EXPECTED_CHANGED"
            'dpm'          => 'nullable|numeric',  // current drip rate (DPM)
            'fluid_ml'     => 'nullable|numeric',  // current fluid volume in mL
            'expected_dpm' => 'nullable|numeric',  // configured/expected DPM
            'tube'         => 'nullable|string',   // "BLOCKED" or "UNBLOCKED"
        ]);

        $deviceId = $data['device_id'];
        $status   = $data['status'];

        /**
         * ===== DEDUPE: tube BLOCK/UNBLOCK alerts =====
         * If we receive two alerts for the same device & same resulting tube state
         * (BLOCKED or UNBLOCKED) within a short window, drop the second one.
         *
         * This protects you from:
         *  - firmware sending BLOCKED_WEB
         *  - footer/global monitor also sending BLOCKED_HW
         * for the same toggle.
         */
        if (in_array($status, ['BLOCKED_HW', 'UNBLOCKED_HW', 'BLOCKED_WEB', 'UNBLOCKED_WEB'], true)) {
            // Decide the resulting tube state for this alert
            $tubeState = !empty($data['tube']) ? strtoupper($data['tube']) : null;
            if (!$tubeState) {
                $tubeState = str_contains($status, 'BLOCKED') ? 'BLOCKED' : 'UNBLOCKED';
            }

            $dedupeKey = "iv_last_tube_{$deviceId}";
            $now       = microtime(true);

            $last = Cache::get($dedupeKey);
            if (
                $last &&
                isset($last['state'], $last['time']) &&
                $last['state'] === $tubeState &&
                ($now - $last['time']) < 3  // 3-second window
            ) {
                // Duplicate → do NOT send another SMS
                return response()->json([
                    'message'    => 'Duplicate tube toggle alert suppressed',
                    'device_id'  => $deviceId,
                    'payload'    => $data,
                    'suppressed' => true,
                ], 200);
            }

            Cache::put($dedupeKey, ['state' => $tubeState, 'time' => $now], 60);
        }

        // Map each device/bed to a nurse phone number
        $phoneMap = [
            'bed-0' => '639667483618', // PROTOTYPE
            'bed-1' => '639667483618',
            'bed-2' => '639667483618',
            'bed-3' => '639667483618',
            'bed-4' => '639667483618',
            'bed-5' => '639667483618',
        ];



        $phone = $phoneMap[$deviceId] ?? null;

        if (!$phone) {
            return response()->json([
                'message'   => 'No phone assigned to this device',
                'device_id' => $deviceId,
            ], 200);
        }

        // Build SMS message and send to Semaphore
        $msg    = $this->buildMessage($data);
        $result = $this->sendToSemaphore($phone, $msg);

        // ===== DB LOG: store this alert in iv_alerts =====
        DB::table('iv_alerts')->insert([
            'device_id'          => $deviceId,
            'status'             => $status,
            'dpm'                => $data['dpm']          ?? null,
            'fluid_ml'           => $data['fluid_ml']     ?? null,
            'expected_dpm'       => $data['expected_dpm'] ?? null,
            'tube'               => $data['tube']         ?? null,
            'semaphore_response' => json_encode($result),
            'event_time_s'       => round(microtime(true), 3),
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return response()->json([
            'message'   => 'Alert received',
            'device_id' => $deviceId,
            'payload'   => $data,
            'sms'       => $result,
        ], 200);
    }

    /**
     * Build SMS text based on status + extra fields.
     */
    private function buildMessage(array $data): string
    {
        $device = $data['device_id'];
        $status = $data['status'];

        $base = "IV ALERT ({$device}): ";

        switch ($status) {
            // === fluid-level statuses ===
            case 'LEVEL_WARNING':
                $base .= '[WARNING] low level.';
                break;

            case 'LEVEL_CRITICAL':
                $base .= '[CRITICAL] very low level.';
                break;

            case 'LEVEL_DEAD':
                $base .= '[DEAD] no fluid detected.';
                break;

            // === tube block/unblock with origin ===
            case 'BLOCKED_HW':
                $base .= 'TUBE BLOCKED in the hardware.';
                break;

            case 'UNBLOCKED_HW':
                $base .= 'TUBE UNBLOCKED in the hardware.';
                break;

            case 'BLOCKED_WEB':
                $base .= 'TUBE BLOCKED in the web.';
                break;

            case 'UNBLOCKED_WEB':
                $base .= 'TUBE UNBLOCKED in the web.';
                break;

            // === expected DPM changed ===
            case 'EXPECTED_CHANGED':
                $val  = $data['expected_dpm'] ?? null;
                $base .= $val !== null
                    ? "DPM changed to {$val}."
                    : 'DPM changed.';
                break;

            case 'SYSTEM_RESET':
                $base .= 'System  has been reset.';
                break;

            // === backwards-compat statuses ===
            case 'LOW_DRIP':
                $base .= 'Drip rate below threshold.';
                break;

            case 'CRITICAL_LOW':
                $base .= 'CRITICAL: drip rate very low.';
                break;

            case 'BOTTLE_EMPTY':
                $base .= 'Bottle nearing empty.';
                break;

            case 'NO_WATER':
                $base .= 'No water detected in drip chamber.';
                break;

            case 'OCCLUSION':
                $base .= 'Possible line occlusion detected.';
                break;

            case 'OCCLUSION_RESOLVED':
                $base .= 'Occlusion resolved. Flow restored.';
                break;

            default:
                $base .= "Status: {$status}.";
                break;
        }

        // === Details block (Fluid, DPM, Expected, Tube) ===
        $lines = [];

        if (array_key_exists('fluid_ml', $data)) {
            $lines[] = "Fluid: {$data['fluid_ml']} mL";
        }

        if (array_key_exists('dpm', $data)) {
            $lines[] = "Current DPM: {$data['dpm']}";
        }

        if (array_key_exists('expected_dpm', $data)) {
            $lines[] = "Expected DPM: {$data['expected_dpm']}";
        }

        // Tube line only for level + expected-change + reset
        $tube = !empty($data['tube']) ? strtoupper($data['tube']) : null;
        $statusesWithTubeLine = [
            'LEVEL_WARNING',
            'LEVEL_CRITICAL',
            'LEVEL_DEAD',
            'EXPECTED_CHANGED',
            'SYSTEM_RESET',
        ];
        if ($tube && in_array($status, $statusesWithTubeLine, true)) {
            $lines[] = "Tube: {$tube}";
        }

        if ($lines) {
            $base .= "\n" . implode("\n", $lines);
        }

        return $base;
    }

    /**
     * Call Semaphore API and return decoded JSON response.
     */
    private function sendToSemaphore(string $phone, string $message): array
    {
        $client = new Client();

        // Normalize 09xxxxxxxxx → 639xxxxxxxxx
        if (str_starts_with($phone, '09')) {
            $phone = '63' . substr($phone, 1);
        }

        try {
            $response = $client->post('https://api.semaphore.co/api/v4/messages', [
                'form_params' => [
                    'apikey'     => env('SEMAPHORE_API_KEY'),
                    'number'     => $phone,
                    'message'    => $message,
                    'sendername' => env('SEMAPHORE_SENDER', 'IVSYSTEM'),
                ],
                'timeout' => 10,
            ]);

            $body    = (string) $response->getBody();
            $decoded = json_decode($body, true) ?? [];

            \Log::info('Semaphore SMS', [
                'phone'    => $phone,
                'status'   => $response->getStatusCode(),
                'response' => $decoded,
            ]);

            return $decoded;
        } catch (\Throwable $e) {
            \Log::error('Semaphore SMS error', [
                'phone'   => $phone,
                'message' => $message,
                'error'   => $e->getMessage(),
            ]);

            return [
                'error'   => true,
                'message' => $e->getMessage(),
            ];
        }
    }
}
