<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Order;
use App\Models\Product;
use App\Models\Reward;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Models\WasteBank;
use App\Models\WasteCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data dummy untuk dashboard & halaman publik.
 *
 * Jalankan:  php artisan db:seed --class=DemoDataSeeder
 *
 * - Aman dijalankan berulang (tidak menggandakan data).
 * - Penanda data demo: email "demo.*@sirkular.test", kode transaksi "DEMO-TRX-*",
 *   alamat pesanan berakhiran "(data demo)".
 * - Kolom yang tidak ada di tabelmu otomatis dilewati.
 */
class DemoDataSeeder extends Seeder
{
    private array $palette = ['#dcfce7', '#d1fae5', '#e0f2fe', '#ede9fe', '#ffedd5', '#fef9c3'];

    public function run(): void
    {
        mt_srand(2026); // hasil acak selalu sama
        Model::unguard();

        DB::transaction(function () {
            $admins    = $this->seedUsers();
            $categories = $this->seedCategories();
            $banks     = $this->seedBanks($admins['bank']);
            $products  = $this->seedProducts($admins['bank'], $admins['pengrajin']);
            $this->seedRewards();
            $this->seedArticles($admins['dlh']);
            $this->seedTransactions($admins['warga'], $banks, $categories);
            $this->seedOrders($admins['warga'], $products);
            $this->syncWalletBalances($admins['warga']);
        });

        Model::reguard();
        $this->command?->info('Data demo selesai dibuat. Jangan lupa: php artisan storage:link');
    }

    /* ---------------------------------------------------------------- helpers */

    /** Buang atribut yang kolomnya tidak ada di tabel. */
    private function only(string $class, array $attrs): array
    {
        $cols = Schema::getColumnListing((new $class)->getTable());
        return array_intersect_key($attrs, array_flip($cols));
    }

    private function firstOrCreateSafe(string $class, array $match, array $attrs = []): Model
    {
        return $class::firstOrCreate($this->only($class, $match), $this->only($class, $attrs));
    }

    private function createSafe(string $class, array $attrs): Model
    {
        return $class::create($this->only($class, $attrs));
    }

    /** Gambar placeholder SVG sederhana, disimpan di disk public. */
    private function placeholder(string $dir, string $label, int $i = 0): string
    {
        $path = $dir . '/demo-' . Str::slug($label) . '.svg';
        $bg = $this->palette[$i % count($this->palette)];
        $text = htmlspecialchars($label, ENT_XML1);
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300">
<rect width="400" height="300" fill="{$bg}"/>
<circle cx="330" cy="60" r="70" fill="#ffffff" opacity=".45"/>
<circle cx="60" cy="270" r="90" fill="#ffffff" opacity=".35"/>
<text x="200" y="158" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" font-weight="700" fill="#14532d">{$text}</text>
</svg>
SVG;
        Storage::disk('public')->put($path, $svg);
        return $path;
    }

    private function dateInMonth(int $monthsAgo): \Carbon\Carbon
    {
        $d = now()->startOfMonth()->subMonths($monthsAgo)->addDays(mt_rand(0, 26))->setTime(mt_rand(8, 16), mt_rand(0, 59));
        return $d->greaterThan(now()) ? now()->subHours(mt_rand(2, 48)) : $d;
    }

    private function pick(array $items)
    {
        return $items[mt_rand(0, count($items) - 1)];
    }

    /* ------------------------------------------------------------------ users */

    private function seedUsers(): array
    {
        $password = Hash::make('password');

        $make = function (string $email, string $name, string $role, string $phone, string $addr) use ($password) {
            return $this->firstOrCreateSafe(User::class, ['email' => $email], [
                'name' => $name, 'password' => $password, 'role' => $role, 'phone' => $phone,
                'address' => $addr, 'wallet_balance' => 0,
            ]);
        };

        $bank = [
            $make('demo.budi@sirkular.test', 'Budi Santoso', 'admin_bank_sampah', '081234560001', 'Jl. Kenanga No. 12, Bondowoso'),
            $make('demo.siti@sirkular.test', 'Siti Rahayu', 'admin_bank_sampah', '081234560002', 'Jl. Melati No. 5, Bondowoso'),
            $make('demo.dewi@sirkular.test', 'Dewi Anggraini', 'admin_bank_sampah', '081234560003', 'Jl. Mawar No. 8, Bondowoso'),
        ];

        $pengrajin = [
            $make('demo.hendra@sirkular.test', 'Hendra Kriya Daur Ulang', 'pengrajin', '081234560011', 'Desa Tamansari, Bondowoso'),
            $make('demo.lestari@sirkular.test', 'Lestari Craft', 'pengrajin', '081234560012', 'Desa Pakisan, Bondowoso'),
        ];

        $namaWarga = ['Ahmad Fauzi', 'Rina Marlina', 'Yusuf Hidayat', 'Nur Aini', 'Dimas Prasetyo', 'Wulan Sari', 'Eko Wahyudi', 'Fitri Handayani', 'Rizky Maulana', 'Anita Putri'];
        $warga = [];
        foreach ($namaWarga as $i => $nama) {
            $warga[] = $make(
                'demo.warga' . ($i + 1) . '@sirkular.test', $nama, 'warga',
                '0812345700' . str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                'Jl. Raya Bondowoso No. ' . (10 + $i * 3) . ' (data demo)'
            );
            // sebar tanggal daftar supaya "warga baru bulan ini" terisi
            $warga[$i]->forceFill(['created_at' => $this->dateInMonth($i < 3 ? 0 : mt_rand(1, 5))])->saveQuietly();
        }

        $dlh = User::whereIn('role', ['admin_dlh', 'admin'])->first() ?? $bank[0];

        return ['bank' => $bank, 'pengrajin' => $pengrajin, 'warga' => $warga, 'dlh' => $dlh];
    }

    /* ------------------------------------------------------------- categories */

    private function seedCategories(): array
    {
        $rows = [
            ['Botol Plastik PET', 3500, 'Botol minuman plastik bening. Bilas dan lepas tutupnya.'],
            ['Kardus & Karton', 2000, 'Kardus kering dan bersih, lipat agar hemat tempat.'],
            ['Kertas HVS / Koran', 2500, 'Kertas bekas tulis, fotokopi, dan koran. Hindari yang basah.'],
            ['Kaleng Aluminium', 12000, 'Kaleng minuman aluminium, pipihkan bila bisa.'],
            ['Botol Kaca', 500, 'Botol kaca utuh. Hati-hati pecah saat diantar.'],
            ['Besi & Logam', 4000, 'Besi tua, seng, dan logam non-aluminium.'],
            ['Minyak Jelantah', 5000, 'Minyak goreng bekas, simpan dalam botol tertutup.'],
        ];

        $result = [];
        foreach ($rows as $i => [$name, $price, $desc]) {
            $result[] = $this->firstOrCreateSafe(WasteCategory::class, ['name' => $name], [
                'price_per_kg' => $price,
                'description' => $desc,
                'image_path' => $this->placeholder('waste-categories', $name, $i),
            ]);
        }

        // sertakan kategori lama yang sudah ada di databasemu
        return WasteCategory::all()->all();
    }

    /* ------------------------------------------------------------------ banks */

    private function seedBanks(array $admins): array
    {
        $rows = [
            ['BS Tunas Harapan', 'Jl. Diponegoro No. 21, Dabasah, Bondowoso', -7.9162, 113.8195, 'Senin-Jumat 08.00-15.00'],
            ['BS Mekar Sari', 'Jl. Santawi No. 7, Kota Kulon, Bondowoso', -7.9078, 113.8301, 'Senin-Sabtu 08.00-16.00'],
            ['BS Bersih Bersama', 'Jl. KH. Wahid Hasyim No. 3, Badean, Bondowoso', -7.9221, 113.8148, 'Selasa-Sabtu 09.00-15.00'],
        ];

        foreach ($rows as $i => [$name, $addr, $lat, $lng, $hours]) {
            $this->firstOrCreateSafe(WasteBank::class, ['name' => $name], [
                'admin_id' => $admins[$i % count($admins)]->id,
                'address' => $addr, 'latitude' => $lat, 'longitude' => $lng, 'operating_hours' => $hours,
            ]);
        }

        return WasteBank::all()->all();
    }

    /* --------------------------------------------------------------- products */

    private function seedProducts(array $bankAdmins, array $pengrajin): array
    {
        $bahan = [
            ['Plastik PET Cacahan', 8000, 120, 'Plastik PET yang sudah dicacah dan dicuci, siap diolah ulang.'],
            ['Kardus Bal Press', 2800, 300, 'Kardus bekas yang sudah dipress per bal, kondisi kering.'],
            ['Besi Tua Campuran', 5200, 85, 'Besi tua campuran hasil pilah bank sampah.'],
        ];
        $jadi = [
            ['Tas Anyaman Plastik', 85000, 14, 'Tas belanja kuat dari anyaman kemasan plastik bekas.'],
            ['Vas Bunga Botol Kaca', 45000, 22, 'Vas dekoratif dari botol kaca yang dicat tangan.'],
            ['Lampu Hias Kaleng', 120000, 9, 'Lampu gantung unik dari kaleng bekas dengan ukiran.'],
            ['Pot Tanaman Ban Bekas', 65000, 18, 'Pot besar dari ban bekas, tahan cuaca dan mudah dirawat.'],
            ['Dompet Kemasan Kopi', 35000, 30, 'Dompet lipat dari kemasan kopi sachet bekas.'],
            ['Tempat Pensil Kaleng', 20000, 4, 'Tempat alat tulis dari kaleng dilapisi kain perca.'],
        ];

        $result = [];
        foreach ($bahan as $i => [$title, $price, $stock, $desc]) {
            $result[] = $this->firstOrCreateSafe(Product::class, ['title' => $title], [
                'user_id' => $bankAdmins[$i % count($bankAdmins)]->id, 'type' => 'bahan_baku',
                'price' => $price, 'stock' => $stock, 'description' => $desc,
                'image_path' => $this->placeholder('products', $title, $i),
            ]);
        }
        foreach ($jadi as $i => [$title, $price, $stock, $desc]) {
            $result[] = $this->firstOrCreateSafe(Product::class, ['title' => $title], [
                'user_id' => $pengrajin[$i % count($pengrajin)]->id, 'type' => 'produk_jadi',
                'price' => $price, 'stock' => $stock, 'description' => $desc,
                'image_path' => $this->placeholder('products', $title, $i + 3),
            ]);
        }

        return $result;
    }

    /* ---------------------------------------------------------------- rewards */

    private function seedRewards(): void
    {
        $rows = [
            ['Beras 5 Kg', 'sembako', 65000, 'Beras premium kemasan 5 kilogram.'],
            ['Minyak Goreng 2 Liter', 'sembako', 38000, 'Minyak goreng kemasan 2 liter.'],
            ['Gula Pasir 1 Kg', 'sembako', 17000, 'Gula pasir kemasan 1 kilogram.'],
            ['Token Listrik Rp 20.000', 'e-money', 22000, 'Token listrik prabayar senilai Rp 20.000.'],
            ['Saldo E-Money Rp 50.000', 'e-money', 52000, 'Saldo GoPay / Dana senilai Rp 50.000.'],
        ];

        foreach ($rows as $i => [$name, $type, $price, $desc]) {
            $this->firstOrCreateSafe(Reward::class, ['name' => $name], [
                'type' => $type, 'price_in_rupiah' => $price, 'description' => $desc,
                'image_path' => $this->placeholder('rewards', $name, $i),
            ]);
        }
    }

    /* --------------------------------------------------------------- articles */

    private function seedArticles(User $author): void
    {
        $rows = [
            ['Cara Memilah Sampah Rumah Tangga dengan Benar',
                '<p>Memilah sampah dari rumah adalah langkah pertama yang paling berdampak. Pisahkan sampah organik, anorganik, dan residu ke dalam wadah berbeda.</p><h2>Mulai dari tiga wadah</h2><ul><li>Organik: sisa makanan dan daun</li><li>Anorganik: plastik, kertas, kaca, logam</li><li>Residu: popok, puntung, dan lainnya</li></ul><p>Sampah anorganik yang bersih dan kering dapat disetor ke bank sampah terdekat dan ditukar menjadi saldo.</p>'],
            ['Bank Sampah: Ubah Plastik Jadi Saldo',
                '<p>Bank sampah bekerja seperti tabungan. Kamu menyetor sampah terpilah, petugas menimbang, lalu nilainya masuk ke saldo dompetmu.</p><h2>Langkah menyetor</h2><ol><li>Buat tiket setoran di aplikasi</li><li>Bawa sampah ke bank sampah pilihanmu</li><li>Tunjukkan kode tiket ke petugas</li></ol><p>Saldo dapat dipakai untuk belanja produk daur ulang atau ditukar dengan sembako.</p>'],
            ['Kerajinan dari Botol Bekas: Ide untuk Pemula',
                '<p>Botol bekas tidak harus berakhir di tempat sampah. Dengan sedikit kreativitas, botol bisa menjadi vas, pot gantung, atau lampu hias.</p><h2>Alat yang dibutuhkan</h2><p>Gunting, lem, cat akrilik, dan kesabaran. Pengrajin lokal di Cycle Market juga menjual karya serupa jika kamu ingin melihat contohnya.</p>'],
        ];

        foreach ($rows as $i => [$title, $content]) {
            $this->firstOrCreateSafe(Article::class, ['slug' => Str::slug($title)], [
                'user_id' => $author->id, 'title' => $title, 'content' => $content, 'status' => 'published',
                'image' => $this->placeholder('articles', Str::limit($title, 28, ''), $i),
                'created_at' => now()->subDays(3 + $i * 6), 'updated_at' => now()->subDays(3 + $i * 6),
            ]);
        }
    }

    /* ----------------------------------------------------------- transactions */

    private function seedTransactions(array $warga, array $banks, array $categories): void
    {
        if (Transaction::where('transaction_code', 'like', 'DEMO-TRX-%')->exists()) {
            $this->command?->warn('Setoran demo sudah ada, dilewati.');
            return;
        }

        for ($n = 1; $n <= 72; $n++) {
            // 18 setoran pertama dipastikan jatuh dalam 7 hari terakhir supaya grafik tren terisi
            $createdAt = $n <= 18
                ? now()->subDays(mt_rand(0, 6))->setTime(mt_rand(8, 16), mt_rand(0, 59))
                : $this->dateInMonth($this->pick([0, 0, 1, 1, 2, 3, 4, 5]));
            if ($createdAt->greaterThan(now())) {
                $createdAt = now()->subHours(mt_rand(1, 12));
            }

            $isRecent = $createdAt->diffInHours(now()) < 36;
            $status = $isRecent && $n > 18 ? $this->pick(['pending', 'verified', 'completed']) : 'completed';
            if ($n <= 18) {
                $status = mt_rand(1, 10) <= 9 ? 'completed' : 'verified';
            }
            $updatedAt = $status === 'completed' ? min(now(), $createdAt->copy()->addHours(mt_rand(1, 5))) : $createdAt;

            $tx = $this->createSafe(Transaction::class, [
                'transaction_code' => 'DEMO-TRX-' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                'user_id' => $this->pick($warga)->id,
                'waste_bank_id' => $this->pick($banks)->id,
                'status' => $status,
                'total_weight' => 0, 'total_value' => 0,
                'created_at' => $createdAt, 'updated_at' => $updatedAt,
            ]);

            $totalWeight = 0;
            $totalValue = 0;
            $used = [];
            foreach (range(1, mt_rand(1, 3)) as $_) {
                $cat = $this->pick($categories);
                if (in_array($cat->id, $used, true)) {
                    continue;
                }
                $used[] = $cat->id;

                $weight = round(mt_rand(5, 150) / 10, 1);          // 0.5 - 15.0 kg
                $subtotal = $weight * (float) $cat->price_per_kg;

                $this->createSafe(TransactionDetail::class, [
                    'transaction_id' => $tx->id, 'waste_category_id' => $cat->id,
                    'weight_kg' => $weight, 'subtotal_price' => $subtotal,
                    'created_at' => $createdAt, 'updated_at' => $updatedAt,
                ]);

                $totalWeight += $weight;
                $totalValue += $subtotal;
            }

            $tx->forceFill(['total_weight' => $totalWeight, 'total_value' => $totalValue])->saveQuietly();
        }
    }

    /* ----------------------------------------------------------------- orders */

    private function seedOrders(array $warga, array $products): void
    {
        if (Order::where('address', 'like', '%(data demo)')->exists()) {
            $this->command?->warn('Pesanan demo sudah ada, dilewati.');
            return;
        }

        $statuses = array_merge(
            array_fill(0, 12, 'completed'), array_fill(0, 3, 'paid'), array_fill(0, 2, 'cod'),
            array_fill(0, 2, 'shipped'), array_fill(0, 2, 'pending'), ['cancelled']
        );

        for ($n = 0; $n < 30; $n++) {
            $product = $this->pick($products);
            $buyer = $this->pick($warga);
            $isBahan = ($product->type ?? 'produk_jadi') === 'bahan_baku';
            $qty = $isBahan ? round(mt_rand(10, 80) / 10, 1) : mt_rand(1, 3);

            $status = $this->pick($statuses);
            $createdAt = $this->dateInMonth($this->pick([0, 0, 0, 1, 1, 2, 3, 4, 5]));
            $updatedAt = in_array($status, ['completed', 'cancelled'], true)
                ? min(now(), $createdAt->copy()->addDays(mt_rand(1, 4))) : $createdAt;

            $this->createSafe(Order::class, [
                'user_id' => $buyer->id, 'product_id' => $product->id,
                'quantity' => $qty, 'total_price' => $product->price * $qty,
                'status' => $status,
                'payment_method' => $status === 'cod' ? 'cod' : $this->pick(['midtrans', 'midtrans', 'cod']),
                'recipient_name' => $buyer->name, 'phone' => $buyer->phone,
                'address' => 'Jl. Raya Bondowoso No. ' . mt_rand(1, 90) . ' (data demo)',
                'created_at' => $createdAt, 'updated_at' => $updatedAt,
            ]);
        }
    }

    /* ---------------------------------------------------------------- saldo */

    private function syncWalletBalances(array $warga): void
    {
        foreach ($warga as $user) {
            $earned = (float) Transaction::where('user_id', $user->id)->where('status', 'completed')->sum('total_value');
            // anggap sebagian saldo sudah dipakai belanja/tukar reward
            $user->forceFill(['wallet_balance' => (int) round($earned * 0.45, -2)])->saveQuietly();
        }
    }
}
