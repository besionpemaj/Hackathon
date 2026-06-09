<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DemoUser;
use App\Models\Offer;
use App\Models\Product;
use App\Models\UserSegment;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    private ImageService $imageService;

    /**
     * Build a Wikimedia Commons direct file URL from a filename.
     * Commons stores files at /commons/{md5[0]}/{md5[0..1]}/{filename}.
     */
    private function commonsUrl(string $filename): string
    {
        $hash = md5($filename);
        return "https://upload.wikimedia.org/wikipedia/commons/{$hash[0]}/" . substr($hash, 0, 2) . "/{$filename}";
    }

    /**
     * Download a remote image, compress it to WebP and store it locally.
     * Falls back to null if the download fails so the brand-color placeholder
     * is shown instead.
     */
    private function downloadImage(string $url, string $slug): ?string
    {
        $relPath = "products/seeded/{$slug}.webp";

        // Re-use existing file if present (idempotent on re-seed)
        if (Storage::disk('public')->exists($relPath)) {
            return $relPath;
        }

        $bytes = false;
        try {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_USERAGENT      => 'OneShopSeeder/1.0 (https://github.com/oneshop; demo@oneshop.local) curl/PHP',
                CURLOPT_HTTPHEADER     => [
                    'Accept: image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
                    'Accept-Language: en-US,en;q=0.9',
                    'Accept-Encoding: identity',
                    'Sec-Fetch-Dest: image',
                    'Sec-Fetch-Mode: no-cors',
                    'Sec-Fetch-Site: cross-site',
                ],
            ]);
            $response = curl_exec($ch);
            $http     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($response !== false && $http >= 200 && $http < 400) {
                $bytes = $response;
            } else {
                $this->command?->warn("HTTP {$http} for {$slug}");
            }
        } catch (\Throwable $e) {
            $this->command?->warn("Exception for {$slug}: " . $e->getMessage());
        }

        if (!$bytes) {
            $this->command?->warn("Failed to download {$slug} from {$url}");
            return null;
        }

        $stored = $this->imageService->storeBytesAsWebp($bytes, $relPath);
        if ($stored) {
            $size = round(strlen(Storage::disk('public')->get($stored)) / 1024, 1);
            $this->command?->info("Saved {$slug}.webp ({$size} KB)");
        }
        return $stored;
    }

    public function run(): void
    {
        $this->imageService = app(ImageService::class);
        Storage::disk('public')->makeDirectory('products/seeded');

        /* ── Categories ─────────────────────────────────────────── */
        $phones      = Category::create(['name' => 'Telefona',  'slug' => 'phones',      'icon' => 'phone',      'items_count' => 0]);
        $accessories = Category::create(['name' => 'Aksesore', 'slug' => 'accessories', 'icon' => 'headphones', 'items_count' => 0]);

        /* ── Phones ──────────────────────────────────────────────── */

        $s25ultra = Product::create([
            'name'         => 'Galaxy S25 Ultra',
            'brand'        => 'Samsung',
            'category_id'  => $phones->id,
            'base_price'   => 189_900,
            'description'  => 'Smartfoni kryesor i Samsung per 2025 me cipin Snapdragon 8 Elite, S Pen te integruar, kamer 200 MP dhe ekran Dynamic AMOLED 2X 6.9 inch.',
            'image_2d'     => $this->downloadImage($this->commonsUrl('Samsung_Galaxy_S25_Ultra_Titanium_Silverblue.jpg'), 'galaxy-s25-ultra'),
            'rating'       => 4.9,
            'review_count' => 1842,
            'year'         => 2025,
            'os'           => 'Android',
            'is_featured'  => true,
            'is_trending'  => true,
            'specs'        => [
                'Karakteristikat' => [
                    'ekrani'          => '6.9 inch Dynamic AMOLED 2X, 120Hz, 2600 nit',
                    'procesori'       => 'Snapdragon 8 Elite for Galaxy',
                    'ram'             => '12 GB',
                    'ruajtja'         => '256 GB / 512 GB / 1 TB',
                    'kamera kryesore' => '200 MP f/1.7 + 50 MP periskop x5 + 10 MP x3 + 12 MP ultragjere',
                    'kamera selfi'    => '12 MP f/2.2',
                    'bateria'         => '5000 mAh, karikues 45W, wireless 15W',
                    'sistemi'         => 'Android 15, One UI 7',
                    'lidhja'          => '5G, Wi-Fi 7, Bluetooth 5.4, NFC, USB-C 3.2',
                    'pesha'           => '218 g',
                    'dimensionet'     => '162.8 x 77.6 x 8.2 mm',
                ],
            ],
        ]);

        $s24fe = Product::create([
            'name'         => 'Galaxy S24 FE',
            'brand'        => 'Samsung',
            'category_id'  => $phones->id,
            'base_price'   => 89_900,
            'description'  => 'Galaxy S24 Fan Edition me cipin Exynos 2500, ekran AMOLED 6.7 inch dhe karikues 25W — ndjelltsi premjum me cmim te arsyeshem.',
            'image_2d'     => null,
            'rating'       => 4.5,
            'review_count' => 743,
            'year'         => 2024,
            'os'           => 'Android',
            'is_featured'  => false,
            'is_trending'  => true,
            'specs'        => [
                'Karakteristikat' => [
                    'ekrani'          => '6.7 inch Dynamic AMOLED 2X, 120Hz',
                    'procesori'       => 'Exynos 2500',
                    'ram'             => '8 GB',
                    'ruajtja'         => '128 GB / 256 GB',
                    'kamera kryesore' => '50 MP f/1.8 + 10 MP x3 + 12 MP ultragjere',
                    'kamera selfi'    => '10 MP',
                    'bateria'         => '4700 mAh, karikues 25W',
                    'sistemi'         => 'Android 14, One UI 6.1',
                    'lidhja'          => '5G, Wi-Fi 6, Bluetooth 5.3, NFC, USB-C 3.2',
                    'pesha'           => '213 g',
                    'dimensionet'     => '162.0 x 77.3 x 8.0 mm',
                ],
            ],
        ]);

        $iphone16promax = Product::create([
            'name'         => 'iPhone 16 Pro Max',
            'brand'        => 'Apple',
            'category_id'  => $phones->id,
            'base_price'   => 179_900,
            'description'  => 'iPhone 16 Pro Max me cipin A18 Pro, kamer 48 MP me zoom x5, ekran Super Retina XDR 6.9 inch dhe akumulatorin me te madh ndonjehere ne iPhone.',
            'image_2d'     => $this->downloadImage($this->commonsUrl('IPhone_16_Pro_Max_Desert_Titanium_Rear.png'), 'iphone-16-pro-max'),
            'rating'       => 4.9,
            'review_count' => 3124,
            'year'         => 2024,
            'os'           => 'iOS',
            'is_featured'  => true,
            'is_trending'  => true,
            'specs'        => [
                'Karakteristikat' => [
                    'ekrani'          => '6.9 inch Super Retina XDR OLED, 120Hz ProMotion',
                    'procesori'       => 'Apple A18 Pro',
                    'ram'             => '8 GB',
                    'ruajtja'         => '256 GB / 512 GB / 1 TB',
                    'kamera kryesore' => '48 MP f/1.78 fusion + 48 MP ultragjere + 12 MP periskop x5',
                    'kamera selfi'    => '12 MP TrueDepth f/1.9',
                    'bateria'         => '4685 mAh, MagSafe 25W, wireless 15W',
                    'sistemi'         => 'iOS 18',
                    'lidhja'          => '5G, Wi-Fi 7, Bluetooth 5.3, NFC, USB-C 3.2',
                    'pesha'           => '227 g',
                    'dimensionet'     => '163.0 x 77.6 x 8.25 mm',
                ],
            ],
        ]);

        $iphone15 = Product::create([
            'name'         => 'iPhone 15',
            'brand'        => 'Apple',
            'category_id'  => $phones->id,
            'base_price'   => 109_900,
            'description'  => 'iPhone 15 me Dynamic Island, kamer 48 MP, cipIn A16 Bionic dhe USB-C per here te pare. Perfekt per kalimin nga iPhone 12 ose me te vjeter.',
            'image_2d'     => $this->downloadImage($this->commonsUrl('IPhone15.jpg'), 'iphone-15'),
            'rating'       => 4.7,
            'review_count' => 2305,
            'year'         => 2023,
            'os'           => 'iOS',
            'is_featured'  => false,
            'is_trending'  => false,
            'specs'        => [
                'Karakteristikat' => [
                    'ekrani'          => '6.1 inch Super Retina XDR OLED, 60Hz',
                    'procesori'       => 'Apple A16 Bionic',
                    'ram'             => '6 GB',
                    'ruajtja'         => '128 GB / 256 GB / 512 GB',
                    'kamera kryesore' => '48 MP f/1.6 + 12 MP ultragjere',
                    'kamera selfi'    => '12 MP TrueDepth f/1.9',
                    'bateria'         => '3349 mAh, MagSafe 15W',
                    'sistemi'         => 'iOS 17 (i perditesueshem ne iOS 18)',
                    'lidhja'          => '5G, Wi-Fi 6, Bluetooth 5.3, NFC, USB-C',
                    'pesha'           => '171 g',
                    'dimensionet'     => '147.6 x 71.6 x 7.8 mm',
                ],
            ],
        ]);

        $pixel9pro = Product::create([
            'name'         => 'Pixel 9 Pro',
            'brand'        => 'Google',
            'category_id'  => $phones->id,
            'base_price'   => 129_900,
            'description'  => 'Google Pixel 9 Pro me cipIn Tensor G4, kamera te avancuar AI, ekran Actua OLED 6.3 inch dhe 7 vjet azhurnime garantuara.',
            'image_2d'     => $this->downloadImage($this->commonsUrl('Pixel_9_Pro_XL.jpg'), 'pixel-9-pro'),
            'rating'       => 4.7,
            'review_count' => 987,
            'year'         => 2024,
            'os'           => 'Android',
            'is_featured'  => false,
            'is_trending'  => true,
            'specs'        => [
                'Karakteristikat' => [
                    'ekrani'          => '6.3 inch Actua OLED, 120Hz, 2000 nit',
                    'procesori'       => 'Google Tensor G4',
                    'ram'             => '16 GB',
                    'ruajtja'         => '128 GB / 256 GB / 512 GB / 1 TB',
                    'kamera kryesore' => '50 MP f/1.68 + 48 MP ultragjere + 48 MP periskop x5',
                    'kamera selfi'    => '10.5 MP f/2.2',
                    'bateria'         => '4700 mAh, karikues 27W, wireless 23W',
                    'sistemi'         => 'Android 15 (7 vjet azhurnime)',
                    'lidhja'          => '5G, Wi-Fi 7, Bluetooth 5.3, NFC, USB-C 3.2',
                    'pesha'           => '199 g',
                    'dimensionet'     => '152.8 x 72.0 x 8.5 mm',
                ],
            ],
        ]);

        $xiaomi14t = Product::create([
            'name'         => 'Xiaomi 14T Pro',
            'brand'        => 'Xiaomi',
            'category_id'  => $phones->id,
            'base_price'   => 99_900,
            'description'  => 'Xiaomi 14T Pro me kamera Leica, cipin Dimensity 9300+, ngarkim 120W HyperCharge dhe ekran AMOLED 6.67 inch me 144Hz.',
            'image_2d'     => null,
            'rating'       => 4.6,
            'review_count' => 621,
            'year'         => 2024,
            'os'           => 'Android',
            'is_featured'  => false,
            'is_trending'  => false,
            'specs'        => [
                'Karakteristikat' => [
                    'ekrani'          => '6.67 inch AMOLED, 144Hz, 4000 nit max',
                    'procesori'       => 'MediaTek Dimensity 9300+',
                    'ram'             => '12 GB / 16 GB',
                    'ruajtja'         => '256 GB / 512 GB',
                    'kamera kryesore' => '50 MP f/1.6 Leica + 50 MP periskop x2.5 + 12 MP ultragjere',
                    'kamera selfi'    => '32 MP',
                    'bateria'         => '5000 mAh, HyperCharge 120W, wireless 50W',
                    'sistemi'         => 'Android 14, HyperOS 2',
                    'lidhja'          => '5G, Wi-Fi 7, Bluetooth 5.4, NFC, USB-C 2.0',
                    'pesha'           => '209 g',
                    'dimensionet'     => '160.4 x 75.1 x 8.39 mm',
                ],
            ],
        ]);

        /* ── Accessories ─────────────────────────────────────────── */

        $airpods = Product::create([
            'name'         => 'AirPods Pro 2',
            'brand'        => 'Apple',
            'category_id'  => $accessories->id,
            'base_price'   => 35_900,
            'description'  => 'AirPods Pro (2. brezni) me anulim aktiv te zhurmes H2, audio hapsinor personalizues, karikues USB-C dhe rezistencen IP54.',
            'image_2d'     => $this->downloadImage($this->commonsUrl('AirPods_Pro_(2nd_generation).jpg'), 'airpods-pro-2'),
            'rating'       => 4.8,
            'review_count' => 4210,
            'year'         => 2024,
            'os'           => null,
            'is_featured'  => false,
            'is_trending'  => true,
        ]);

        $magsafe = Product::create([
            'name'         => 'Apple MagSafe Charger 25W',
            'brand'        => 'Apple',
            'category_id'  => $accessories->id,
            'base_price'   => 5_900,
            'description'  => 'Karikuesi MagSafe origjinal 25W per iPhone 12 e me lart. Fut USB-C, vendos iPhone — ngarkim pa tela me te shpejte.',
            'image_2d'     => null,
            'rating'       => 4.6,
            'review_count' => 1832,
            'year'         => 2024,
            'os'           => null,
            'is_featured'  => false,
            'is_trending'  => false,
        ]);

        $buds3pro = Product::create([
            'name'         => 'Galaxy Buds 3 Pro',
            'brand'        => 'Samsung',
            'category_id'  => $accessories->id,
            'base_price'   => 29_900,
            'description'  => 'Galaxy Buds 3 Pro me dizajn ere te hapur, ANC 2.0, integrimin Galaxy AI dhe audio 360 Audio Dolby Head Tracking.',
            'image_2d'     => $this->downloadImage($this->commonsUrl('Samsung_Galaxy_Buds_2_(White).jpg'), 'galaxy-buds-3-pro'),
            'rating'       => 4.5,
            'review_count' => 892,
            'year'         => 2024,
            'os'           => null,
            'is_featured'  => false,
            'is_trending'  => false,
        ]);

        $charger45 = Product::create([
            'name'         => 'Samsung 45W USB-C Charger',
            'brand'        => 'Samsung',
            'category_id'  => $accessories->id,
            'base_price'   => 4_900,
            'description'  => 'Karikues origjinal Samsung Super Fast Charging 2.0, 45W, i kompaktesuar. Kompatibel me Galaxy S, Note dhe tableta Samsung.',
            'image_2d'     => null,
            'rating'       => 4.6,
            'review_count' => 2104,
            'year'         => 2024,
            'os'           => null,
            'is_featured'  => false,
            'is_trending'  => false,
        ]);

        $ankerCable = Product::create([
            'name'         => 'Anker USB-C Cable 240W 2m',
            'brand'        => 'Anker',
            'category_id'  => $accessories->id,
            'base_price'   => 2_900,
            'description'  => 'Kabllo Anker Nylon thurur 240W USB-C ne USB-C 2 metra. Mbeshtet ngarkim te shpejte per laptop, tablet dhe telefon.',
            'image_2d'     => null,
            'rating'       => 4.7,
            'review_count' => 5841,
            'year'         => 2024,
            'os'           => null,
            'is_featured'  => false,
            'is_trending'  => false,
        ]);

        $caseS25 = Product::create([
            'name'         => 'Galaxy S25 Ultra Standing Grip Case',
            'brand'        => 'Samsung',
            'category_id'  => $accessories->id,
            'base_price'   => 6_900,
            'description'  => 'Cover origjinale me unaze mbajtese dhe mundesi vendosjeje horizontale per Galaxy S25 Ultra. Mbrojtje e larte me stil.',
            'image_2d'     => null,
            'rating'       => 4.4,
            'review_count' => 318,
            'year'         => 2025,
            'os'           => null,
            'is_featured'  => false,
            'is_trending'  => false,
        ]);

        /* ── Variants (colors + storage) ─────────────────────────── */
        $s25ultra->update([
            'colors' => [
                ['name' => 'Titanium Silverblue', 'hex' => '#a8b3c8'],
                ['name' => 'Titanium Black',      'hex' => '#1c1c1e'],
                ['name' => 'Titanium Whitesilver','hex' => '#e5e7eb'],
                ['name' => 'Titanium Gray',       'hex' => '#5b6268'],
            ],
            'storage_options' => ['256 GB', '512 GB', '1 TB'],
        ]);
        $s24fe->update([
            'colors' => [
                ['name' => 'Graphite', 'hex' => '#3a3a3a'],
                ['name' => 'Mint',     'hex' => '#a7d8c7'],
                ['name' => 'Yellow',   'hex' => '#f3d96b'],
                ['name' => 'Blue',     'hex' => '#3b6cb1'],
            ],
            'storage_options' => ['128 GB', '256 GB', '512 GB'],
        ]);
        $iphone16promax->update([
            'colors' => [
                ['name' => 'Black Titanium',  'hex' => '#1d1d1f'],
                ['name' => 'White Titanium',  'hex' => '#f5f5f7'],
                ['name' => 'Natural Titanium','hex' => '#bfb5a3'],
                ['name' => 'Desert Titanium', 'hex' => '#bfa48f'],
            ],
            'storage_options' => ['256 GB', '512 GB', '1 TB'],
        ]);
        $iphone15->update([
            'colors' => [
                ['name' => 'Black',  'hex' => '#1d1d1f'],
                ['name' => 'Blue',   'hex' => '#a3c2dd'],
                ['name' => 'Green',  'hex' => '#cad6c1'],
                ['name' => 'Yellow', 'hex' => '#f5e8a8'],
                ['name' => 'Pink',   'hex' => '#f5cdce'],
            ],
            'storage_options' => ['128 GB', '256 GB', '512 GB'],
        ]);
        $pixel9pro->update([
            'colors' => [
                ['name' => 'Obsidian', 'hex' => '#1a1a1a'],
                ['name' => 'Porcelain','hex' => '#ece6db'],
                ['name' => 'Hazel',    'hex' => '#7d7660'],
                ['name' => 'Rose Quartz','hex' => '#e8c8c0'],
            ],
            'storage_options' => ['128 GB', '256 GB', '512 GB', '1 TB'],
        ]);
        $xiaomi14t->update([
            'colors' => [
                ['name' => 'Titan Black', 'hex' => '#1a1a1a'],
                ['name' => 'Titan Gray',  'hex' => '#7c7c7c'],
                ['name' => 'Titan Blue',  'hex' => '#3a4a6b'],
            ],
            'storage_options' => ['256 GB', '512 GB', '1 TB'],
        ]);

        /* ── Accessory recommendations ────────────────────────────── */
        $s25ultra->accessories()->attach([$buds3pro->id, $charger45->id, $caseS25->id]);
        $s24fe->accessories()->attach([$buds3pro->id, $charger45->id, $ankerCable->id]);
        $iphone16promax->accessories()->attach([$airpods->id, $magsafe->id]);
        $iphone15->accessories()->attach([$airpods->id, $magsafe->id, $ankerCable->id]);
        $pixel9pro->accessories()->attach([$ankerCable->id, $buds3pro->id]);
        $xiaomi14t->accessories()->attach([$ankerCable->id, $buds3pro->id, $charger45->id]);

        /* ── User Segments ───────────────────────────────────────── */
        // Plan segments (paired with DemoUser.plan_type)
        $prepaid = UserSegment::create([
            'name'        => 'Prepaid',
            'slug'        => 'prepaid',
            'description' => 'Perdorues me plan prepaid - paguajne kur duan',
        ]);
        $postpaid = UserSegment::create([
            'name'        => 'Postpaid',
            'slug'        => 'postpaid',
            'description' => 'Perdorues me kontrate mujore - prioritet i larte',
        ]);

        // Account-type segments (paired with DemoUser.account_type) — replace
        // the legacy per-product "zbritje manuale" with a single percentage per
        // group, applied on top of the formula discount.
        UserSegment::create([
            'name'                     => 'Personal',
            'slug'                     => 'personal',
            'description'              => 'Llogari personale (klientet e zakonshem).',
            'account_discount_percent' => 0,
        ]);
        UserSegment::create([
            'name'                     => 'Business',
            'slug'                     => 'business',
            'description'              => 'Llogari biznesi - zbritje manuale e dedikuar.',
            'account_discount_percent' => 8,
        ]);

        /* ── Discount Formulas (single source of truth for plan + loyalty) ── */
        \App\Models\DiscountFormula::create([
            'segment_id'       => $prepaid->id,
            'base_percentage'  => 5,
            'yearly_increment' => 1,
            'max_years'        => 10,
            'max_discount'     => 15,
            'is_active'        => true,
        ]);
        \App\Models\DiscountFormula::create([
            'segment_id'       => $postpaid->id,
            'base_percentage'  => 12,
            'yearly_increment' => 2,
            'max_years'        => 10,
            'max_discount'     => 30,
            'is_active'        => true,
        ]);

        /* ── Offers ───────────────────────────────────────────────── */
        /*
         * Rule: a product should appear in ONLY ONE section.
         * - target_plan_type / min_loyalty_months > 0  → "Vetem per ty" (personal section)
         * - is_hot = true, no targeting                 → "Oferta HOT" (public section)
         */

        // Personal — postpaid exclusive deal on flagship
        Offer::create([
            'product_id'       => $s25ultra->id,
            'target_plan_type' => 'postpaid',
            'custom_discount'  => 8,
            'start_date'       => now()->subDays(2),
            'end_date'         => now()->addDays(28),
            'is_hot'           => false,
            'is_active'        => true,
            'label'            => 'Ekskluzive Postpaid',
        ]);

        // Personal — loyalty reward for 12+ months (any plan)
        Offer::create([
            'product_id'          => $iphone16promax->id,
            'target_plan_type'    => null,
            'min_loyalty_months'  => 12,
            'custom_discount'     => 7,
            'start_date'          => now()->subDays(1),
            'end_date'            => now()->addDays(30),
            'is_hot'              => false,
            'is_active'           => true,
            'label'               => 'Besnikerise 12+ muaj',
        ]);

        // Personal — postpaid on Xiaomi
        Offer::create([
            'product_id'       => $xiaomi14t->id,
            'target_plan_type' => 'postpaid',
            'custom_discount'  => 6,
            'start_date'       => now()->subDays(4),
            'end_date'         => now()->addDays(20),
            'is_hot'           => false,
            'is_active'        => true,
            'label'            => 'Deal Postpaid',
        ]);

        // Public HOT — weekend deal on Pixel 9 Pro
        Offer::create([
            'product_id'      => $pixel9pro->id,
            'target_plan_type' => null,
            'custom_discount' => 10,
            'start_date'      => now()->subDays(2),
            'end_date'        => now()->addDays(5),
            'is_hot'          => true,
            'is_active'       => true,
            'label'           => 'Weekend Deal',
        ]);

        // Public HOT — iPhone 15 clearance
        Offer::create([
            'product_id'      => $iphone15->id,
            'target_plan_type' => null,
            'custom_discount' => 12,
            'start_date'      => now()->subDays(3),
            'end_date'        => now()->addDays(14),
            'is_hot'          => true,
            'is_active'       => true,
            'label'           => 'Ulje Stoku',
        ]);

        // Public HOT — S24 FE
        Offer::create([
            'product_id'      => $s24fe->id,
            'target_plan_type' => null,
            'custom_discount' => 8,
            'start_date'      => now()->subDays(1),
            'end_date'        => now()->addDays(10),
            'is_hot'          => true,
            'is_active'       => true,
            'label'           => 'Flash Sale',
        ]);

        /* ── Demo Users ───────────────────────────────────────────── */
        DemoUser::create(['name' => 'Arben Hoxha',     'phone_number' => '+355 69 123 4567', 'plan_type' => 'postpaid', 'account_type' => 'personal', 'account_created_at' => now()->subMonths(30), 'loyalty_months' => 30]);
        DemoUser::create(['name' => 'Elira Shehu',     'phone_number' => '+355 68 234 5678', 'plan_type' => 'postpaid', 'account_type' => 'business', 'account_created_at' => now()->subMonths(14), 'loyalty_months' => 14]);
        DemoUser::create(['name' => 'Dritan Koci',     'phone_number' => '+355 67 345 6789', 'plan_type' => 'prepaid',  'account_type' => 'personal', 'account_created_at' => now()->subMonths(8),  'loyalty_months' => 8]);
        DemoUser::create(['name' => 'Mirela Brahimi',  'phone_number' => '+355 69 456 7890', 'plan_type' => 'prepaid',  'account_type' => 'personal', 'account_created_at' => now()->subMonths(3),  'loyalty_months' => 3]);
        DemoUser::create(['name' => 'Genti Tafaj',     'phone_number' => '+355 68 567 8901', 'plan_type' => 'postpaid', 'account_type' => 'personal', 'account_created_at' => now()->subMonths(6),  'loyalty_months' => 6]);
        DemoUser::create(['name' => 'Eljon Biznes shpk','phone_number' => '+355 69 999 0001','plan_type' => 'postpaid', 'account_type' => 'business', 'account_created_at' => now()->subMonths(20), 'loyalty_months' => 20]);

        /* ── Update category counts ──────────────────────────────── */
        $phones->update(['items_count'      => Product::where('category_id', $phones->id)->count()]);
        $accessories->update(['items_count' => Product::where('category_id', $accessories->id)->count()]);
    }
}
