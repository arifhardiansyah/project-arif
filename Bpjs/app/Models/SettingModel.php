<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    public const CACHE_KEY = 'bpjs_site_settings_all';
    public const CACHE_TTL = 300; // 5 menit

    protected $table          = 'site_settings';
    protected $primaryKey     = 'id';
    protected $allowedFields  = ['setting_key', 'setting_value'];
    protected $allowCallbacks = true;
    protected $afterInsert    = ['invalidateCacheCallback'];
    protected $afterUpdate    = ['invalidateCacheCallback'];
    protected $afterDelete    = ['invalidateCacheCallback'];

    public function getSettingsArray(): array
    {
        try {
            $cache  = \Config\Services::cache();
            $cached = $cache->get(self::CACHE_KEY);
            if (is_array($cached)) {
                return $cached;
            }
        } catch (\Throwable $e) {
            log_message('warning', 'SettingModel cache read dilewati: ' . $e->getMessage());
        }

        $settings = $this->findAll();
        $result   = [];
        foreach ($settings as $s) {
            if (isset($s['setting_key'])) {
                $result[(string) $s['setting_key']] = (string) ($s['setting_value'] ?? '');
            }
        }

        try {
            \Config\Services::cache()->save(self::CACHE_KEY, $result, self::CACHE_TTL);
        } catch (\Throwable $e) {
            log_message('warning', 'SettingModel cache write dilewati: ' . $e->getMessage());
        }

        return $result;
    }

    public function setSetting(string $key, string $value): void
    {
        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            $this->update($existing['id'], ['setting_value' => $value]);
        } else {
            $this->insert(['setting_key' => $key, 'setting_value' => $value]);
        }

        $this->clearSettingsCache();
    }

    public function clearSettingsCache(): void
    {
        try {
            \Config\Services::cache()->delete(self::CACHE_KEY);
        } catch (\Throwable $e) {
            log_message('warning', 'SettingModel cache delete dilewati: ' . $e->getMessage());
        }
    }

    protected function invalidateCacheCallback(array $data): array
    {
        $this->clearSettingsCache();
        return $data;
    }
}