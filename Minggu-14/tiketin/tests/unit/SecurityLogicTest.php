<?php

use App\Services\PaymentService;
use App\Services\TicketService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Tiketin;

/**
 * Unit test logika keamanan yang tidak butuh database (PRD 12.1 Payment & Check-in, 12.4 Security).
 * Jalankan: vendor/bin/phpunit --no-coverage
 */
final class SecurityLogicTest extends CIUnitTestCase
{
    private function payment(): PaymentService
    {
        $config                = new Tiketin();
        $config->webhookSecret = 'secret-untuk-test';

        return new PaymentService(null, $config);
    }

    public function testSignatureHmacSha256(): void
    {
        $body = '{"event_id":"evt_1","reference":"PAY-1","status":"paid","amount":505000}';
        $this->assertSame(hash_hmac('sha256', $body, 'secret-untuk-test'), $this->payment()->sign($body));
    }

    public function testSignatureBerubahKalauPayloadDiubah(): void
    {
        $p = $this->payment();
        // Penyerang mengubah nominal -> signature lama tidak cocok lagi
        $this->assertNotSame(
            $p->sign('{"amount":505000}'),
            $p->sign('{"amount":5000}')
        );
    }

    public function testPayloadRusakDitolakSebelumSentuhDatabase(): void
    {
        $this->assertSame(['http' => 400, 'status' => 'invalid_payload'], $this->payment()->handleNotification('bukan json', 'x'));
        $this->assertSame(['http' => 400, 'status' => 'invalid_payload'], $this->payment()->handleNotification('{"status":"paid"}', 'x'));
    }

    /** Token QR yang formatnya salah (termasuk payload SQL injection) langsung ditolak */
    public function testFormatTokenQrTidakValid(): void
    {
        $svc = new TicketService();
        foreach (["' OR 1=1 --", '123', str_repeat('g', 64), '<script>alert(1)</script>'] as $bad) {
            $r = $svc->checkIn($bad, 1, 1);
            $this->assertFalse($r['ok']);
            $this->assertStringContainsString('Format QR', $r['message']);
        }
    }
}
