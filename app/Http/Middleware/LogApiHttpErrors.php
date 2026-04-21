<?php

namespace App\Http\Middleware;

use App\Components\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * 记录 api / internal 非 2xx；可选择将 5xx JSON 替换为可控文案。
 */
class LogApiHttpErrors
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $path = $request->path();
        if (! str_starts_with($path, 'api/') && ! str_starts_with($path, 'internal/')) {
            return $response;
        }

        $status = $response->getStatusCode();
        if ($status < 400) {
            return $response;
        }

        $reqId = $request->header('X-Request-Id') ?: bin2hex(random_bytes(8));

        if (config('notice.api.log_http_errors', true)) {
            $level = $status >= 500 ? 'error' : 'warning';
            Log::log($level, 'api http error', [
                'path' => $request->path(),
                'method' => $request->method(),
                'status' => $status,
                '_req_id' => $reqId,
                'response_preview' => $this->contentPreview($response),
            ]);
        }

        if (
            $status >= 500
            && config('notice.api.normalize_5xx_json_body', false)
        ) {
            $message = (string) config('notice.api.normalize_5xx_message', '服务器内部错误');

            return response()->json(
                ApiResponse::error(2, $message, $reqId),
                $status
            );
        }

        return $response;
    }

    private function contentPreview(Response $response): string
    {
        $content = $response->getContent();
        if (! is_string($content)) {
            return '';
        }
        if (strlen($content) > 2048) {
            return substr($content, 0, 2048).'…';
        }

        return $content;
    }
}
