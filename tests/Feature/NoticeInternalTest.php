<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class NoticeInternalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'notice.internal.participant_token' => 'test-internal-token',
            'notice.keepcon.base_url' => 'http://foundation.test',
            'notice.keepcon.access_key' => 'caller-ak',
            'notice.keepcon.timeout_seconds' => 5,
        ]);

        Http::fake([
            'http://foundation.test/api/keepcon/internal/messages' => Http::response([
                'data' => [
                    'msg_id' => 100,
                    'seq' => 2,
                    'device_key' => 'device-one',
                    'status' => 0,
                ],
                'errorCode' => 0,
                'message' => '',
            ], 200),
        ]);
    }

    public function test_send_notice_ok(): void
    {
        $response = $this->postJson('/internal/notice/send', [
            'ext_id' => 9001,
            'dk' => 'device-one',
            'subject' => 'Hi',
            'content' => 'Body',
            'payload' => ['k' => 'v'],
        ], [
            'X-Internal-Token' => 'test-internal-token',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('errorCode', 0)
            ->assertJsonPath('data.ext_id', 9001)
            ->assertJsonPath('data.keepcon_msg_id', 100)
            ->assertJsonPath('data.keepcon_seq', 2);

        Http::assertSent(function (Request $request) {
            $body = json_decode($request->body(), true);

            return $request->url() === 'http://foundation.test/api/keepcon/internal/messages'
                && is_array($body)
                && ($body['access_key'] ?? '') === 'caller-ak'
                && ($body['device_key'] ?? '') === 'device-one'
                && ($body['payload']['title'] ?? '') === 'Hi'
                && ($body['payload']['body'] ?? '') === 'Body'
                && ($body['payload']['k'] ?? '') === 'v';
        });
    }

    public function test_forbidden_without_token(): void
    {
        $this->postJson('/internal/notice/send', [
            'ext_id' => 1,
            'dk' => 'd',
            'content' => 'x',
        ])->assertForbidden();
    }

    public function test_validation_requires_content_or_payload(): void
    {
        $this->postJson('/internal/notice/send', [
            'ext_id' => 1,
            'dk' => 'd',
            'subject' => '',
            'content' => '',
            'payload' => [],
        ], [
            'X-Internal-Token' => 'test-internal-token',
        ])->assertStatus(422);
    }
}
