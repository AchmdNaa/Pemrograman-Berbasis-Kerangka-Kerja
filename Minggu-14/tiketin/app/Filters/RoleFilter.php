<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Role-Based Access Control (FR-006).
 * Pemakaian di Routes: ['filter' => 'role:admin,organizer']
 *
 * Catatan: filter ini hanya cek ROLE. Cek KEPEMILIKAN data (organizer cuma boleh
 * edit event miliknya) tetap dilakukan di controller/model -> EventModel::canAccess().
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $allowed = (array) $arguments;
        if (! in_array(session()->get('role'), $allowed, true)) {
            return service('response')->setStatusCode(403)
                ->setBody(view('errors/forbidden'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
