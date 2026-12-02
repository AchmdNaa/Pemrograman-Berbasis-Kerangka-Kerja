<?php

namespace App\Controllers;

use App\Services\QRCodeService;
use App\Services\TicketService;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use Dompdf\Options;

/** FR-045 .. FR-051 */
class ETicketController extends BaseController
{
    public function index()
    {
        return view('tickets/index', ['title' => 'Tiket Saya', 'tickets' => (new TicketService())->forUser($this->userId())]);
    }

    private function findTicket(string $code): array
    {
        $ticket = (new TicketService())->findForUser($code, $this->userId());
        if (! $ticket) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $ticket;
    }

    public function show(string $code)
    {
        $ticket = $this->findTicket($code);

        return view('tickets/show', [
            'title'  => 'E-Ticket ' . $ticket['ticket_code'],
            'ticket' => $ticket,
            'qr'     => (new QRCodeService())->dataUri($ticket['qr_token']),
        ]);
    }

    public function pdf(string $code)
    {
        $ticket = $this->findTicket($code);
        $html   = view('tickets/pdf', ['ticket' => $ticket, 'qr' => (new QRCodeService())->dataUri($ticket['qr_token'], 220)]);

        $options = new Options();
        $options->setIsRemoteEnabled(false); // jangan izinkan Dompdf fetch URL luar (cegah SSRF)
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $ticket['ticket_code'] . '.pdf"')
            ->setBody($dompdf->output());
    }
}
