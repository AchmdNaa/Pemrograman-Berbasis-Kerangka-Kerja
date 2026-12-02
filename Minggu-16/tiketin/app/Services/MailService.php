<?php

namespace App\Services;

/**
 * Pengiriman email (FR-004 reset password, FR-050 e-ticket).
 * Gagal kirim TIDAK boleh menggagalkan transaksi, jadi semua error hanya dicatat ke log.
 */
class MailService
{
    private function send(string $to, string $subject, string $html, array $attachments = []): bool
    {
        $email = service('email', null, false); // instance baru tiap kirim
        $email->setFrom(config('Email')->fromEmail ?: 'no-reply@tiketin.test', config('Email')->fromName ?: 'TIKETIN');
        $email->setTo($to);
        $email->setSubject($subject);
        $email->setMailType('html');
        $email->setMessage($html);
        foreach ($attachments as $name => $content) {
            $email->attach($content, 'attachment', $name, 'application/pdf');
        }

        try {
            $ok = $email->send(false);
        } catch (\Throwable $e) {
            $ok = false;
        }
        if (! $ok) {
            log_message('warning', 'Email ke {to} gagal dikirim: {subject}', ['to' => $to, 'subject' => $subject]);
        }

        return $ok;
    }

    public function sendResetLink(string $to, string $name, string $url): bool
    {
        return $this->send($to, 'Reset password TIKETIN', view('emails/reset_password', ['name' => $name, 'url' => $url]));
    }

    /** Kirim semua e-ticket sebuah booking (PDF terlampir) ke email pemesan */
    public function sendTickets(int $bookingId): bool
    {
        $tickets = (new TicketService())->baseQuery()->where('b.id', $bookingId)->get()->getResultArray();
        if (! $tickets) {
            return false;
        }

        $qr  = new QRCodeService();
        $pdf = new PdfService();
        $attachments = [];
        foreach ($tickets as $t) {
            $attachments[$t['ticket_code'] . '.pdf'] = $pdf->render(
                view('tickets/pdf', ['ticket' => $t, 'qr' => $qr->dataUri($t['qr_token'], 220)]),
                'A5'
            );
        }

        return $this->send(
            $tickets[0]['attendee_email'],
            'E-ticket ' . $tickets[0]['event_name'],
            view('emails/tickets', ['tickets' => $tickets]),
            $attachments
        );
    }
}
