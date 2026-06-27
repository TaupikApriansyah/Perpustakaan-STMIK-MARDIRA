<?php

namespace App\Imports;

use App\Models\Anggota;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MahasiswaImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public int $created = 0;
    public int $updated = 0;
    public int $skipped = 0;

    /**
     * Daftar error per baris yang bisa ditampilkan di halaman admin.
     *
     * @var array<int, string>
     */
    public array $errors = [];

    /**
     * Kolom wajib pada file import. Urutan kolom tidak harus sama,
     * tetapi nama header wajib tersedia.
     *
     * @var array<int, string>
     */
    private array $requiredHeaders = [
        'nama',
        'nim',
        'kelas',
        'program_studi',
    ];

    public function collection(Collection $rows): void
    {
        $rows = $rows->filter(function ($row) {
            return collect($row)->filter(fn ($value) => $this->clean($value) !== null)->isNotEmpty();
        })->values();

        if ($rows->isEmpty()) {
            throw new \RuntimeException('File import kosong. Isi minimal satu baris data mahasiswa.');
        }

        $this->validateHeader($rows->first());

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // heading berada di baris 1
            $row = $this->normalizeRow($row);

            $nim = $this->value($row, ['nim']);
            $nama = $this->value($row, ['nama', 'nama_mahasiswa', 'name']);

            if (!$nim || !$nama) {
                $this->skip($rowNumber, 'Nama dan NIM wajib diisi.');
                continue;
            }

            $kelas = $this->value($row, ['kelas', 'class', 'tingkat']);
            $programStudi = $this->value($row, ['program_studi', 'prodi', 'jurusan']);

            if (!$kelas || !$programStudi) {
                $this->skip($rowNumber, 'Kelas dan program studi wajib diisi.');
                continue;
            }

            // Kolom berikut tidak wajib di file import sederhana.
            // Sistem tetap mengisinya otomatis agar fitur scan KTM/OCR tetap bisa validasi ke database.
            $nomorKtm = $this->value($row, ['nomor_ktm', 'no_ktm', 'ktm']) ?: $nim;
            $kodeKtm = $this->value($row, ['kode_ktm', 'barcode_ktm', 'rfid_ktm', 'kode']) ?: $nim;
            $fakultas = $this->value($row, ['fakultas']) ?: '-';
            $alamat = $this->value($row, ['alamat']) ?: '-';
            $noTelp = $this->value($row, ['no_telp', 'telepon', 'phone', 'hp']) ?: '-';
            $status = $this->normalizeStatus($this->value($row, ['status_mahasiswa', 'status']) ?: 'aktif');

            $data = [
                'nama' => $nama,
                'nim' => $nim,
                'kelas' => $kelas,
                'nomor_ktm' => $nomorKtm,
                'kode_ktm' => $kodeKtm,
                'program_studi' => $programStudi,
                'fakultas' => $fakultas,
                'alamat' => $alamat,
                'no_telp' => $noTelp,
                'status_mahasiswa' => $status,
            ];

            try {
                $existing = Anggota::query()
                    ->where('nim', $nim)
                    ->orWhere('kode_ktm', $kodeKtm)
                    ->orWhere('nomor_ktm', $nomorKtm)
                    ->first();

                if ($existing) {
                    $existing->update($data);
                    $this->updated++;
                } else {
                    Anggota::create($data);
                    $this->created++;
                }
            } catch (\Throwable $e) {
                $this->skip($rowNumber, 'Gagal menyimpan data: ' . $e->getMessage());
            }
        }
    }

    private function validateHeader(Collection $firstRow): void
    {
        $headers = collect($firstRow->keys())
            ->map(fn ($key) => $this->normalizeKey($key))
            ->filter()
            ->values()
            ->all();

        $missing = array_values(array_diff($this->requiredHeaders, $headers));

        if (!empty($missing)) {
            throw new \RuntimeException(
                'Format kolom import belum sesuai. Kolom wajib yang belum ada: ' . implode(', ', $missing) .
                '. Gunakan template import mahasiswa yang tersedia di halaman admin.'
            );
        }
    }

    private function normalizeRow(Collection $row): Collection
    {
        return $row->mapWithKeys(function ($value, $key) {
            return [$this->normalizeKey($key) => $this->clean($value)];
        });
    }

    private function normalizeKey($key): string
    {
        return Str::of((string) $key)
            ->trim()
            ->lower()
            ->replace(['-', '.', '/', '\\'], '_')
            ->replaceMatches('/\s+/', '_')
            ->replaceMatches('/_+/', '_')
            ->toString();
    }

    private function value(Collection $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            $normalizedKey = $this->normalizeKey($key);
            if ($row->has($normalizedKey) && $row[$normalizedKey] !== null && $row[$normalizedKey] !== '') {
                return $row[$normalizedKey];
            }
        }

        return null;
    }

    private function clean($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_numeric($value)) {
            $value = number_format((float) $value, 0, '', '');
        }

        $value = trim((string) $value);
        $value = str_replace(["\xc2\xa0", "\u{00A0}"], ' ', $value);
        $value = preg_replace('/\s+/', ' ', $value);
        $value = trim($value);

        if (preg_match('/^(.+)\.0$/', $value, $match)) {
            $value = $match[1];
        }

        return $value === '' ? null : $value;
    }

    private function normalizeStatus(?string $status): string
    {
        $status = mb_strtolower(trim((string) $status));

        return in_array($status, ['nonaktif', 'tidak aktif', 'inactive', '0', 'false', 'no'], true)
            ? 'nonaktif'
            : 'aktif';
    }

    private function skip(int $rowNumber, string $reason): void
    {
        $this->skipped++;
        $this->errors[] = "Baris {$rowNumber}: {$reason}";
    }
}
