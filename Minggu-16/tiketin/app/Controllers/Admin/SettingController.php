<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

/**
 * Settings (PRD 9.3): konfigurasi aplikasi. Disimpan di tabel `settings`
 * lewat library resmi codeigniter4/settings, default-nya dari app/Config/Tiketin.php.
 * Secret (webhookSecret, password DB) TIDAK boleh diatur dari sini, tetap di .env.
 */
class SettingController extends BaseController
{
    private const KEYS = ['appName', 'supportEmail', 'bankAccount', 'adminFee', 'bookingTtlMinutes'];

    public function index()
    {
        helper('setting');
        $values = [];
        foreach (self::KEYS as $k) {
            $values[$k] = setting('Tiketin.' . $k);
        }

        return view('admin/settings', ['title' => 'Pengaturan', 'values' => $values]);
    }

    public function update()
    {
        $rules = [
            'appName'           => 'required|max_length[50]',
            'supportEmail'      => 'required|valid_email',
            'bankAccount'       => 'required|max_length[100]',
            'adminFee'          => 'required|is_natural|less_than_equal_to[100000]',
            'bookingTtlMinutes' => 'required|is_natural_no_zero|greater_than_equal_to[5]|less_than_equal_to[1440]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $v = $this->validator->getValidated();
        $settings = service('settings');
        foreach (self::KEYS as $k) {
            $value = in_array($k, ['adminFee', 'bookingTtlMinutes'], true) ? (int) $v[$k] : $v[$k];
            $settings->set('Tiketin.' . $k, $value);
        }
        model(ActivityLogModel::class)->log('settings.update', 'Ubah pengaturan aplikasi');

        return redirect()->back()->with('success', 'Pengaturan disimpan.');
    }
}
