<?php

namespace App\Controllers;

use App\Models\SettingModel;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn') === true) {
            $role = strtolower(trim((string) session()->get('role')));
            if ($role === 'petugas') {
                return redirect()->to('/petugas/dashboard');
            }
            if ($role === 'user') {
                return redirect()->to('/dashboard');
            }
        }

        $settingModel = new SettingModel();
        $settings     = $settingModel->getSettingsArray();

        if (isset($settings['maintenance_mode']) && $settings['maintenance_mode'] == '1') {
            return view('maintenance_view');
        }

        $db            = \Config\Database::connect();
        $beritaTerbaru = $db->tableExists('berita')
            ? $db->table('berita')->orderBy('id', 'DESC')->limit(3)->get()->getResultArray()
            : [];

        return view('home/index', [
            'title'          => 'Home - BPJS Kesehatan',
            'settings'       => $settings,
            'berita_terbaru' => $beritaTerbaru,
        ]);
    }
}