<?php

namespace App\Services;

use App\Models\User;

class RbacService
{
    public const ALLOWED_LEVELS = ['penuh', 'baca', 'none'];

    public static function defaultMatrix(): array
    {
        return [
            ['key' => 'rbac',            'label' => 'Manajemen Pengguna (RBAC)', 'admin' => 'penuh', 'ahli_gizi' => 'none',  'publik' => 'none', 'locked_admin' => true],
            ['key' => 'data_menu',       'label' => 'Data Menu (CRUD)',          'admin' => 'penuh', 'ahli_gizi' => 'baca',  'publik' => 'none', 'locked_admin' => false],
            ['key' => 'bahan_baku',      'label' => 'Bahan Baku (CRUD)',         'admin' => 'penuh', 'ahli_gizi' => 'none',  'publik' => 'none', 'locked_admin' => false],
            ['key' => 'penerima_porsi',  'label' => 'Penerima & Porsi (CRUD)',   'admin' => 'penuh', 'ahli_gizi' => 'none',  'publik' => 'none', 'locked_admin' => false],
            ['key' => 'jadwal_tahap',    'label' => 'Jadwal & Pencatatan Tahap', 'admin' => 'penuh', 'ahli_gizi' => 'none',  'publik' => 'none', 'locked_admin' => false],
            ['key' => 'prediksi_risiko', 'label' => 'Prediksi Risiko',           'admin' => 'penuh', 'ahli_gizi' => 'baca',  'publik' => 'none', 'locked_admin' => false],
            ['key' => 'kpi_mingguan',    'label' => 'KPI Mingguan',              'admin' => 'penuh', 'ahli_gizi' => 'baca',  'publik' => 'none', 'locked_admin' => false],
            ['key' => 'data_gizi',       'label' => 'Data Gizi TKPI (CRUD)',     'admin' => 'none',  'ahli_gizi' => 'penuh', 'publik' => 'none', 'locked_admin' => false],
            ['key' => 'validasi_menu',   'label' => 'Validasi & Publikasi Menu', 'admin' => 'none',  'ahli_gizi' => 'penuh', 'publik' => 'none', 'locked_admin' => false],
            ['key' => 'hitung_gizi',     'label' => 'Hitung & Validasi Gizi',    'admin' => 'none',  'ahli_gizi' => 'penuh', 'publik' => 'none', 'locked_admin' => false],
            ['key' => 'portal_publik',   'label' => 'Portal Publik (QR, Alur)',  'admin' => 'baca',  'ahli_gizi' => 'baca',  'publik' => 'baca', 'locked_admin' => false],
        ];
    }

    public static function getRoleMatrix(): array
    {
        $defaults = self::defaultMatrix();
        $path = storage_path('app/rbac_permissions.json');
        if (!file_exists($path)) {
            return $defaults;
        }

        $saved = json_decode((string) file_get_contents($path), true);
        if (!is_array($saved)) {
            return $defaults;
        }

        foreach ($defaults as &$row) {
            $k = $row['key'];
            if (isset($saved[$k]) && is_array($saved[$k])) {
                if (!$row['locked_admin'] && isset($saved[$k]['admin']) && in_array($saved[$k]['admin'], self::ALLOWED_LEVELS, true)) {
                    $row['admin'] = $saved[$k]['admin'];
                }
                if (isset($saved[$k]['ahli_gizi']) && in_array($saved[$k]['ahli_gizi'], self::ALLOWED_LEVELS, true)) {
                    $row['ahli_gizi'] = $saved[$k]['ahli_gizi'];
                }
                if (isset($saved[$k]['publik']) && in_array($saved[$k]['publik'], self::ALLOWED_LEVELS, true)) {
                    $row['publik'] = $saved[$k]['publik'];
                }
            }
        }
        unset($row);

        return $defaults;
    }

    public static function getRoleDefaults(string $role): array
    {
        $matrix = self::getRoleMatrix();
        $roleKey = in_array($role, ['admin', 'ahli_gizi', 'publik'], true) ? $role : 'publik';
        $result = [];

        foreach ($matrix as $row) {
            $result[$row['key']] = $row[$roleKey] ?? 'none';
        }

        return $result;
    }

    public static function getAllUserOverrides(): array
    {
        $path = storage_path('app/rbac_user_permissions.json');
        if (!file_exists($path)) {
            return [];
        }

        $saved = json_decode((string) file_get_contents($path), true);
        return is_array($saved) ? $saved : [];
    }

    public static function hasCustomPermissions(int $userId): bool
    {
        $all = self::getAllUserOverrides();
        return isset($all[(string) $userId]) && is_array($all[(string) $userId]) && count($all[(string) $userId]) > 0;
    }

    public static function getUserPermissions(User $user): array
    {
        $defaults = self::getRoleDefaults($user->role);
        $all = self::getAllUserOverrides();
        $userKey = (string) $user->id;

        if (!isset($all[$userKey]) || !is_array($all[$userKey])) {
            return $defaults;
        }

        foreach ($defaults as $moduleKey => $defaultLevel) {
            $override = $all[$userKey][$moduleKey] ?? null;
            if (is_string($override) && in_array($override, self::ALLOWED_LEVELS, true)) {
                $defaults[$moduleKey] = $override;
            }
        }

        return $defaults;
    }

    public static function saveUserPermissions(User $user, array $inputPermissions, bool $lockSelfRbac = false): array
    {
        $roleDefaults = self::getRoleDefaults($user->role);
        $resolved = [];
        $hasDifference = false;

        foreach ($roleDefaults as $moduleKey => $defaultLevel) {
            if ($lockSelfRbac && $moduleKey === 'rbac' && $user->role === 'admin') {
                $val = 'penuh';
            } else {
                $candidate = $inputPermissions[$moduleKey] ?? $defaultLevel;
                $val = in_array($candidate, self::ALLOWED_LEVELS, true) ? $candidate : $defaultLevel;
            }

            $resolved[$moduleKey] = $val;
            if ($val !== $defaultLevel) {
                $hasDifference = true;
            }
        }

        $all = self::getAllUserOverrides();
        $userKey = (string) $user->id;

        if ($hasDifference) {
            $all[$userKey] = $resolved;
        } else {
            unset($all[$userKey]);
        }

        self::writeUserOverrides($all);

        return $resolved;
    }

    public static function deleteUserPermissions(int $userId): void
    {
        $all = self::getAllUserOverrides();
        $userKey = (string) $userId;
        if (isset($all[$userKey])) {
            unset($all[$userKey]);
            self::writeUserOverrides($all);
        }
    }

    public static function resolveModuleFromRoute(?string $routeName): ?string
    {
        if (!$routeName) {
            return null;
        }

        if (str_starts_with($routeName, 'admin.rbac.')) {
            return 'rbac';
        }
        if (str_starts_with($routeName, 'admin.menu.') || $routeName === 'gizi.menu.lihat') {
            return 'data_menu';
        }
        if (str_starts_with($routeName, 'admin.bahan.')) {
            return 'bahan_baku';
        }
        if (str_starts_with($routeName, 'admin.penerima.')) {
            return 'penerima_porsi';
        }
        if (str_starts_with($routeName, 'admin.jadwal.') || str_starts_with($routeName, 'admin.tahap.')) {
            return 'jadwal_tahap';
        }
        if (str_starts_with($routeName, 'admin.prediksi.') || $routeName === 'gizi.prediksi.lihat') {
            return 'prediksi_risiko';
        }
        if (str_starts_with($routeName, 'admin.kpi.') || $routeName === 'gizi.kpi.lihat') {
            return 'kpi_mingguan';
        }
        if (str_starts_with($routeName, 'gizi.data.')) {
            return 'data_gizi';
        }
        if (in_array($routeName, ['gizi.hitung.validasi', 'gizi.porsi.simpan'], true)) {
            return 'hitung_gizi';
        }
        if (in_array($routeName, ['gizi.validasi.process', 'gizi.publikasi.process', 'gizi.tarik.publikasi'], true)) {
            return 'validasi_menu';
        }

        return null;
    }

    private static function writeUserOverrides(array $data): void
    {
        $dir = storage_path('app');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $path = $dir . DIRECTORY_SEPARATOR . 'rbac_user_permissions.json';
        if (empty($data)) {
            if (file_exists($path)) {
                unlink($path);
            }
            return;
        }

        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
    }
}

