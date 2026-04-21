<?php

declare(strict_types=1);

namespace App\Services\Notice;

use App\Models\NoticeRecord;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class NoticeSendService
{
    public function __construct(
        private readonly KeepconDispatchClient $keepcon,
    ) {}

    /**
     * @param  array<string, mixed>  $payload  JSON object forwarded to the device (title/body/extra)
     */
    public function send(
        int $extId,
        string $dk,
        string $subject,
        string $content,
        array $payload,
        ?int $idemKey = null,
    ): NoticeRecord {
        if ($extId < 1) {
            throw new RuntimeException('ext_id must be a positive integer.');
        }
        $dk = trim($dk);
        if ($dk === '') {
            throw new RuntimeException('dk is required.');
        }
        if ($content === '' && $subject === '' && $payload === []) {
            throw new RuntimeException('At least one of subject, content, or payload fields is required.');
        }

        return DB::transaction(function () use ($extId, $dk, $subject, $content, $payload, $idemKey): NoticeRecord {
            $mergedPayload = $payload;
            if ($subject !== '') {
                $mergedPayload['title'] = $subject;
            }
            if ($content !== '') {
                $mergedPayload['body'] = $content;
            }

            /** @var NoticeRecord $record */
            $record = NoticeRecord::query()->create([
                'ext_id' => $extId,
                'dk' => $dk,
                'subject' => $subject,
                'content' => $content,
                'idem_key' => $idemKey,
                'status' => 0,
                'provider_msg' => '',
                'keepcon_msg_id' => 0,
                'keepcon_seq' => 0,
            ]);

            $idemForKeepcon = $record->idem_key !== null ? (string) $record->idem_key : null;

            try {
                $out = $this->keepcon->dispatchToDevice($dk, $mergedPayload, $idemForKeepcon);
            } catch (\Throwable $e) {
                $record->status = 0;
                $record->provider_msg = $e->getMessage();
                $record->save();

                throw $e;
            }

            $record->status = 1;
            $record->provider_msg = 'ok';
            $record->keepcon_msg_id = isset($out['msg_id']) ? (int) $out['msg_id'] : 0;
            $record->keepcon_seq = isset($out['seq']) ? (int) $out['seq'] : 0;
            $record->save();

            return $record;
        });
    }
}
