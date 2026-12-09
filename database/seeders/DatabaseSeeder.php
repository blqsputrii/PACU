<?php

namespace Database\Seeders;

use App\Models\Banding;
use App\Models\Evidence;
use App\Models\KlaimReward;
use App\Models\MonthlyLeaderboard;
use App\Models\PenutupanPeriode;
use App\Models\PointRule;
use App\Models\PointsLedger;
use App\Models\Prospect;
use App\Models\ProspectActivity;
use App\Models\PropertyCategory;
use App\Models\Role;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    private Carbon $sekarang;

    private Collection $aturan;

    private int $nomorBukti = 0;

    private array $riwayatPoin = [];

    public function run(): void
    {
        mt_srand(20261209);
        $this->sekarang = Carbon::now();

        Model::unguard();

        DB::transaction(function () {
            Role::create(['nama_role' => 'Admin']);
            Role::create(['nama_role' => 'Pegawai']);

            [$admins, $pegawai] = $this->seedUser();
            $kategori = $this->seedKategori();
            $this->seedAturanPoin($kategori);
            $this->seedProspek($pegawai, $kategori, $admins);
            $this->seedKlaimReward($pegawai, $admins);
            $this->seedPenutupanPeriode($admins);
        });

        Model::reguard();
        mt_srand();
    }

    private function seedUser(): array
    {
        $awal = $this->sekarang->copy()->subMonths(4);

        $admins = collect([
            ['Admin PACU', 'admin@gmail.com'],
            ['Admin Verifikator', 'admin2@gmail.com'],
        ])->map(fn ($a) => User::create([
            'nama' => $a[0],
            'email' => $a[1],
            'password' => 'password123',
            'status_aktif' => true,
            'id_role' => User::ROLE_ADMIN,
            'created_at' => $awal,
            'updated_at' => $awal,
        ]));

        $daftar = [
            ['Pegawai', 'pegawai@gmail.com', 7, 0.75, 0.45, 0],
            ['Vivi', 'vivi@gmail.com', 9, 0.88, 0.70, 3],
            ['Lavie', 'lavie@gmail.com', 8, 0.82, 0.55, 1],
            ['Tasya', 'tasya@gmail.com', 7, 0.70, 0.40, 2],
            ['Rizky', 'rizky@gmail.com', 9, 0.90, 0.80, 3],
            ['Dewi', 'dewi@gmail.com', 7, 0.72, 0.50, 0],
            ['Budi', 'budi@gmail.com', 7, 0.62, 0.30, 2],
            ['Siti', 'siti@gmail.com', 8, 0.84, 0.60, 1],
        ];

        $pegawai = collect($daftar)->map(function ($p, $i) {
            $dibuat = $this->sekarang->copy()->subMonths(4)->addDays($i);

            $user = User::create([
                'nama' => $p[0],
                'email' => $p[1],
                'password' => 'password123',
                'status_aktif' => true,
                'id_role' => User::ROLE_PEGAWAI,
                'created_at' => $dibuat,
                'updated_at' => $dibuat,
            ]);

            return (object) [
                'user' => $user,
                'jumlah' => $p[2],
                'peluangSetuju' => $p[3],
                'biasDeal' => $p[4],
                'favorit' => $p[5],
            ];
        });

        return [$admins, $pegawai];
    }

    private function seedKategori(): Collection
    {
        $dibuat = $this->sekarang->copy()->subMonths(4);

        return collect(['Agent Jual Properti', 'Agent Jual Kost', 'Agent Jual Tanah', 'Agent Jual Rumah'])
            ->map(fn ($nama) => PropertyCategory::create([
                'nama_kategori' => $nama,
                'created_at' => $dibuat,
                'updated_at' => $dibuat,
            ]));
    }

    private function seedAturanPoin(Collection $kategori): void
    {
        $dibuat = $this->sekarang->copy()->subMonths(4);

        $daftar = [
            [null, 'merespon', 'Agen Merespon', 100],
            [null, 'survey', 'Agen Survey', 150],
            [null, 'deal', 'Agen Deal', 250],
            [2, 'deal', 'Agen Deal Tanah', 350],
            [3, 'deal', 'Agen Deal Rumah', 300],
        ];

        foreach ($daftar as [$idx, $kunci, $label, $nilai]) {
            PointRule::create([
                'kunci_aktivitas' => $kunci,
                'label_aktivitas' => $label,
                'nilai_poin' => $nilai,
                'id_kategori' => $idx === null ? null : $kategori[$idx]->id_kategori,
                'created_at' => $dibuat,
                'updated_at' => $dibuat,
            ]);
        }

        $this->aturan = PointRule::all();
    }

    private function seedProspek(Collection $pegawai, Collection $kategori, Collection $admins): void
    {
        $namaTerpakai = [];

        foreach ($pegawai as $p) {
            foreach ($this->buatTanggalProspek($p->jumlah) as $tanggal) {
                $this->buatSatuProspek($p, $tanggal, $kategori, $admins, $namaTerpakai);
            }
        }
    }

    private function buatTanggalProspek(int $jumlah): array
    {
        $hasil = [];

        foreach ([2, 1, 0] as $mundur) {
            $hasil[] = $this->tanggalAcakDiBulan($mundur);
        }

        for ($i = count($hasil); $i < $jumlah; $i++) {
            $hasil[] = $this->tanggalAcakDiBulan($this->pilihBerbobot([2 => 30, 1 => 40, 0 => 30]));
        }

        usort($hasil, fn ($a, $b) => $a->timestamp <=> $b->timestamp);

        return $hasil;
    }

    private function tanggalAcakDiBulan(int $mundur): Carbon
    {
        $awal = $this->sekarang->copy()->subMonthsNoOverflow($mundur)->startOfMonth();
        $akhir = $mundur === 0 ? $this->sekarang->copy()->startOfDay() : $awal->copy()->endOfMonth()->startOfDay();
        $selisih = max(0, $awal->diffInDays($akhir));

        return $awal->copy()->addDays(mt_rand(0, (int) $selisih))->startOfDay();
    }

    private function buatSatuProspek(object $p, Carbon $tanggal, Collection $kategori, Collection $admins, array &$namaTerpakai): void
    {
        $user = $p->user;
        $kat = $this->peluang(0.45) ? $kategori[$p->favorit] : $kategori[mt_rand(0, $kategori->count() - 1)];
        $kota = $this->pilihKota();
        $namaAgen = $this->namaAgenUnik($namaTerpakai);
        [$merespon, $survey, $deal] = $this->pilihAktivitas($p->biasDeal);
        $poin = $this->hitungPoin($merespon, $survey, $deal, $kat->id_kategori);
        $dibuat = $this->waktuDiHari($tanggal);

        $prospek = Prospect::create([
            'tanggal_prospek' => $tanggal->toDateString(),
            'domisili' => $kota[0],
            'nama_agen' => $namaAgen,
            'no_telp_agen' => $this->noHp(),
            'no_telp_kantor' => $kota[1].str_pad((string) mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT),
            'id_user' => $user->id_user,
            'id_kategori' => $kat->id_kategori,
            'created_at' => $dibuat,
            'updated_at' => $dibuat,
        ]);

        ProspectActivity::create([
            'is_merespon' => $merespon,
            'is_survey' => $survey,
            'is_deal' => $deal,
            'poin_sementara' => $poin,
            'id_prospek' => $prospek->id_prospek,
            'created_at' => $dibuat,
            'updated_at' => $dibuat,
        ]);

        [$namaFile, $pathFile] = $this->buatBukti($namaAgen, $tanggal, $kat->nama_kategori, $merespon, $survey, $deal);

        Evidence::create([
            'nama_file' => $namaFile,
            'path_file' => $pathFile,
            'id_prospek' => $prospek->id_prospek,
            'created_at' => $dibuat,
            'updated_at' => $dibuat,
        ]);

        $status = $this->tentukanStatus($p, $dibuat);
        $admin = $admins[mt_rand(0, $admins->count() - 1)];

        if ($status === 'Pending') {
            Verification::create([
                'status' => 'Pending',
                'id_prospek' => $prospek->id_prospek,
                'created_at' => $dibuat,
                'updated_at' => $dibuat,
            ]);

            return;
        }

        $waktuVerif = $this->waktuVerifikasi($dibuat);

        Verification::create([
            'status' => $status,
            'catatan' => $status === 'Approved'
                ? $this->pilih([null, null, 'Bukti valid', 'Sesuai data', 'OK'])
                : $this->pilih([
                    'Bukti tidak jelas atau buram',
                    'Nomor telepon agen tidak valid',
                    'Agen sudah pernah dicatat sebelumnya',
                    'Screenshot tidak menunjukkan percakapan dengan agen',
                    'Aktivitas survey tidak terbukti pada bukti',
                    'Tanggal pada bukti tidak sesuai',
                ]),
            'waktu_verifikasi' => $waktuVerif,
            'id_prospek' => $prospek->id_prospek,
            'id_user' => $admin->id_user,
            'created_at' => $dibuat,
            'updated_at' => $waktuVerif,
        ]);

        if ($status === 'Approved') {
            $this->catatPoin($user, $poin, 'Prospek '.$namaAgen.' disetujui', $waktuVerif, $prospek->id_prospek);

            return;
        }

        $this->buatBanding($prospek, $user, $admins, $namaAgen, $poin, $waktuVerif);
    }

    private function tentukanStatus(object $p, Carbon $dibuat): string
    {
        $umurJam = $dibuat->diffInHours($this->sekarang);

        if ($umurJam < 24) {
            return 'Pending';
        }
        if ($umurJam < 72 && $this->peluang(0.65)) {
            return 'Pending';
        }
        if ($dibuat->isSameMonth($this->sekarang) && $umurJam < 240 && $this->peluang(0.12)) {
            return 'Pending';
        }

        return $this->peluang($p->peluangSetuju - 0.08) ? 'Approved' : 'Rejected';
    }

    private function buatBanding(Prospect $prospek, User $user, Collection $admins, string $namaAgen, int $poin, Carbon $waktuTolak): void
    {
        if (! $this->peluang(0.68)) {
            return;
        }

        $waktuBanding = $waktuTolak->copy()->addHours(mt_rand(3, 60));
        if ($waktuBanding->greaterThan($this->sekarang)) {
            return;
        }

        $alasan = $this->pilih([
            'Bukti yang saya unggah sudah sesuai, mohon dicek kembali percakapannya.',
            'Nomor agen valid dan sudah saya konfirmasi langsung melalui telepon kantor.',
            'Agen ini berbeda dengan prospek sebelumnya, hanya namanya yang mirip.',
            'Survey dilakukan langsung di lokasi bersama agen dan ada foto lokasinya.',
            'Mohon ditinjau ulang, seluruh data agen sudah saya isi dengan benar.',
        ]);

        $waktuPutus = $waktuBanding->copy()->addHours(mt_rand(5, 72));

        if ($waktuPutus->greaterThan($this->sekarang) || $this->peluang(0.2)) {
            Banding::create([
                'alasan' => $alasan,
                'status' => 'Pending',
                'id_prospek' => $prospek->id_prospek,
                'created_at' => $waktuBanding,
                'updated_at' => $waktuBanding,
            ]);

            return;
        }

        $admin = $admins[mt_rand(0, $admins->count() - 1)];
        $disetujui = $this->peluang(0.55);

        Banding::create([
            'alasan' => $alasan,
            'status' => $disetujui ? 'Approved' : 'Rejected',
            'catatan_admin' => $disetujui
                ? $this->pilih([null, 'Bukti tambahan dapat diterima'])
                : $this->pilih([
                    'Setelah ditinjau ulang, bukti masih belum memenuhi syarat',
                    'Data agen tetap terdeteksi duplikat',
                    'Aktivitas tidak dapat dibuktikan, keputusan awal dipertahankan',
                ]),
            'waktu_keputusan' => $waktuPutus,
            'id_prospek' => $prospek->id_prospek,
            'id_user' => $admin->id_user,
            'created_at' => $waktuBanding,
            'updated_at' => $waktuPutus,
        ]);

        if (! $disetujui) {
            return;
        }

        Verification::where('id_prospek', $prospek->id_prospek)->update([
            'status' => 'Approved',
            'catatan' => 'Disetujui lewat banding',
            'waktu_verifikasi' => $waktuPutus,
            'id_user' => $admin->id_user,
            'updated_at' => $waktuPutus,
        ]);

        $this->catatPoin($user, $poin, 'Prospek '.$namaAgen.' disetujui lewat banding', $waktuPutus, $prospek->id_prospek);
    }

    private function catatPoin(User $user, int $poin, string $keterangan, Carbon $waktu, ?int $idProspek): PointsLedger
    {
        $ledger = PointsLedger::create([
            'poin_diperoleh' => $poin,
            'keterangan' => $keterangan,
            'waktu_diperoleh' => $waktu,
            'id_user' => $user->id_user,
            'id_prospek' => $idProspek,
            'created_at' => $waktu,
            'updated_at' => $waktu,
        ]);

        $this->riwayatPoin[$user->id_user][] = [$waktu->copy(), $poin];

        return $ledger;
    }

    private function seedKlaimReward(Collection $pegawai, Collection $admins): void
    {
        $katalog = [
            ['Voucher Makan Rp50.000', 200],
            ['Merchandise Kaos PACU', 250],
            ['Pulsa / Paket Data 50GB', 300],
            ['Voucher Belanja Indomaret Rp100.000', 400],
            ['Voucher Bensin Rp150.000', 500],
            ['Power Bank 10.000 mAh', 700],
        ];

        $alasanTolak = [
            'Stok reward sedang kosong, silakan ajukan reward lain',
            'Reward ini belum tersedia pada periode berjalan',
            'Pengajuan tidak sesuai ketentuan klaim reward',
        ];

        foreach ($pegawai as $p) {
            $user = $p->user;
            $riwayat = $this->riwayatPoin[$user->id_user] ?? [];
            if (count($riwayat) < 3) {
                continue;
            }

            usort($riwayat, fn ($a, $b) => $a[0]->timestamp <=> $b[0]->timestamp);

            $jumlahKlaim = min(2, intdiv(array_sum(array_column($riwayat, 1)), 600) + mt_rand(0, 1));
            $waktuRequest = $riwayat[0][0]->copy()->addDays(mt_rand(6, 20));

            for ($k = 0; $k < $jumlahKlaim; $k++) {
                if ($waktuRequest->greaterThan($this->sekarang->copy()->subHours(2))) {
                    break;
                }

                $tersedia = $this->saldoPada($user->id_user, $waktuRequest);
                $terjangkau = array_values(array_filter($katalog, fn ($r) => $r[1] <= $tersedia));
                if (! $terjangkau) {
                    $waktuRequest->addDays(mt_rand(7, 14));
                    continue;
                }

                [$namaReward, $biaya] = $terjangkau[mt_rand(0, count($terjangkau) - 1)];
                $waktuPutus = $waktuRequest->copy()->addHours(mt_rand(6, 90));
                $admin = $admins[mt_rand(0, $admins->count() - 1)];

                if ($waktuPutus->greaterThan($this->sekarang)) {
                    KlaimReward::create([
                        'jumlah_poin' => $biaya,
                        'keterangan' => $namaReward,
                        'status' => 'Pending',
                        'id_user' => $user->id_user,
                        'created_at' => $waktuRequest,
                        'updated_at' => $waktuRequest,
                    ]);
                    break;
                }

                if ($this->peluang(0.25)) {
                    KlaimReward::create([
                        'jumlah_poin' => $biaya,
                        'keterangan' => $namaReward,
                        'status' => 'Rejected',
                        'catatan_admin' => $this->pilih($alasanTolak),
                        'waktu_keputusan' => $waktuPutus,
                        'id_user' => $user->id_user,
                        'id_admin' => $admin->id_user,
                        'created_at' => $waktuRequest,
                        'updated_at' => $waktuPutus,
                    ]);
                } else {
                    if ($this->saldoPada($user->id_user, $waktuPutus) < $biaya
                        || $this->poinBulanBerjalan($user->id_user, $waktuPutus) < $biaya) {
                        $waktuRequest = $waktuPutus->copy()->addDays(mt_rand(5, 10));
                        continue;
                    }

                    $ledger = $this->catatPoin($user, -$biaya, 'Klaim reward: '.$namaReward, $waktuPutus, null);

                    KlaimReward::create([
                        'jumlah_poin' => $biaya,
                        'keterangan' => $namaReward,
                        'status' => 'Approved',
                        'catatan_admin' => $this->pilih([null, 'Silakan ambil di kantor']),
                        'waktu_keputusan' => $waktuPutus,
                        'id_user' => $user->id_user,
                        'id_admin' => $admin->id_user,
                        'id_poin' => $ledger->id_poin,
                        'created_at' => $waktuRequest,
                        'updated_at' => $waktuPutus,
                    ]);
                }

                $waktuRequest = $waktuPutus->copy()->addDays(mt_rand(5, 18));
            }
        }

        $this->tambahKlaimPending($pegawai, $katalog);
    }

    private function tambahKlaimPending(Collection $pegawai, array $katalog): void
    {
        $sudah = KlaimReward::where('status', 'Pending')->pluck('id_user')->all();
        $dibuat = count($sudah);

        foreach ($pegawai as $p) {
            if ($dibuat >= 2 || in_array($p->user->id_user, $sudah, true)) {
                continue;
            }

            $saldo = $this->saldoPada($p->user->id_user, $this->sekarang);
            $terjangkau = array_values(array_filter($katalog, fn ($r) => $r[1] <= $saldo));
            if (! $terjangkau) {
                continue;
            }

            [$namaReward, $biaya] = $terjangkau[mt_rand(0, count($terjangkau) - 1)];
            $waktu = $this->sekarang->copy()->subHours(mt_rand(2, 30));

            KlaimReward::create([
                'jumlah_poin' => $biaya,
                'keterangan' => $namaReward,
                'status' => 'Pending',
                'id_user' => $p->user->id_user,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
            $dibuat++;
        }
    }

    private function poinBulanBerjalan(int $idUser, Carbon $waktu): int
    {
        $total = 0;
        foreach ($this->riwayatPoin[$idUser] ?? [] as [$w, $poin]) {
            if ($w->lessThanOrEqualTo($waktu) && $w->isSameMonth($waktu)) {
                $total += $poin;
            }
        }

        return $total;
    }

    private function saldoPada(int $idUser, Carbon $waktu): int
    {
        $total = 0;
        foreach ($this->riwayatPoin[$idUser] ?? [] as [$w, $poin]) {
            if ($w->lessThanOrEqualTo($waktu)) {
                $total += $poin;
            }
        }

        return $total;
    }

    private function seedPenutupanPeriode(Collection $admins): void
    {
        foreach ([2, 1] as $mundur) {
            $periode = $this->sekarang->copy()->subMonthsNoOverflow($mundur);
            $bulan = (int) $periode->month;
            $tahun = (int) $periode->year;

            $waktuTutup = $periode->copy()->addMonthNoOverflow()->startOfMonth()
                ->addDays(mt_rand(0, 2))->setTime(mt_rand(9, 15), mt_rand(0, 59));
            if ($waktuTutup->greaterThan($this->sekarang)) {
                $waktuTutup = $this->sekarang->copy()->subMinutes(30);
            }

            $ranking = $this->hitungRanking($bulan, $tahun);

            $header = PenutupanPeriode::create([
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total_pegawai' => $ranking->count(),
                'total_poin' => (int) $ranking->sum('total_poin'),
                'catatan' => $this->pilih(['Periode ditutup sesuai jadwal', 'Seluruh verifikasi bulan ini sudah selesai', null]),
                'waktu_penutupan' => $waktuTutup,
                'id_user' => $admins[$mundur % $admins->count()]->id_user,
                'created_at' => $waktuTutup,
                'updated_at' => $waktuTutup,
            ]);

            $urut = 0;
            $peringkat = 0;
            $poinSebelumnya = null;

            foreach ($ranking as $baris) {
                $urut++;
                $poin = (int) $baris->total_poin;
                if ($poin !== $poinSebelumnya) {
                    $peringkat = $urut;
                    $poinSebelumnya = $poin;
                }

                MonthlyLeaderboard::create([
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'total_poin' => $poin,
                    'peringkat' => $peringkat,
                    'id_user' => $baris->id_user,
                    'id_penutupan' => $header->id_penutupan,
                    'created_at' => $waktuTutup,
                    'updated_at' => $waktuTutup,
                ]);
            }
        }
    }

    private function hitungRanking(int $bulan, int $tahun): Collection
    {
        return User::where('id_role', User::ROLE_PEGAWAI)
            ->where('status_aktif', true)
            ->get()
            ->map(function ($u) use ($bulan, $tahun) {
                $total = 0;
                foreach ($this->riwayatPoin[$u->id_user] ?? [] as [$w, $poin]) {
                    if ((int) $w->month === $bulan && (int) $w->year === $tahun) {
                        $total += $poin;
                    }
                }

                return (object) ['id_user' => $u->id_user, 'nama' => $u->nama, 'total_poin' => $total];
            })
            ->sortBy([['total_poin', 'desc'], ['nama', 'asc']])
            ->values();
    }

    private function buatBukti(string $namaAgen, Carbon $tanggal, string $kategori, bool $merespon, bool $survey, bool $deal): array
    {
        $this->nomorBukti++;
        $namaFile = 'seed-bukti-'.str_pad((string) $this->nomorBukti, 3, '0', STR_PAD_LEFT).'.png';
        $path = 'bukti/'.$namaFile;

        Storage::disk('public')->put($path, $this->isiGambar($namaAgen, $tanggal, $kategori, $merespon, $survey, $deal));

        return [$namaFile, $path];
    }

    private function isiGambar(string $namaAgen, Carbon $tanggal, string $kategori, bool $merespon, bool $survey, bool $deal): string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mO8/+n7fwAIBgP9H6wZ4gAAAABJRU5ErkJggg==');
        }

        $warna = [[52, 120, 246], [16, 163, 127], [234, 88, 12], [124, 58, 237]];
        [$r, $g, $b] = $warna[$this->nomorBukti % count($warna)];

        $img = imagecreatetruecolor(640, 360);
        imagefill($img, 0, 0, imagecolorallocate($img, 245, 246, 250));
        imagefilledrectangle($img, 0, 0, 640, 56, imagecolorallocate($img, $r, $g, $b));

        $putih = imagecolorallocate($img, 255, 255, 255);
        $gelap = imagecolorallocate($img, 33, 37, 41);
        $aktivitas = array_filter([$merespon ? 'Merespon' : null, $survey ? 'Survey' : null, $deal ? 'Deal' : null]);

        imagestring($img, 5, 20, 20, 'BUKTI PROSPEK', $putih);
        imagestring($img, 5, 30, 90, 'Agen     : '.$namaAgen, $gelap);
        imagestring($img, 5, 30, 125, 'Tanggal  : '.$tanggal->format('d-m-Y'), $gelap);
        imagestring($img, 5, 30, 160, 'Kategori : '.$kategori, $gelap);
        imagestring($img, 5, 30, 195, 'Aktivitas: '.implode(', ', $aktivitas), $gelap);

        ob_start();
        imagepng($img);
        $png = ob_get_clean();
        imagedestroy($img);

        return $png;
    }

    private function hitungPoin(bool $merespon, bool $survey, bool $deal, int $idKategori): int
    {
        $total = 0;

        foreach (['merespon' => $merespon, 'survey' => $survey, 'deal' => $deal] as $kunci => $aktif) {
            if (! $aktif) {
                continue;
            }
            $aturan = $this->aturan->first(fn ($a) => $a->kunci_aktivitas === $kunci && (int) $a->id_kategori === $idKategori)
                ?? $this->aturan->first(fn ($a) => $a->kunci_aktivitas === $kunci && $a->id_kategori === null);
            $total += $aturan->nilai_poin ?? 0;
        }

        return $total;
    }

    private function pilihAktivitas(float $biasDeal): array
    {
        $faktor = 0.4 + $biasDeal * 1.2;

        $kombinasi = [
            [[1, 0, 0], 30],
            [[1, 1, 0], 28],
            [[1, 1, 1], (int) round(15 * $faktor)],
            [[0, 1, 0], 6],
            [[1, 0, 1], (int) round(5 * $faktor)],
            [[0, 1, 1], (int) round(4 * $faktor)],
        ];

        $angka = mt_rand(1, array_sum(array_column($kombinasi, 1)));
        foreach ($kombinasi as [$kombo, $bobot]) {
            $angka -= $bobot;
            if ($angka <= 0) {
                return [(bool) $kombo[0], (bool) $kombo[1], (bool) $kombo[2]];
            }
        }

        return [true, false, false];
    }

    private function pilihKota(): array
    {
        return $this->pilih([
            ['Surabaya', '031'], ['Sidoarjo', '031'], ['Malang', '0341'], ['Jombang', '0321'],
            ['Kediri', '0354'], ['Semarang', '024'], ['Solo', '0271'], ['Yogyakarta', '0274'],
            ['Bandung', '022'], ['Jakarta', '021'], ['Denpasar', '0361'], ['Makassar', '0411'],
        ]);
    }

    private function namaAgenUnik(array &$terpakai): string
    {
        $depan = [
            'Andi', 'Budi', 'Citra', 'Dian', 'Eko', 'Fitri', 'Gunawan', 'Hesti', 'Indra', 'Joko', 'Kartika', 'Lukman',
            'Mulyadi', 'Nur', 'Oki', 'Rina', 'Slamet', 'Teguh', 'Umar', 'Vina', 'Wahyu', 'Yusuf', 'Bagas', 'Desi',
            'Erwin', 'Farah', 'Galih', 'Hana', 'Irfan', 'Laras', 'Maya', 'Naufal',
        ];
        $belakang = [
            'Saputra', 'Wijaya', 'Kusuma', 'Hidayat', 'Santoso', 'Nugroho', 'Pratama', 'Lestari', 'Wibowo', 'Purnomo',
            'Setiawan', 'Hartono', 'Susanto', 'Rahayu', 'Maulana', 'Firmansyah', 'Permana', 'Kurniawan', 'Hakim', 'Utomo',
        ];

        do {
            $nama = $this->pilih($depan).' '.$this->pilih($belakang);
        } while (isset($terpakai[$nama]));

        $terpakai[$nama] = true;

        return $nama;
    }

    private function noHp(): string
    {
        $prefix = ['0811', '0812', '0813', '0821', '0822', '0852', '0857', '0877', '0895'];

        return $this->pilih($prefix).str_pad((string) mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
    }

    private function waktuDiHari(Carbon $tanggal): Carbon
    {
        $waktu = $tanggal->copy()->setTime(mt_rand(8, 20), mt_rand(0, 59), mt_rand(0, 59));

        if ($waktu->greaterThan($this->sekarang)) {
            $waktu = $this->sekarang->copy()->subMinutes(mt_rand(5, 120));
            if ($waktu->lessThan($tanggal->copy()->startOfDay())) {
                $waktu = $tanggal->copy()->startOfDay()->addMinutes(mt_rand(1, 5));
            }
        }

        return $waktu;
    }

    private function waktuVerifikasi(Carbon $dibuat): Carbon
    {
        $waktu = $dibuat->copy()->addMinutes(mt_rand(90, 3600));
        $akhirBulan = $dibuat->copy()->endOfMonth();

        if ($waktu->greaterThan($akhirBulan) && ! $dibuat->isSameMonth($this->sekarang)) {
            $waktu = $akhirBulan->copy()->subMinutes(mt_rand(1, 120));
            if ($waktu->lessThanOrEqualTo($dibuat)) {
                $waktu = $dibuat->copy()->addMinutes(10);
            }
        }

        if ($waktu->greaterThan($this->sekarang)) {
            $waktu = $this->sekarang->copy()->subMinutes(mt_rand(5, 60));
        }

        return $waktu;
    }

    private function peluang(float $p): bool
    {
        return mt_rand(0, 9999) < (int) round($p * 10000);
    }

    private function pilih(array $daftar)
    {
        return $daftar[mt_rand(0, count($daftar) - 1)];
    }

    private function pilihBerbobot(array $bobot)
    {
        $angka = mt_rand(1, array_sum($bobot));
        foreach ($bobot as $nilai => $b) {
            $angka -= $b;
            if ($angka <= 0) {
                return $nilai;
            }
        }

        return array_key_first($bobot);
    }
}
