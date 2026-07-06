<?php

namespace App\Services;

use App\Models\ChangeLog;
use Illuminate\Support\Facades\Auth;

class ChangeLogService
{
    public function log(string $tabel, string|int|null $recordId, string $aksi, ?array $dataLama, ?array $dataBaru): void
    {
        $adminId = Auth::guard('sanctum')->id() ?? Auth::guard('web')->id();

        ChangeLog::create([
            'admin_id'  => $adminId,
            'tabel'     => $tabel,
            'record_id' => (string) $recordId,
            'aksi'      => $aksi,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
        ]);
    }

    public function logTambah(string $tabel, array $dataBaru, $recordId = null): void
    {
        $this->log($tabel, $recordId ?? ($dataBaru['id'] ?? null), 'tambah', null, $dataBaru);
    }

    public function logUbah(string $tabel, $recordId, array $dataLama, array $dataBaru): void
    {
        $this->log($tabel, $recordId, 'ubah', $dataLama, $dataBaru);
    }

    public function logHapus(string $tabel, $recordId, array $dataLama): void
    {
        $this->log($tabel, $recordId, 'hapus', $dataLama, null);
    }
}
