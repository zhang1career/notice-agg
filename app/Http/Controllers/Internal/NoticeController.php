<?php

declare(strict_types=1);

namespace App\Http\Controllers\Internal;

use App\Components\ApiResponse;
use App\Http\Concerns\LogsHandledApiRequests;
use App\Http\Controllers\Controller;
use App\Models\NoticeRecord;
use App\Services\Notice\NoticeSendService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final class NoticeController extends Controller
{
    use LogsHandledApiRequests;

    public function __construct(
        private readonly NoticeSendService $noticeSendService,
    ) {}

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ext_id' => 'required|integer|min:1',
            'dk' => 'required|string|max:128',
            'subject' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'payload' => 'nullable|array',
            'idem_key' => 'nullable|integer',
        ]);

        $subject = trim((string) ($validated['subject'] ?? ''));
        $content = (string) ($validated['content'] ?? '');
        /** @var array<string, mixed> $payload */
        $payload = $validated['payload'] ?? [];

        if ($subject === '' && $content === '' && $payload === []) {
            throw ValidationException::withMessages([
                'payload' => 'At least one of subject, content, or payload is required.',
            ]);
        }

        $reqId = (string) ($request->header('X-Request-Id') ?: '');

        $record = $this->noticeSendService->send(
            (int) $validated['ext_id'],
            (string) $validated['dk'],
            $subject,
            $content,
            $payload,
            array_key_exists('idem_key', $validated) && $validated['idem_key'] !== null
                ? (int) $validated['idem_key']
                : null,
        );

        $this->logHandledApiRequest($request, [
            'notice_id' => $record->id,
            'ext_id' => $record->ext_id,
            'dk' => $record->dk,
        ]);

        return response()->json(ApiResponse::ok([
            'notice_id' => $record->id,
            'ext_id' => $record->ext_id,
            'dk' => $record->dk,
            'status' => $record->status,
            'keepcon_msg_id' => $record->keepcon_msg_id,
            'keepcon_seq' => $record->keepcon_seq,
        ], '', $reqId));
    }

    public function records(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        $perPage = (int) ($validated['per_page'] ?? 20);
        $paginator = NoticeRecord::query()
            ->orderByDesc('id')
            ->paginate($perPage);

        $reqId = (string) ($request->header('X-Request-Id') ?: '');

        return response()->json(ApiResponse::ok([
            'items' => $paginator->items(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ], '', $reqId));
    }
}
