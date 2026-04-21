<?php

declare(strict_types=1);

namespace App\Services\Notice;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Outbound HTTP to service_foundation keepcon: POST /api/keepcon/internal/messages
 */
final class KeepconDispatchClient
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed> Success data (msg_id, seq, device_key, status)
     */
    public function dispatchToDevice(
        string $deviceKey,
        array $payload,
        ?string $idempotencyKey = null,
    ): array {
        $base = (string) config('notice.keepcon.base_url');
        $accessKey = (string) config('notice.keepcon.access_key');
        if ($base === '' || $accessKey === '') {
            throw new RuntimeException('Keepcon base URL or access_key is not configured.');
        }

        $url = $base.'/api/keepcon/internal/messages';
        $body = [
            'access_key' => $accessKey,
            'device_key' => $deviceKey,
            'payload' => $payload,
        ];
        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $body['idempotency_key'] = $idempotencyKey;
        }

        $timeout = max(1, (int) config('notice.keepcon.timeout_seconds', 10));

        try {
            $response = Http::acceptJson()
                ->timeout($timeout)
                ->asJson()
                ->post($url, $body);
        } catch (\Throwable $e) {
            throw new RuntimeException('Keepcon request failed: '.$e->getMessage(), 0, $e);
        }

        if (! $response->successful()) {
            $preview = $response->body();
            if (strlen($preview) > 512) {
                $preview = substr($preview, 0, 512).'…';
            }

            throw new RuntimeException('Keepcon HTTP '.$response->status().': '.$preview);
        }

        $json = $response->json();
        if (! is_array($json)) {
            throw new RuntimeException('Keepcon returned non-JSON body.');
        }

        $code = $json['errorCode'] ?? -1;
        if ((int) $code !== 0) {
            $msg = (string) ($json['message'] ?? 'keepcon error');

            throw new RuntimeException($msg);
        }

        $data = $json['data'] ?? null;
        if (! is_array($data)) {
            throw new RuntimeException('Keepcon success envelope missing data.');
        }

        return $data;
    }
}
