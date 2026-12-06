<?php

namespace App\Services;

use App\Models\User;

class RbacService
{
    public const ALLOWED_LEVELS = ['penuh', 'baca', 'none'];

    public static function defaultMatrix(): array
    {
        return [
            ['key' => 'rbac',            'label' => 'Manajemen Pengguna (RBAC)', 'admin' => 'penuh', 'ahli_gizi' => 'none',  'locked_admin' => true],
            ['key' => 'data_menu',       'label' => 'Data Menu (CRUD)',          'admin' => 'penuh', 'ahli_gizi' => 'baca',  'locked_admin' => false],
            ['key' => 'bahan_baku',      'label' => 'Bahan Baku (CRUD)',         'admin' => 'penuh', 'ahli_gizi' => 'none',  'locked_admin' => false],
            ['key' => 'penerima_porsi',  'label' => 'Penerima & Porsi (CRUD)',   'admin' => 'penuh', 'ahli_gizi' => 'none',  'locked_admin' => false],
            ['key' => 'jadwal_tahap',    'label' => 'Jadwal & Pencatatan Tahap', 'admin' => 'penuh', 'ahli_gizi' => 'none',  'locked_admin' => false],
            ['key' => 'prediksi_risiko', 'label' => 'Prediksi Risiko',           'admin' => 'penuh', 'ahli_gizi' => 'baca',  'locked_admin' => false],
            ['key' => 'kpi_mingguan',    'label' => 'KPI Mingguan',              'admin' => 'penuh', 'ahli_gizi' => 'baca',  'locked_admin' => false],
            ['key' => 'data_gizi',       'label' => 'Data Gizi TKPI (CRUD)',     'admin' => 'none',  'ahli_gizi' => 'penuh', 'locked_admin' => false],
            ['key' => 'validasi_menu',   'label' => 'Validasi & Publikasi Menu', 'admin' => 'none',  'ahli_gizi' => 'penuh', 'locked_admin' => false],
            ['key' => 'hitung_gizi',     'label' => 'Hitung & Validasi Gizi',    'admin' => 'none',  'ahli_gizi' => 'penuh', 'locked_admin' => false],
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
            }
        }
        unset($row);

        return $defaults;
    }

    public static function getRoleDefaults(string $role): array
    {
        $matrix = self::getRoleMatrix();
        $roleKey = in_array($role, ['admin', 'ahli_gizi'], true) ? $role : null;
        $result = [];

        foreach ($matrix as $row) {
            $result[$row['key']] = $roleKey ? ($row[$roleKey] ?? 'none') : 'none';
        }

        return $result;
    }

    public static function getUserPermissions(User $user): array
    {
        return self::getRoleDefaults($user->role);
    }

    /**
     * Kembalikan daftar module key yang berhak membuka route ini (OR untuk route gabungan seperti gizi.hitung.validasi).
     *
     * @return list<string>
     */
    public static function resolveModulesFromRoute(?string $routeName): array
    {
        if (!$routeName) {
            return [];
        }

        if ($routeName === 'gizi.hitung.validasi') {
            return ['hitung_gizi', 'validasi_menu'];
        }

        $single = self::resolveModuleFromRoute($routeName);
        return $single !== null ? [$single] : [];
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
        if ($routeName === 'gizi.dashboard' || str_starts_with($routeName, 'gizi.data.')) {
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
}

