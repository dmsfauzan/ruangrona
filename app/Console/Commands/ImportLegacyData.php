<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ImportLegacyData extends Command
{
    protected $signature = 'legacy:import
                            {--force : Hapus data order/produk & user non-admin sebelum import}
                            {--dry-run : Tampilkan rencana import tanpa menulis ke database}';

    protected $description = 'Import data dari database legacy (users, produk, order) ke skema Laravel';

    /** @var array<string, string> */
    private array $storageRoots;

    private bool $dryRun = false;

    public function handle(): int
    {
        $this->storageRoots = array_filter([
            storage_path('app/private'),
            storage_path('app/public'),
        ], 'is_dir');

        $this->dryRun = (bool) $this->option('dry-run');

        try {
            DB::connection('legacy')->getPdo();
        } catch (\Throwable $e) {
            $this->error('Tidak bisa terhubung ke database legacy: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($this->dryRun) {
            $this->warn('Mode dry-run: tidak ada perubahan yang ditulis.');
        }

        if ($this->option('force')) {
            if (! $this->dryRun) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');

                try {
                    Order::truncate();
                    Product::truncate();
                    User::where('is_admin', false)->delete();
                } finally {
                    DB::statement('SET FOREIGN_KEY_CHECKS=1');
                }
            }

            $this->warn('Data order, produk, dan user non-admin dibersihkan.');
        } elseif (Product::exists() || Order::exists()) {
            $this->error('Produk/order sudah ada. Jalankan dengan --force untuk menimpa.');

            return self::FAILURE;
        }

        $userMap = $this->importUsers();
        $productMap = $this->importProducts();
        $this->importOrders($userMap, $productMap);

        $this->newLine();
        $this->info($this->dryRun ? 'Dry-run selesai.' : 'Import selesai.');
        $this->table(
            ['Tabel', 'Jumlah'],
            [
                ['users', User::count()],
                ['products', Product::count()],
                ['orders', Order::count()],
            ]
        );

        return self::SUCCESS;
    }

    /**
     * @return array<string, int> map email => user id
     */
    private function importUsers(): array
    {
        $rows = DB::connection('legacy')->table('users')->orderBy('id')->get();
        $map = [];
        $usedUsernames = [];

        foreach ($rows as $row) {
            $username = trim((string) $row->username);
            if ($username === '') {
                $username = 'user'.$row->id;
            }
            while (in_array(strtolower($username), $usedUsernames, true)) {
                $username .= '_'.$row->id;
            }
            $usedUsernames[] = strtolower($username);

            $user = $this->dryRun ? null : User::updateOrCreate(
                ['email' => $row->email],
                [
                    'name' => $row->nama ?: $username,
                    'username' => $username,
                    'password' => $row->password ?: Hash::make(Str::random(20)),
                    'foto_profile' => $this->resolveFile($row->foto, ['uploads/']),
                ]
            );

            if (! empty($row->email)) {
                $map[$row->email] = $user?->id ?? 0;
            }
        }

        $this->info(count($rows).' user diimport.');

        return $map;
    }

    /**
     * @return array<int, int> map legacy produk id => product id
     */
    private function importProducts(): array
    {
        $rows = DB::connection('legacy')->table('produk')->orderBy('id_produk')->get();
        $map = [];

        foreach ($rows as $row) {
            $slug = Product::uniqueSlug($row->nama_produk ?: 'paket-'.$row->id_produk);

            $product = $this->dryRun ? null : Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'nama_produk' => $row->nama_produk ?: 'Paket Foto',
                    'deskripsi_produk' => $row->deskripsi_produk,
                    'harga_produk' => (int) $row->harga_produk,
                    'foto_produk' => $this->resolveFile($row->foto_produk, ['foto_produk/', 'uploads/']),
                    'is_active' => true,
                ]
            );

            $map[(int) $row->id_produk] = $product?->id ?? 0;
        }

        $this->info(count($rows).' produk diimport.');

        return $map;
    }

    /**
     * @param  array<string, int>  $userMap
     * @param  array<int, int>  $productMap
     */
    private function importOrders(array $userMap, array $productMap): void
    {
        $rows = DB::connection('legacy')->table('order')->orderBy('id_order')->get();

        foreach ($rows as $row) {
            $tanggal = $this->resolveDate($row->tanggal_wisata ?? null)
                ?? $this->resolveDate($row->tanggal_order ?? null)
                ?? now();

            if ($this->dryRun) {
                continue;
            }

            Order::create([
                'user_id' => $userMap[$row->email] ?? null,
                'product_id' => $productMap[(int) $row->id_produk] ?? null,
                'nama_pelanggan' => $row->nama ?: '-',
                'email' => $row->email ?: '-',
                'telepon' => (string) $row->telepon_pelanggan,
                'tanggal_booking' => $tanggal,
                'bukti_pembayaran' => $this->resolveFile($row->bukti_pembayaran, ['uploads/bukti/', 'uploads/izin/', 'uploads/']),
                'status' => $this->normalizeStatus($row->status ?? ''),
            ]);
        }

        $this->info(count($rows).' order diimport.');
    }

    /**
     * Cari lokasi file yang benar-benar ada di storage (private lalu public).
     *
     * @param  array<int, string>  $prefixes
     */
    private function resolveFile(?string $value, array $prefixes): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        $candidates = array_merge([$value], array_map(
            fn (string $prefix) => $prefix.ltrim($value, '/'),
            $prefixes
        ));

        foreach ($this->storageRoots as $root) {
            foreach ($candidates as $candidate) {
                $candidate = str_replace('\\', '/', ltrim($candidate, '/'));

                $path = realpath($root.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $candidate));

                // Pastikan file tetap berada di dalam root storage (cegah path traversal).
                if ($path === false || ! is_file($path) || ! str_starts_with($path, realpath($root))) {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($path, strlen(realpath($root)) + 1));

                return $relative;
            }
        }

        return null;
    }

    private function resolveDate(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        $timestamp = strtotime($value);

        if ($timestamp === false || $timestamp < 86400) {
            return null;
        }

        return date('Y-m-d', $timestamp);
    }

    private function normalizeStatus(string $status): string
    {
        return match (strtolower(trim($status))) {
            'success', 'completed', 'selesai' => Order::STATUS_COMPLETED,
            'confirmed', 'dikonfirmasi' => Order::STATUS_CONFIRMED,
            'cancelled', 'batal', 'dibatalkan' => Order::STATUS_CANCELLED,
            default => Order::STATUS_PENDING,
        };
    }
}
