<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Tiketin;
use RuntimeException;

class PaymentController extends BaseController
{
    /** Customer memilih metode bayar -> buat payment Pending -> diarahkan ke "gateway" */
    public function store()
    {
        if (! $this->validate(['booking_code' => 'required|alpha_dash|max_length[30]', 'method' => 'required'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        try {
            $payment = (new PaymentService())->create(
                (string) $this->request->getPost('booking_code'),
                $this->userId(),
                (string) $this->request->getPost('method')
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        if ($payment['payment_method'] === 'manual') {
            return redirect()->to('/customer/bookings/' . $this->request->getPost('booking_code'))
                ->with('success', 'Silakan transfer sesuai nominal, lalu tunggu verifikasi admin.');
        }

        // Di produksi: redirect ke halaman pembayaran gateway (Snap Midtrans, Xendit invoice, dll)
        return redirect()->to('/payment-sim/' . $payment['payment_reference']);
    }

    /**
     * Endpoint webhook. Tidak pakai sesi login & dikecualikan dari CSRF,
     * keamanannya dari signature HMAC + pencocokan data + idempotency.
     */
    public function webhook()
    {
        $raw       = (string) $this->request->getBody();
        $signature = (string) $this->request->getHeaderLine('X-Signature');

        $result = (new PaymentService())->handleNotification($raw, $signature);

        return $this->response->setStatusCode($result['http'])->setJSON(['status' => $result['status']]);
    }

    // ---------------------------------------------------------------------
    // SIMULATOR payment gateway (pengganti sandbox Midtrans/Xendit untuk latihan).
    // Otomatis mati di production.
    // ---------------------------------------------------------------------

    private function findOwnPayment(string $reference): array
    {
        if (ENVIRONMENT === 'production' || ! config(Tiketin::class)->enableMockGateway) {
            throw PageNotFoundException::forPageNotFound();
        }
        $payment = model(PaymentModel::class)
            ->select('payments.*, bookings.booking_code, bookings.user_id')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->where(['payments.payment_reference' => $reference, 'bookings.user_id' => $this->userId()])
            ->first();
        if (! $payment) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $payment;
    }

    public function simulator(string $reference)
    {
        return view('payments/simulator', ['title' => 'Simulasi Pembayaran', 'payment' => $this->findOwnPayment($reference)]);
    }

    public function simulate(string $reference)
    {
        $payment = $this->findOwnPayment($reference);
        $status  = $this->request->getPost('status') === 'failed' ? 'failed' : 'paid';

        // Bangun notifikasi persis seperti yang akan dikirim gateway, lalu tanda tangani
        $service = new PaymentService();
        $raw     = json_encode([
            'event_id'  => 'evt_' . bin2hex(random_bytes(8)),
            'reference' => $payment['payment_reference'],
            'status'    => $status,
            'amount'    => (int) round((float) $payment['amount']),
        ]);
        $result = $service->handleNotification($raw, $service->sign($raw));

        $msg = $result['status'] === 'paid'
            ? ['success', 'Pembayaran berhasil! E-ticket sudah terbit.']
            : ['error', 'Status pembayaran: ' . $result['status']];

        return redirect()->to('/customer/bookings/' . $payment['booking_code'])->with($msg[0], $msg[1]);
    }
}
