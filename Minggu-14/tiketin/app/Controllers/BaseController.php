<?php

namespace App\Controllers;

use App\Models\EventModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        $this->helpers = ['form', 'url', 'tiketin', 'setting'];
        parent::initController($request, $response, $logger);
    }

    protected function userId(): int
    {
        return (int) session('user_id');
    }

    protected function role(): string
    {
        return (string) session('role');
    }

    /**
     * ID event yang boleh diakses user login. null = semua (admin).
     * Dipakai untuk membatasi data organizer/officer ke event miliknya.
     */
    protected function scopedEventIds(): ?array
    {
        if ($this->role() === 'admin') {
            return null;
        }

        return array_map('intval', array_column(
            model(EventModel::class)->accessibleBy($this->userId(), $this->role())->select('events.id')->findAll(),
            'id'
        ));
    }
}
