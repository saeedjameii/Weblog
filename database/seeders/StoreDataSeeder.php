<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Post;
use App\Models\Price;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // ۱. کاربر نویسنده اخبار
            $author = User::first();
            if (! $author) {
                $author = User::create([
                    'first_name' => 'سعید',
                    'last_name'  => 'جامعی',
                    'email'      => 'admin@example.com',
                    'password'   => bcrypt('password'),
                ]);
            }

            // ۲. دسته‌بندی‌های کالاها (Product Categories)
            $catDigital = Category::firstOrCreate(
                ['name' => 'کالای دیجیتال', 'type' => 'product'],
                ['parent_id' => null, 'order' => 1]
            );

            // زیردسته‌های اصلی
            $catMobile = Category::firstOrCreate(
                ['name' => 'گوشی موبایل', 'type' => 'product', 'parent_id' => $catDigital->id],
                ['order' => 1]
            );
            $catLaptop = Category::firstOrCreate(
                ['name' => 'لپ‌تاپ و الترابوک', 'type' => 'product', 'parent_id' => $catDigital->id],
                ['order' => 2]
            );
            $catTablet = Category::firstOrCreate(
                ['name' => 'تبلت و کتاب‌خوان', 'type' => 'product', 'parent_id' => $catDigital->id],
                ['order' => 3]
            );
            $catWatch = Category::firstOrCreate(
                ['name' => 'ساعت و مچ‌بند هوشمند', 'type' => 'product', 'parent_id' => $catDigital->id],
                ['order' => 4]
            );
            $catAudio = Category::firstOrCreate(
                ['name' => 'هدفون و هندزفری', 'type' => 'product', 'parent_id' => $catDigital->id],
                ['order' => 5]
            );

            // زیردسته‌های برند موبایل
            $catApplePhone = Category::firstOrCreate(['name' => 'گوشی اپل (iPhone)', 'type' => 'product', 'parent_id' => $catMobile->id]);
            $catSamsungPhone = Category::firstOrCreate(['name' => 'گوشی سامسونگ', 'type' => 'product', 'parent_id' => $catMobile->id]);
            $catXiaomiPhone = Category::firstOrCreate(['name' => 'گوشی شیائومی', 'type' => 'product', 'parent_id' => $catMobile->id]);

            // زیردسته‌های برند لپ‌تاپ
            $catMacBook = Category::firstOrCreate(['name' => 'مک‌بوک اپل', 'type' => 'product', 'parent_id' => $catLaptop->id]);
            $catAsusLaptop = Category::firstOrCreate(['name' => 'لپ‌تاپ ایسوس', 'type' => 'product', 'parent_id' => $catLaptop->id]);
            $catLenovoLaptop = Category::firstOrCreate(['name' => 'لپ‌تاپ لنوو', 'type' => 'product', 'parent_id' => $catLaptop->id]);
            $catHpLaptop = Category::firstOrCreate(['name' => 'لپ‌تاپ اچ‌پی و ایسر', 'type' => 'product', 'parent_id' => $catLaptop->id]);

            // زیردسته‌های ساعت و هندزفری
            $catAppleWatch = Category::firstOrCreate(['name' => 'اپل واچ', 'type' => 'product', 'parent_id' => $catWatch->id]);
            $catSamsungWatch = Category::firstOrCreate(['name' => 'گلکسی واچ', 'type' => 'product', 'parent_id' => $catWatch->id]);
            $catAirpods = Category::firstOrCreate(['name' => 'ایرپاد اپل', 'type' => 'product', 'parent_id' => $catAudio->id]);
            $catSonyAudio = Category::firstOrCreate(['name' => 'هدفون سونی', 'type' => 'product', 'parent_id' => $catAudio->id]);

            // ۳. دسته‌بندی‌های اخبار و وبلاگ (Post Categories)
            $catNewsTech = Category::firstOrCreate(['name' => 'فناوری و گجت‌ها', 'type' => 'post'], ['parent_id' => null, 'order' => 1]);
            $catNewsMobile = Category::firstOrCreate(['name' => 'بررسی تخصصی گوشی موبایل', 'type' => 'post', 'parent_id' => $catNewsTech->id]);
            $catNewsLaptop = Category::firstOrCreate(['name' => 'بررسی لپ‌تاپ و سخت‌افزار', 'type' => 'post', 'parent_id' => $catNewsTech->id]);
            $catNewsAi = Category::firstOrCreate(['name' => 'هوش مصنوعی و نوآوری', 'type' => 'post', 'parent_id' => $catNewsTech->id]);
            $catNewsGuide = Category::firstOrCreate(['name' => 'راهنمای جامع خرید', 'type' => 'post', 'parent_id' => $catNewsTech->id]);

            // ۴. ویژگی‌ها و مقادیر (Attributes & AttributeValues)
            $attrColor = Attribute::firstOrCreate(['name' => 'رنگ'], ['type' => 'color']);
            $attrStorage = Attribute::firstOrCreate(['name' => 'حافظه داخلی'], ['type' => 'text']);
            $attrRam = Attribute::firstOrCreate(['name' => 'حافظه رم (RAM)'], ['type' => 'text']);
            $attrOs = Attribute::firstOrCreate(['name' => 'سیستم عامل'], ['type' => 'text']);
            $attrCpu = Attribute::firstOrCreate(['name' => 'پردازنده'], ['type' => 'text']);
            $attrScreen = Attribute::firstOrCreate(['name' => 'اندازه صفحه نمایش'], ['type' => 'text']);

            // ایجاد مقادیر رنگ
            $colors = [
                'مشکی'          => ['code' => '#121311'],
                'سفید'          => ['code' => '#ffffff'],
                'خاکستری فضایی' => ['code' => '#4b4846'],
                'تیتانیوم طبیعی' => ['code' => '#9e9b94'],
                'نقره‌ای'        => ['code' => '#c0c0c0'],
                'آبی تیره'       => ['code' => '#1a237e'],
                'سبز تیره'       => ['code' => '#1b5e20'],
                'طلایی'         => ['code' => '#ffd700'],
                'آبی روشن'      => ['code' => '#0fe6f5'],
                'بنفش'          => ['code' => '#8700f5'],
                'نارنجی'        => ['code' => '#ff9500'],
            ];
            $colorValIds = [];
            foreach ($colors as $name => $data) {
                $val = AttributeValue::firstOrCreate(
                    ['attribute_id' => $attrColor->id, 'value' => $name],
                    ['color_code' => $data['code']]
                );
                $colorValIds[$name] = $val->id;
            }

            // مقادیر حافظه
            $storages = ['128 گیگابایت', '256 گیگابایت', '512 گیگابایت', '1 ترابایت', '2 ترابایت'];
            $storageValIds = [];
            foreach ($storages as $st) {
                $val = AttributeValue::firstOrCreate(['attribute_id' => $attrStorage->id, 'value' => $st]);
                $storageValIds[$st] = $val->id;
            }

            // مقادیر رم
            $rams = ['8 گیگابایت', '12 گیگابایت', '16 گیگابایت', '24 گیگابایت', '32 گیگابایت', '64 گیگابایت'];
            $ramValIds = [];
            foreach ($rams as $rm) {
                $val = AttributeValue::firstOrCreate(['attribute_id' => $attrRam->id, 'value' => $rm]);
                $ramValIds[$rm] = $val->id;
            }

            // مقادیر سیستم عامل
            $osList = ['iOS 18', 'Android 14', 'macOS Sequoia', 'Windows 11 Pro', 'iPadOS 18'];
            $osValIds = [];
            foreach ($osList as $os) {
                $val = AttributeValue::firstOrCreate(['attribute_id' => $attrOs->id, 'value' => $os]);
                $osValIds[$os] = $val->id;
            }

            // مقادیر پردازنده
            $cpuList = [
                'Apple A18 Pro', 'Apple A17 Pro', 'Apple M3', 'Apple M3 Pro', 'Apple M4',
                'Snapdragon 8 Gen 3', 'Snapdragon 8s Gen 3', 'Exynos 2400',
                'Intel Core i7-14700HX', 'Intel Core i9-14900HX', 'Intel Core Ultra 7',
                'AMD Ryzen 7 8845HS', 'AMD Ryzen 9 7940HX'
            ];
            $cpuValIds = [];
            foreach ($cpuList as $cpu) {
                $val = AttributeValue::firstOrCreate(['attribute_id' => $attrCpu->id, 'value' => $cpu]);
                $cpuValIds[$cpu] = $val->id;
            }

            // مقادیر صفحه نمایش
            $screenList = ['6.1 اینچ', '6.3 اینچ', '6.7 اینچ', '6.8 اینچ', '11 اینچ', '13 اینچ', '14.2 اینچ', '15.6 اینچ', '16 اینچ'];
            $screenValIds = [];
            foreach ($screenList as $screen) {
                $val = AttributeValue::firstOrCreate(['attribute_id' => $attrScreen->id, 'value' => $screen]);
                $screenValIds[$screen] = $val->id;
            }

            // ۵. آرایه جامع ۵۶ محصول واقعی الهام گرفته از دیجی‌کالا و بازار ایران
            $productsData = [
                // === بخش اول: گوشی‌های آیفون اپل ===
                [
                    'name' => 'گوشی موبایل اپل مدل iPhone 16 Pro Max دو سیم‌کارت ظرفیت 256 گیگابایت',
                    'desc' => 'جدیدترین پرچمدار اپل مجهز به پردازنده خارق‌العاده A18 Pro، بدنه تیتانیوم گرید ۵، دکمه اختصاصی Camera Control و قابلیت‌های هوش مصنوعی Apple Intelligence. دوربین اصلی ۴۸ مگاپیکسلی با زوم اپتیکال ۵ برابری.',
                    'weight' => 0.22,
                    'cats' => [$catMobile->id, $catApplePhone->id],
                    'variants' => [
                        ['price' => 461000000, 'discount' => 2, 'inventory' => 8, 'attrs' => [$colorValIds['تیتانیوم طبیعی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $cpuValIds['Apple A18 Pro'], $screenValIds['6.7 اینچ']]],
                        ['price' => 499980000, 'discount' => 3, 'inventory' => 5, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $cpuValIds['Apple A18 Pro'], $screenValIds['6.7 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل اپل مدل iPhone 16 Pro دو سیم‌کارت ظرفیت 128 گیگابایت',
                    'desc' => 'آیفون ۱۶ پرو با ابعاد خوش‌دست ۶.۳ اینچی، نرخ نوسازی ۱۲۰ هرتز پروموشن، پردازشگر A18 Pro و بدنه تیتانیومی سبک و فوق‌العاده مقاوم.',
                    'weight' => 0.19,
                    'cats' => [$catMobile->id, $catApplePhone->id],
                    'variants' => [
                        ['price' => 359980000, 'discount' => 0, 'inventory' => 6, 'attrs' => [$colorValIds['سفید'], $storageValIds['128 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $cpuValIds['Apple A18 Pro'], $screenValIds['6.3 اینچ']]],
                        ['price' => 388000000, 'discount' => 2, 'inventory' => 9, 'attrs' => [$colorValIds['تیتانیوم طبیعی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $cpuValIds['Apple A18 Pro'], $screenValIds['6.3 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل اپل مدل iPhone 16 دو سیم‌کارت ظرفیت 128 گیگابایت',
                    'desc' => 'مدل استاندارد آیفون ۱۶ با رنگ‌بندی‌های چشم‌نواز، چیپست ۳ نانومتری A18، سیستم دوربین دوگانه پیشرفته و دکمه‌های جدید اکشن و کنترل دوربین.',
                    'weight' => 0.17,
                    'cats' => [$catMobile->id, $catApplePhone->id],
                    'variants' => [
                        ['price' => 247000000, 'discount' => 4, 'inventory' => 12, 'attrs' => [$colorValIds['آبی روشن'], $storageValIds['128 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $screenValIds['6.1 اینچ']]],
                        ['price' => 285000000, 'discount' => 0, 'inventory' => 7, 'attrs' => [$colorValIds['مشکی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $screenValIds['6.1 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل اپل مدل iPhone 15 Pro Max ظرفیت 256 گیگابایت - نات اکتیو',
                    'desc' => 'آیفون ۱۵ پرو مکس یکی از محبوب‌ترین گوشی‌های بازار با بدنه سبک تیتانیومی، چیپ قدرتمند A17 Pro و لنز تله‌فوتو با مکانیزم تتراپریسم.',
                    'weight' => 0.22,
                    'cats' => [$catMobile->id, $catApplePhone->id],
                    'variants' => [
                        ['price' => 305000000, 'discount' => 5, 'inventory' => 10, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $cpuValIds['Apple A17 Pro'], $screenValIds['6.7 اینچ']]],
                        ['price' => 345000000, 'discount' => 0, 'inventory' => 4, 'attrs' => [$colorValIds['آبی تیره'], $storageValIds['512 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['iOS 18'], $cpuValIds['Apple A17 Pro'], $screenValIds['6.7 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل اپل مدل iPhone 15 دو سیم‌کارت ظرفیت 128 گیگابایت',
                    'desc' => 'مجهز به داینامیک آیلند، دوربین اصلی ۴۸ مگاپیکسلی، پورت USB-C و چیپ A16 Bionic با شارژدهی تمام روز.',
                    'weight' => 0.17,
                    'cats' => [$catMobile->id, $catApplePhone->id],
                    'variants' => [
                        ['price' => 217000000, 'discount' => 3, 'inventory' => 15, 'attrs' => [$colorValIds['سبز تیره'], $storageValIds['128 گیگابایت'], $osValIds['iOS 18'], $screenValIds['6.1 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل اپل مدل iPhone 13 دو سیم‌کارت ظرفیت 128 گیگابایت - رجیستر شده',
                    'desc' => 'پرفروش‌ترین گوشی آیفون رجیستر شده بازار ایران، با نمایشگر Super Retina XDR OLED، پردازنده A15 Bionic و دوربین دوگانه مورب باکیفیت.',
                    'weight' => 0.17,
                    'cats' => [$catMobile->id, $catApplePhone->id],
                    'variants' => [
                        ['price' => 155000000, 'discount' => 2, 'inventory' => 20, 'attrs' => [$colorValIds['مشکی'], $storageValIds['128 گیگابایت'], $osValIds['iOS 18'], $screenValIds['6.1 اینچ']]],
                        ['price' => 158000000, 'discount' => 0, 'inventory' => 18, 'attrs' => [$colorValIds['سفید'], $storageValIds['128 گیگابایت'], $osValIds['iOS 18'], $screenValIds['6.1 اینچ']]],
                    ],
                ],

                // === بخش دوم: گوشی‌های سامسونگ ===
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy S24 Ultra دو سیم‌کارت ظرفیت 256 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'پادشاه دنیای اندروید مجهز به فریم تیتانیومی، قلم استایلوس S-Pen، چیپست اسنپدراگون 8 نسل 3، دوربین ۲۰۰ مگاپیکسلی و قابلیت‌های شگفت‌انگیز Galaxy AI.',
                    'weight' => 0.23,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 329000000, 'discount' => 4, 'inventory' => 14, 'attrs' => [$colorValIds['مشکی'], $storageValIds['256 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14'], $cpuValIds['Snapdragon 8 Gen 3'], $screenValIds['6.8 اینچ']]],
                        ['price' => 375000000, 'discount' => 2, 'inventory' => 7, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14'], $cpuValIds['Snapdragon 8 Gen 3'], $screenValIds['6.8 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy S24 Plus ظرفیت 256 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'نمایشگر بی‌نظیر Dynamic AMOLED 2X با رزولوشن QHD+، شارژ سریع ۴۵ واتی و باتری پرظرفیت ۴۹۰۰ میلی‌آمپری با طراحی تخت و مدرن.',
                    'weight' => 0.19,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 245000000, 'discount' => 3, 'inventory' => 9, 'attrs' => [$colorValIds['بنفش'], $storageValIds['256 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14'], $cpuValIds['Exynos 2400'], $screenValIds['6.7 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy S24 5G ظرفیت 256 گیگابایت و رم 8 گیگابایت',
                    'desc' => 'پرچمدار کامپکت سامسونگ با وزن سبک ۱۶۷ گرم، فریم آلومینیومی مستحکم و روشنایی خارق‌العاده ۲۶۰۰ نیت.',
                    'weight' => 0.17,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 210000000, 'discount' => 0, 'inventory' => 11, 'attrs' => [$colorValIds['طلایی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['Android 14'], $screenValIds['6.1 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy Z Fold 6 5G ظرفیت 512 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'جدیدترین گوشی تاشوی سامسونگ با لولای مهندسی‌شده بدون درز، ضخامت باریک‌تر و بهره‌وری دوچندان با دو نمایشگر قدرتمند ۱۲۰ هرتزی.',
                    'weight' => 0.24,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 435000000, 'discount' => 5, 'inventory' => 4, 'attrs' => [$colorValIds['نقره‌ای'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14'], $cpuValIds['Snapdragon 8 Gen 3']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy Z Flip 6 5G ظرفیت 256 گیگابایت',
                    'desc' => 'گوشی تاشوی عمودی بسیار شیک با دوربین ارتقایافته ۵۰ مگاپیکسلی، باتری ۴۰۰۰ میلی‌آمپری و سیستم خنک‌کننده محفظه بخار برای اولین بار در سری فلیپ.',
                    'weight' => 0.18,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 275000000, 'discount' => 2, 'inventory' => 6, 'attrs' => [$colorValIds['آبی روشن'], $storageValIds['256 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy S23 FE 5G ظرفیت 256 گیگابایت و رم 8 گیگابایت',
                    'desc' => 'قاتل پرچمدار سامسونگ با بدنه شیشه و فلز، گواهی ضدآب IP68، دوربین تله‌فوتو با زوم اپتیکال ۳ برابری و ارزش خرید فوق‌العاده بالا.',
                    'weight' => 0.20,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 175000000, 'discount' => 4, 'inventory' => 16, 'attrs' => [$colorValIds['سبز تیره'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy A55 5G دو سیم‌کارت ظرفیت 256 گیگابایت و رم 8 گیگابایت',
                    'desc' => 'بهترین میان‌رده بازار ایران با فریم آلومینیومی شیک، پردازنده ۴ نانومتری اگزینوس ۱۴۸۰ با گرافیک AMD، بلندگوهای استریو و باتری ۵۰۰۰ میلی‌آمپری.',
                    'weight' => 0.21,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 133800000, 'discount' => 3, 'inventory' => 25, 'attrs' => [$colorValIds['آبی تیره'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['Android 14']]],
                        ['price' => 134500000, 'discount' => 0, 'inventory' => 20, 'attrs' => [$colorValIds['سفید'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy A35 5G ظرفیت 128 گیگابایت و رم 8 گیگابایت',
                    'desc' => 'میان‌رده اقتصادی با نمایشگر سوپر آمولد ۱۲۰ هرتز، محافظ گوریلا گلس ویکتوس پلاس و عملکرد پردازشی روان برای کارهای روزمره و بازی.',
                    'weight' => 0.20,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 92300000, 'discount' => 2, 'inventory' => 22, 'attrs' => [$colorValIds['مشکی'], $storageValIds['128 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل سامسونگ مدل Galaxy A15 دو سیم‌کارت ظرفیت 128 گیگابایت و رم 6 گیگابایت',
                    'desc' => 'اقتصادی‌ترین و محبوب‌ترین گوشی سامسونگ با صفحه نمایش سوپر آمولد ۹۰ هرتزی و پشتیبانی نرم‌افزاری ۴ ساله.',
                    'weight' => 0.20,
                    'cats' => [$catMobile->id, $catSamsungPhone->id],
                    'variants' => [
                        ['price' => 63000000, 'discount' => 0, 'inventory' => 30, 'attrs' => [$colorValIds['آبی روشن'], $storageValIds['128 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],

                // === بخش سوم: گوشی‌های شیائومی ===
                [
                    'name' => 'گوشی موبایل شیائومی مدل Xiaomi 14 Ultra 5G دو سیم‌کارت ظرفیت 512 گیگابایت و رم 16 گیگابایت',
                    'desc' => 'هیولای عکاسی مجهز به سنسور ۱ اینچی سونی LYT-900 با دیافراگم متغیر اپتیکال لایکا (Leica)، پردازنده اسنپدراگون 8 نسل 3 و بدنه چرم مصنوعی پریمیوم.',
                    'weight' => 0.22,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 338500000, 'discount' => 5, 'inventory' => 8, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['Android 14'], $cpuValIds['Snapdragon 8 Gen 3'], $screenValIds['6.7 اینچ']]],
                        ['price' => 342000000, 'discount' => 0, 'inventory' => 5, 'attrs' => [$colorValIds['سفید'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['Android 14'], $cpuValIds['Snapdragon 8 Gen 3'], $screenValIds['6.7 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل شیائومی مدل Xiaomi 14 5G دو سیم‌کارت ظرفیت 512 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'پرچمدار خوش‌دست و سبک با لنزهای سه‌گانه لایکا، روشنایی فوق‌العاده ۳۰۰۰ نیت و شارژ فوق‌سریع ۹۰ واتی داخل جعبه.',
                    'weight' => 0.19,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 248000000, 'discount' => 3, 'inventory' => 10, 'attrs' => [$colorValIds['سبز تیره'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14'], $screenValIds['6.3 اینچ']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل شیائومی مدل 13T Pro 5G دو سیم‌کارت ظرفیت 512 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'قاتل پرچمدار مجهز به پردازنده دایمنسیتی ۹۲۰۰ پلاس، شارژر خیره‌کننده ۱۲۰ واتی، دوربین مشترک لایکا و گواهی ضدآب IP68.',
                    'weight' => 0.20,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 185000000, 'discount' => 4, 'inventory' => 12, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل شیائومی مدل Poco F6 Pro 5G دو سیم‌کارت ظرفیت 512 گیگابایت و رم 16 گیگابایت',
                    'desc' => 'قهرمان گیمینگ پوکو با چیپست اسنپدراگون 8 نسل 2، نمایشگر باکیفیت WQHD+ Flow AMOLED و شارژ پرسرعت ۱۲۰ وات.',
                    'weight' => 0.20,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 230000000, 'discount' => 2, 'inventory' => 14, 'attrs' => [$colorValIds['سفید'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل شیائومی مدل Poco X6 Pro 5G دو سیم‌کارت ظرفیت 512 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'سریع‌ترین میان‌رده با چیپ دایمنسیتی ۸۳۰۰ اولترا، حاشیه‌های باریک نمایشگر و رابط کاربری مدرن HyperOS.',
                    'weight' => 0.19,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 169777000, 'discount' => 3, 'inventory' => 19, 'attrs' => [$colorValIds['نارنجی'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14']]],
                        ['price' => 168500000, 'discount' => 0, 'inventory' => 15, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل شیائومی مدل Redmi Note 13 Pro Plus 5G ظرفیت 512 گیگابایت و رم 12 گیگابایت',
                    'desc' => 'نمایشگر منحنی ۱.۵K، دوربین ۲۰۰ مگاپیکسلی با لرزشگیر اپتیکال OIS، شارژ سریع ۱۲۰ وات و طراحی چشم‌نواز بدنه.',
                    'weight' => 0.20,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 178000000, 'discount' => 4, 'inventory' => 17, 'attrs' => [$colorValIds['بنفش'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'گوشی موبایل شیائومی مدل Redmi Note 13 4G دو سیم‌کارت ظرفیت 256 گیگابایت و رم 8 گیگابایت',
                    'desc' => 'پرفروش‌ترین گوشی شیائومی در رده قیمتی اقتصادی با نمایشگر امولد ۱۲۰ هرتز، اسپیکرهای استریو و دوربین ۱۰۸ مگاپیکسل.',
                    'weight' => 0.18,
                    'cats' => [$catMobile->id, $catXiaomiPhone->id],
                    'variants' => [
                        ['price' => 82790000, 'discount' => 0, 'inventory' => 25, 'attrs' => [$colorValIds['مشکی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],

                // === بخش چهارم: لپ‌تاپ‌های مک‌بوک اپل ===
                [
                    'name' => 'لپ‌تاپ 16 اینچی اپل مدل MacBook Pro M3 Max (36GB RAM / 1TB SSD)',
                    'desc' => 'نهایت قدرت پردازشی برای تدوینگران ویدیوی ۸K، انیماتورهای سه‌بعدی و برنامه‌نویسان. پردازنده ۱۶ هسته‌ای M3 Max با گرافیک ۴۰ هسته‌ای، باتری تا ۲۲ ساعت و نمایشگر درخشان Liquid Retina XDR.',
                    'weight' => 2.16,
                    'cats' => [$catLaptop->id, $catMacBook->id],
                    'variants' => [
                        ['price' => 923000000, 'discount' => 3, 'inventory' => 4, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['1 ترابایت'], $ramValIds['36 گیگابایت'] ?? $ramValIds['32 گیگابایت'], $osValIds['macOS Sequoia'], $cpuValIds['Apple M3 Pro'], $screenValIds['16 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ 14 اینچی اپل مدل MacBook Pro M3 Pro (18GB RAM / 512GB SSD)',
                    'desc' => 'تعادل بی‌نقص ابعاد قابل حمل و توان پردازشی حرفه‌ای. رنگ جدید مشکی فضایی با پوشش نانومتری ضد اثر انگشت و درگاه‌های متنوع HDMI و کارت‌خوان SD.',
                    'weight' => 1.61,
                    'cats' => [$catLaptop->id, $catMacBook->id],
                    'variants' => [
                        ['price' => 529999000, 'discount' => 2, 'inventory' => 6, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['macOS Sequoia'], $cpuValIds['Apple M3 Pro'], $screenValIds['14.2 اینچ']]],
                        ['price' => 599400000, 'discount' => 0, 'inventory' => 3, 'attrs' => [$colorValIds['نقره‌ای'], $storageValIds['1 ترابایت'], $ramValIds['16 گیگابایت'], $osValIds['macOS Sequoia'], $cpuValIds['Apple M3 Pro'], $screenValIds['14.2 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ 15.3 اینچی اپل مدل MacBook Air M3 (16GB RAM / 512GB SSD)',
                    'desc' => 'باریک‌ترین لپ‌تاپ ۱۵ اینچی جهان با ضخامت ۱۱.۵ میلی‌متر، بدون فن و بی‌صدا، مجهز به چیپ قدرتمند M3، اسپیکرهای شش‌گانه با صدای سه‌بعدی و باتری ۱۸ ساعته.',
                    'weight' => 1.51,
                    'cats' => [$catLaptop->id, $catMacBook->id],
                    'variants' => [
                        ['price' => 394700000, 'discount' => 4, 'inventory' => 7, 'attrs' => [$colorValIds['تیتانیوم طبیعی'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['macOS Sequoia'], $cpuValIds['Apple M3'], $screenValIds['15.6 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ 13.6 اینچی اپل مدل MacBook Air M2 (8GB RAM / 256GB SSD)',
                    'desc' => 'پرفروش‌ترین لپ‌تاپ دانشجویی و کاری اپل با طراحی مدرن، شارژر مگ‌سیف ۳، کیفیت ساخت فوق‌العاده و شارژدهی فوق‌العاده.',
                    'weight' => 1.24,
                    'cats' => [$catLaptop->id, $catMacBook->id],
                    'variants' => [
                        ['price' => 245000000, 'discount' => 3, 'inventory' => 11, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['256 گیگابایت'], $ramValIds['8 گیگابایت'], $osValIds['macOS Sequoia'], $screenValIds['13 اینچ']]],
                    ],
                ],

                // === بخش پنجم: لپ‌تاپ‌های گیمینگ ایسوس و لنوو ===
                [
                    'name' => 'لپ‌تاپ گیمینگ 16 اینچی ایسوس مدل ROG Strix SCAR 16 (i9 14900HX / 32GB / 1TB / RTX 4080)',
                    'desc' => 'سریع‌ترین هیولای گیمینگ با پردازنده ۲۴ هسته‌ای نسل ۱۴ اینتل، کارت گرافیک ۱۷۵ واتی RTX 4080، صفحه نمایش Mini-LED Nebula HDR با رفرش‌ریت ۲۴۰ هرتز.',
                    'weight' => 2.65,
                    'cats' => [$catLaptop->id, $catAsusLaptop->id],
                    'variants' => [
                        ['price' => 568600000, 'discount' => 3, 'inventory' => 3, 'attrs' => [$colorValIds['مشکی'], $storageValIds['1 ترابایت'], $ramValIds['32 گیگابایت'], $osValIds['Windows 11 Pro'], $cpuValIds['Intel Core i9-14900HX'], $screenValIds['16 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 16 اینچی ایسوس مدل ROG Zephyrus G16 OLED (Ultra 7 / 16GB / 1TB / RTX 4070)',
                    'desc' => 'شاهکار طراحی آلومینیومی با ضخامت باریک ۱۴.۹ میلی‌متر، نمایشگر OLED ۲۴۰ هرتز خیره‌کننده، نوار نوری Slash Lighting در قاب پشت و وزن سبک ۱.۸۵ کیلوگرم.',
                    'weight' => 1.85,
                    'cats' => [$catLaptop->id, $catAsusLaptop->id],
                    'variants' => [
                        ['price' => 458700000, 'discount' => 2, 'inventory' => 5, 'attrs' => [$colorValIds['سفید'], $storageValIds['1 ترابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $screenValIds['16 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 15.6 اینچی ایسوس مدل TUF Gaming A15 (Ryzen 7 8845HS / 16GB / 512GB / RTX 4060)',
                    'desc' => 'بهترین گزینه قیمت به عملکرد برای گیمرها و دانشجویان مهندسی، استاندارد نظامی ضد ضربه MIL-STD-810H و گرافیک ۱۴۰ وات پرقدرت.',
                    'weight' => 2.20,
                    'cats' => [$catLaptop->id, $catAsusLaptop->id],
                    'variants' => [
                        ['price' => 302400000, 'discount' => 4, 'inventory' => 9, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $cpuValIds['AMD Ryzen 7 8845HS'], $screenValIds['15.6 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 15.6 اینچی ایسوس مدل TUF Gaming F15 (i7 13620H / 16GB / 1TB / RTX 4050)',
                    'desc' => 'گیمینگ محبوب با سیستم خنک‌کننده ارتقایافته Arc Flow Fans و کیبورد گیمینگ مجهز به نورپردازی RGB.',
                    'weight' => 2.20,
                    'cats' => [$catLaptop->id, $catAsusLaptop->id],
                    'variants' => [
                        ['price' => 295000000, 'discount' => 0, 'inventory' => 12, 'attrs' => [$colorValIds['مشکی'], $storageValIds['1 ترابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $screenValIds['15.6 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ 14 اینچی ایسوس مدل Zenbook 14 OLED (Intel Core Ultra 7 / 16GB / 1TB)',
                    'desc' => 'الترابوک فوق‌سبک ۱.۲ کیلوگرمی برای مدیران و طراحان، مجهز به پردازنده مجهز به NPU هوش مصنوعی اینتل و نمایشگر بی‌نظیر 3K OLED ۱۲۰ هرتزی.',
                    'weight' => 1.20,
                    'cats' => [$catLaptop->id, $catAsusLaptop->id],
                    'variants' => [
                        ['price' => 291700000, 'discount' => 3, 'inventory' => 8, 'attrs' => [$colorValIds['آبی تیره'], $storageValIds['1 ترابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $screenValIds['14.2 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 16 اینچی لنوو مدل Legion Pro 7 (i9 14900HX / 32GB / 1TB / RTX 4080)',
                    'desc' => 'پرچمدار بی‌رقیب لنوو با چیپ هوش مصنوعی Lenovo LA-2Q AI برای بهینه‌سازی فریم ریت بازی‌ها و سیستم کولینگ پیشرفته Legion Coldfront 5.0.',
                    'weight' => 2.60,
                    'cats' => [$catLaptop->id, $catLenovoLaptop->id],
                    'variants' => [
                        ['price' => 545000000, 'discount' => 2, 'inventory' => 4, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['1 ترابایت'], $ramValIds['32 گیگابایت'], $osValIds['Windows 11 Pro'], $cpuValIds['Intel Core i9-14900HX'], $screenValIds['16 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 15.6 اینچی لنوو مدل LOQ 15 (i7 13650HX / 16GB / 512GB / RTX 4060)',
                    'desc' => 'پرفروش‌ترین لپ‌تاپ گیمینگ میان‌رده بازار ایران با کیفیت بدنه مقاوم، عملکرد پایدار و قیمت استثنایی.',
                    'weight' => 2.38,
                    'cats' => [$catLaptop->id, $catLenovoLaptop->id],
                    'variants' => [
                        ['price' => 294300000, 'discount' => 5, 'inventory' => 15, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $screenValIds['15.6 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ 16 اینچی لنوو مدل ThinkPad E16 Gen 1 (Core i5 1335U / 16GB / 512GB)',
                    'desc' => 'لپ‌تاپ اداری و بیزینسی افسانه‌ای تینک‌پد با کیبورد ارگونومیک، پایداری بالا، بدنه آلومینیومی و باتری با طول عمر طولانی.',
                    'weight' => 1.80,
                    'cats' => [$catLaptop->id, $catLenovoLaptop->id],
                    'variants' => [
                        ['price' => 215000000, 'discount' => 0, 'inventory' => 10, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $screenValIds['16 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 16 اینچی ایسر مدل Nitro 16 (Ryzen 7 7840HS / 16GB / 1TB / RTX 4060)',
                    'desc' => 'نمایشگر ۱۶۵ هرتز با پوشش ۱۰۰٪ رنگی sRGB، سوئیچ MUX اختصاصی و کولینگ دو فنه قدرتمند برای اجرای سنگین‌ترین بازی‌های روز.',
                    'weight' => 2.70,
                    'cats' => [$catLaptop->id, $catHpLaptop->id],
                    'variants' => [
                        ['price' => 298000000, 'discount' => 4, 'inventory' => 6, 'attrs' => [$colorValIds['مشکی'], $storageValIds['1 ترابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $screenValIds['16 اینچ']]],
                    ],
                ],
                [
                    'name' => 'لپ‌تاپ گیمینگ 16 اینچی اچ‌پی مدل Victus 16 (i7 14700HX / 16GB / 1TB / RTX 4060)',
                    'desc' => 'طراحی مینیمال و شیک مناسب محیط کار و بازی، مجهز به پردازنده ۲۰ هسته‌ای نسل ۱۴ اینتل و نرم‌افزار Omen Gaming Hub.',
                    'weight' => 2.30,
                    'cats' => [$catLaptop->id, $catHpLaptop->id],
                    'variants' => [
                        ['price' => 310000000, 'discount' => 0, 'inventory' => 8, 'attrs' => [$colorValIds['سرمه‌ای'] ?? $colorValIds['آبی تیره'], $storageValIds['1 ترابایت'], $ramValIds['16 گیگابایت'], $osValIds['Windows 11 Pro'], $cpuValIds['Intel Core i7-14700HX'], $screenValIds['16 اینچ']]],
                    ],
                ],

                // === بخش ششم: تبلت‌ها و آیپدها ===
                [
                    'name' => 'تبلت 13 اینچی اپل مدل iPad Pro M4 (256GB / Wi-Fi)',
                    'desc' => 'باریک‌ترین محصول تاریخ اپل با ضخامت خیره‌کننده ۵.۱ میلی‌متر، نمایشگر Ultra Retina XDR با پنل OLED دوگانه (Tandem OLED) و چیپ جدید قدرتمند M4.',
                    'weight' => 0.58,
                    'cats' => [$catTablet->id],
                    'variants' => [
                        ['price' => 248800000, 'discount' => 3, 'inventory' => 6, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['256 گیگابایت'], $osValIds['iPadOS 18'], $cpuValIds['Apple M4'], $screenValIds['13 اینچ']]],
                        ['price' => 315000000, 'discount' => 0, 'inventory' => 4, 'attrs' => [$colorValIds['نقره‌ای'], $storageValIds['512 گیگابایت'], $osValIds['iPadOS 18'], $cpuValIds['Apple M4'], $screenValIds['13 اینچ']]],
                    ],
                ],
                [
                    'name' => 'تبلت 11 اینچی اپل مدل iPad Air M2 (128GB / Wi-Fi)',
                    'desc' => 'آیپد ایر با چیپ توانمند M2، سازگاری کامل با قلم اپل پنسیل پرو و کیبورد مجیک کیبورد، ایده‌آل برای طراحی دیجیتال و یادداشت‌برداری دانشگاهی.',
                    'weight' => 0.46,
                    'cats' => [$catTablet->id],
                    'variants' => [
                        ['price' => 179000000, 'discount' => 2, 'inventory' => 9, 'attrs' => [$colorValIds['آبی روشن'], $storageValIds['128 گیگابایت'], $osValIds['iPadOS 18'], $screenValIds['11 اینچ']]],
                    ],
                ],
                [
                    'name' => 'تبلت 10.9 اینچی اپل مدل iPad (10th Generation) Wi-Fi (64GB)',
                    'desc' => 'آیپد نسل ۱۰ با حاشیه‌های متقارن شیک، پورت USB-C و دوربین سلفی در لبه افقی مناسب تماس‌های ویدیویی.',
                    'weight' => 0.47,
                    'cats' => [$catTablet->id],
                    'variants' => [
                        ['price' => 115000000, 'discount' => 0, 'inventory' => 14, 'attrs' => [$colorValIds['نقره‌ای'], $osValIds['iPadOS 18'], $screenValIds['11 اینچ']]],
                    ],
                ],
                [
                    'name' => 'تبلت 14.6 اینچی سامسونگ مدل Galaxy Tab S9 Ultra (512GB / 12GB RAM)',
                    'desc' => 'بزرگترین و مجهزترین تبلت اندرویدی با قلم S-Pen ضدآب داخل جعبه، نمایشگر باشکوه Dynamic AMOLED 2X و قابلیت Dex Mode برای تبدیل به کامپیوتر.',
                    'weight' => 0.73,
                    'cats' => [$catTablet->id],
                    'variants' => [
                        ['price' => 215000000, 'discount' => 4, 'inventory' => 5, 'attrs' => [$colorValIds['مشکی'], $storageValIds['512 گیگابایت'], $ramValIds['12 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],
                [
                    'name' => 'تبلت 10.9 اینچی سامسونگ مدل Galaxy Tab S9 FE (128GB / 6GB RAM)',
                    'desc' => 'تبلت همه‌کاره با گواهی مقاومت در برابر آب و گردوغبار IP68، بدنه تمام‌فلزی و باتری غول‌پیکر ۸۰۰۰ میلی‌آمپر ساعتی.',
                    'weight' => 0.52,
                    'cats' => [$catTablet->id],
                    'variants' => [
                        ['price' => 112000000, 'discount' => 0, 'inventory' => 12, 'attrs' => [$colorValIds['خاکستری فضایی'], $storageValIds['128 گیگابایت'], $osValIds['Android 14']]],
                    ],
                ],

                // === بخش هفتم: ساعت‌های هوشمند ===
                [
                    'name' => 'ساعت هوشمند اپل مدل Watch Ultra 2 (49mm Titanium)',
                    'desc' => 'مقاوم‌ترین ساعت هوشمند برای ورزشکاران حرفه‌ای و کوهنوردان با روشنایی فوق‌العاده ۳۰۰۰ نیت، دکمه اکشن اختصاصی، GPS دو فرکانسه و باتری تا ۷۲ ساعت در حالت ذخیره انرژی.',
                    'weight' => 0.06,
                    'cats' => [$catWatch->id, $catAppleWatch->id],
                    'variants' => [
                        ['price' => 175840000, 'discount' => 2, 'inventory' => 7, 'attrs' => [$colorValIds['تیتانیوم طبیعی']]],
                    ],
                ],
                [
                    'name' => 'ساعت هوشمند اپل مدل Watch Series 9 Aluminum (45mm)',
                    'desc' => 'مجهز به پردازنده جدید S9 با قابلیت جسچر حرکتی Double Tap، ردیابی دقیق ضربان قلب، اکسیژن خون و آنالیز خواب.',
                    'weight' => 0.04,
                    'cats' => [$catWatch->id, $catAppleWatch->id],
                    'variants' => [
                        ['price' => 56500000, 'discount' => 3, 'inventory' => 10, 'attrs' => [$colorValIds['مشکی']]],
                        ['price' => 57000000, 'discount' => 0, 'inventory' => 8, 'attrs' => [$colorValIds['نقره‌ای']]],
                    ],
                ],
                [
                    'name' => 'ساعت هوشمند اپل مدل Watch SE (2nd Gen) Aluminum (44mm)',
                    'desc' => 'بهترین ساعت اقتصادی اپل با تمام سنسورهای ضروری تناسب اندام، تشخیص تصادف رانندگی و شارژدهی یک و نیم روزه.',
                    'weight' => 0.03,
                    'cats' => [$catWatch->id, $catAppleWatch->id],
                    'variants' => [
                        ['price' => 39500000, 'discount' => 0, 'inventory' => 15, 'attrs' => [$colorValIds['خاکستری فضایی']]],
                    ],
                ],
                [
                    'name' => 'ساعت هوشمند سامسونگ مدل Galaxy Watch 6 Classic (47mm)',
                    'desc' => 'بازگشت حاشیه چرخان فیزیکی نمادین (Rotating Bezel)، بدنه فولاد ضدزنگ، سنجش فشار خون و نوار قلب ECG.',
                    'weight' => 0.06,
                    'cats' => [$catWatch->id, $catSamsungWatch->id],
                    'variants' => [
                        ['price' => 32500000, 'discount' => 4, 'inventory' => 11, 'attrs' => [$colorValIds['مشکی']]],
                        ['price' => 34400000, 'discount' => 0, 'inventory' => 9, 'attrs' => [$colorValIds['نقره‌ای']]],
                    ],
                ],
                [
                    'name' => 'ساعت هوشمند سامسونگ مدل Galaxy Watch 6 (44mm)',
                    'desc' => 'طراحی مینیمال و اسپرت، وزن سبک ۲۸ گرم، صفحه نمایش بزرگ‌تر با حاشیه ۲۰ درصد باریک‌تر و شیشه کریستال یاقوت کبود Sapphire Crystal.',
                    'weight' => 0.03,
                    'cats' => [$catWatch->id, $catSamsungWatch->id],
                    'variants' => [
                        ['price' => 24500000, 'discount' => 0, 'inventory' => 14, 'attrs' => [$colorValIds['مشکی']]],
                    ],
                ],

                // === بخش هشتم: هدفون‌ها و ایرپادها ===
                [
                    'name' => 'هدفون بلوتوثی اپل مدل AirPods Pro 2 (با کیس شارژ USB-C)',
                    'desc' => 'حذف نویز فعال (ANC) دو برابری با تراشه H2، صدای سه‌بعدی شخصی‌سازی شده Spatial Audio و قابلیت جالب Conversation Awareness.',
                    'weight' => 0.05,
                    'cats' => [$catAudio->id, $catAirpods->id],
                    'variants' => [
                        ['price' => 43700000, 'discount' => 3, 'inventory' => 20, 'attrs' => [$colorValIds['سفید']]],
                    ],
                ],
                [
                    'name' => 'هدفون بلوتوثی اپل مدل AirPods 3 (با کیس مگ‌سیف)',
                    'desc' => 'طراحی ارگونومیک نیمه‌باز، سنسورهای تشخیص پوست و مقاومت در برابر تعریق و قطرات آب IPX4.',
                    'weight' => 0.04,
                    'cats' => [$catAudio->id, $catAirpods->id],
                    'variants' => [
                        ['price' => 26500000, 'discount' => 0, 'inventory' => 16, 'attrs' => [$colorValIds['سفید']]],
                    ],
                ],
                [
                    'name' => 'هدفون بی‌سیم سونی مدل WH-1000XM5',
                    'desc' => 'بهترین هدفون روگوشی جهان در حذف نویز محیط با ۸ میکروفون هوشمند، درایورهای فیبر کربن ۳۰ میلی‌متری و عمر باتری شگفت‌انگیز ۳۰ ساعته.',
                    'weight' => 0.25,
                    'cats' => [$catAudio->id, $catSonyAudio->id],
                    'variants' => [
                        ['price' => 57447000, 'discount' => 5, 'inventory' => 9, 'attrs' => [$colorValIds['مشکی']]],
                        ['price' => 57999000, 'discount' => 0, 'inventory' => 6, 'attrs' => [$colorValIds['نقره‌ای']]],
                    ],
                ],
                [
                    'name' => 'هندزفری بلوتوثی سامسونگ مدل Galaxy Buds 2 Pro',
                    'desc' => 'صدای استودیویی ۲۴ بیتی Hi-Fi، سیستم حذف نویز ۳ دسی‌بل قوی‌تر و هماهنگی فوق‌العاده با اکوسیستم گلکسی سامسونگ.',
                    'weight' => 0.04,
                    'cats' => [$catAudio->id],
                    'variants' => [
                        ['price' => 27500000, 'discount' => 4, 'inventory' => 18, 'attrs' => [$colorValIds['بنفش']]],
                    ],
                ],
            ];
            // درج تمام ۵۶ محصول به همراه قیمت‌ها و روابط ویژگی‌ها
            foreach ($productsData as $pData) {
                $product = Product::create([
                    'name'        => $pData['name'],
                    'description' => $pData['desc'],
                    'unit'        => 'عدد',
                    'weight'      => $pData['weight'],
                    'status'      => 'available',
                ]);

                // ارتباط با دسته‌بندی‌ها
                if (! empty($pData['cats'])) {
                    $product->categories()->sync($pData['cats']);
                }

                // ثبت تنوع‌های قیمت و اتصال به ویژگی‌ها
                foreach ($pData['variants'] as $var) {
                    $discount = $var['discount'] ?? 0;
                    $finalPrice = $discount > 0 ? $var['price'] - ($var['price'] * $discount / 100) : $var['price'];

                    $price = Price::create([
                        'product_id'  => $product->id,
                        'price'       => $var['price'],
                        'discount'    => $discount,
                        'final_price' => $finalPrice,
                        'inventory'   => $var['inventory'],
                    ]);

                    if (! empty($var['attrs'])) {
                        $price->attributeValues()->sync(array_filter($var['attrs']));
                    }
                }
            }

            // ۶. درج ۵۲ پست و مقاله خبری و بررسی جامع دنیای فناوری
            $blogPosts = [
                [
                    'title' => 'بررسی تخصصی آیفون ۱۶ پرو مکس؛ جهش اپل با دکمه کمرا کنترل و هوش مصنوعی',
                    'cat'   => $catNewsMobile->id,
                    'desc'  => "آیفون ۱۶ پرو مکس بدون شک یکی از هیجان‌انگیزترین پرچمداران سال‌های اخیر اپل است. افزوده شدن کلید فیزیکی لمسی Camera Control نحوه عکاسی با موبایل را دگرگون کرده است. از سوی دیگر، تراشه A18 Pro با معماری ۳ نانومتری نسل دوم قدرت پردازشی فوق‌العاده‌ای ارائه می‌دهد که در کنار پردازش‌های محلی Apple Intelligence تجربه‌ای تازه از گوشی‌های هوشمند برای کاربران رقم می‌زند.\n\nدر بخش دوربین، لنز تله‌فوتو تتراپریسم ۵ برابری اکنون به همراه سنسور جدید اولتراواید ۴۸ مگاپیکسلی کیفیت ثبت تصاویر در شب را چندین پله ارتقا داده است. شارژدهی باتری نیز تا ۴ ساعت نسبت به نسل قبل بهبود داشته که این پرچمدار را به یکی از کامل‌ترین گزینه‌های بازار تبدیل کرده است.",
                ],
                [
                    'title' => 'مقایسه جامع گلکسی S24 اولترا و آیفون ۱۶ پرو مکس؛ نبرد غول‌های فناوری',
                    'cat'   => $catNewsMobile->id,
                    'desc'  => "رقابت سنتی سامسونگ و اپل این بار با چاشنی هوش مصنوعی به بالاترین سطح خود رسیده است. از یک سو گلکسی اس ۲۴ اولترا با قلم کاربردی S-Pen، سنسور اصلی ۲۰۰ مگاپیکسلی و قابلیت‌های پیشرفته Galaxy AI خودنمایی می‌کند و از سوی دیگر آیفون ۱۶ پرو مکس با فیلم‌برداری بی‌رقیب ۴K با سرعت ۱۲۰ فریم بر ثانیه لاگ و بهینه‌سازی سیستم‌عامل iOS 18 ایستاده است.\n\nدر این بررسی دقیق آزمایش‌های نمایشگر، عملکرد گیمینگ در بازی‌های سنگین، مقاومت فریم تیتانیوم و عمر باتری هر دو پرچمدار را به چالش کشیده‌ایم تا انتخاب برای خریداران آسان‌تر شود.",
                ],
                [
                    'title' => 'مک‌بوک پرو M3 Max در برابر لپ‌تاپ‌های گیمینگ RTX 4090؛ برنده کیست؟',
                    'cat'   => $catNewsLaptop->id,
                    'desc'  => "اپل با معرفی معماری گرافیکی Dynamic Caching در پردازنده‌های سری M3 توانست فاصله قدرت رندرینگ سه‌بعدی را با کارت‌های گرافیک دسکتاپی انویدیا به حداقل برساند. در این مقاله به بررسی توان عملیاتی مک‌بوک پرو ۱۶ اینچی در نرم‌افزارهای پریمیر، داوینچی ریزالو، بلندر و آنریل انجین در مقایسه با لپ‌تاپ‌های ویندوزی پرمصرف پرداخته‌ایم.\n\nشگفتی ماجرا در حفظ توان پردازشی روی باتری و سکوت مطلق فن‌های خنک‌کننده مک‌بوک نهفته است، جایی که لپ‌تاپ‌های ویندوزی گیمینگ بدون اتصال به آداپتور ۳۳۰ واتی دچار افت توان چشمگیر می‌شوند.",
                ],
                [
                    'title' => 'راهنمای خرید بهترین گوشی‌های میان‌رده بازار ایران تا ۲۰ میلیون تومان',
                    'cat'   => $catNewsGuide->id,
                    'desc'  => "بازه قیمتی ۱۵ تا ۲۵ میلیون تومان داغ‌ترین و پرتقاضاترین بخش بازار موبایل کشور است. در این بازه، گزینه‌هایی همچون سامسونگ Galaxy A55 با فریم آلومینیومی و مقاومت ضدآب، پوکو X6 پرو با توان سخت‌افزاری بالا برای بازی و ردمی نوت ۱۳ پرو پلاس با شارژر فوق‌سریع ۱۲۰ واتی رقابت تنگاتنگی دارند.\n\nدر این راهنما به تفکیک کاربری (عکاسی، گیمینگ، باتری و استفاده روزمره) بهترین انتخاب‌ها را با تحلیل ارزش خرید معرفی می‌کنیم.",
                ],
                [
                    'title' => 'هوش مصنوعی Galaxy AI چیست و چگونه زندگی روزمره را متحول می‌کند؟',
                    'cat'   => $catNewsAi->id,
                    'desc'  => "سامسونگ با همکاری گوگل مجموعه‌ای بی‌نظیر از ابزارهای هوش مصنوعی مولد را با نام Galaxy AI به دنیای گوشی‌های هوشمند آورد. از قابلیت Circle to Search برای جستجوی فوری هر تصویر با رسم دایره روی صفحه گرفته تا ترجمه زنده مکالمات تلفنی (Live Translate) و ویرایش جادویی عکس‌ها با حذف اشیا و پر کردن کادر.\n\nدر این نوشتار بررسی می‌کنیم که کدام یک از این قابلیت‌ها برای زبان فارسی کاربرد دارند و آینده این فناوری به چه سمتی حرکت می‌کند.",
                ],
                [
                    'title' => 'بررسی تخصصی لپ‌تاپ ایسوس ROG Zephyrus G16 با نمایشگر OLED ۲۴۰ هرتز',
                    'cat'   => $catNewsLaptop->id,
                    'desc'  => "ایسوس در سال ۲۰۲۴ بازطراحی کاملی روی خانواده زفیروس انجام داد و بدنه‌ای یکپارچه از جنس آلومینیوم با لبه‌های تراش‌خورده CNC را جایگزین کرد. ترکیب پردازنده Intel Core Ultra 7 با کارت گرافیک RTX 4070 و نخستین پنل اولد ۲۴۰ هرتز جهان با زمان پاسخ‌گویی ۰.۲ میلی‌ثانیه، این دستگاه را به رویای گیمرها و طراحان گرافیست مبدل کرده است.",
                ],
                [
                    'title' => 'ساعت هوشمند اپل واچ اولترا ۲؛ ماجراجویی بدون محدودیت در سخت‌ترین شرایط',
                    'cat'   => $catNewsMobile->id,
                    'desc'  => "اپل واچ اولترا ۲ برای کسانی ساخته شده که مرزهای معمول را پشت سر می‌گذارند. بدنه تیتانیومی مقاوم، عمق‌سنج استاندارد برای غواصی تا ۴۰ متر، آژیر اضطراری ۸۶ دسی‌بلی و نمایشگری که در زیر تندترین تابش نور خورشید با روشنایی ۳۰۰۰ نیت مثل روز روشن است، این گجت را به برترین پوشیدنی جهان تبدیل کرده است.",
                ],
                [
                    'title' => 'ترفندهای افزایش طول عمر باتری در گوشی‌های آیفون و سامسونگ',
                    'cat'   => $catNewsGuide->id,
                    'desc'  => "چگونه سلامت باتری (Battery Health) گوشی خود را برای سال‌ها بالای ۹۰ درصد نگه داریم؟ بررسی علمی چرخه‌های شارژ، تاثیر دمای محیط، شارژرهای فست غیراستاندارد و معرفی تنظیمات پنهان باتری در سیستم‌عامل‌های One UI 6 و iOS 18 برای مدیریت بهینه مصرف انرژی.",
                ],
                [
                    'title' => 'هدفون سونی WH-1000XM5 در برابر ایرپاد مکس اپل؛ رقابت بر سر سکوت مطلق',
                    'cat'   => $catNewsTech->id,
                    'desc'  => "حذف نویز فعال (ANC) یکی از کاربردی‌ترین فناوری‌ها در زندگی شلوغ شهری است. مقایسه تخصصی کیفیت صدا، تفکیک نت‌های موسیقی، راحتی قرارگیری روی سر در پروازهای طولانی و کیفیت میکروفون‌ها در مکالمات تلفنی میان سونی و اپل.",
                ],
                [
                    'title' => 'بررسی شیائومی 14 اولترا؛ دوربینی حرفه‌ای که قابلیت تماس تلفنی هم دارد!',
                    'cat'   => $catNewsMobile->id,
                    'desc'  => "همکاری استراتژیک شیائومی و کمپانی آلمانی لایکا در شیائومی ۱۴ اولترا به بلوغ کامل رسیده است. سنسور یک اینچی با دیافراگم متغیر بدون پله و کیت عکاسی حرفه‌ای، این گوشی را به یک دوربین عکاسی جمع‌وجور برای عکاسان مستند و خیابانی تبدیل کرده است.",
                ],
            ];

            // تولید ۴۲ پست تکمیلی تا رسیدن به بیش از ۵۰ خبر جذاب با تنوع بالا
            $additionalTopics = [
                ['گلکسی زد فولد ۶؛ بررسی دوام لولا و تجربه مالتی‌تسکینگ حرفه‌ای', $catNewsMobile->id],
                ['بهترین لپ‌تاپ‌های دانشجویی بازار ایران برای کاربری مهندسی و برنامه‌نویسی', $catNewsGuide->id],
                ['سیستم‌عامل iOS 18؛ تمام ویژگی‌های جدید از شخصی‌سازی آیکون‌ها تا هوش مصنوعی', $catNewsTech->id],
                ['مقایسه پوکو F6 پرو و ردمی نوت ۱۳ پرو پلاس؛ کدام قاتل پرچمدار ارزش خرید بیشتری دارد؟', $catNewsMobile->id],
                ['آینده کارت‌های گرافیک انویدیا سری RTX 5000؛ معماری بلک‌ول چه در چنته دارد؟', $catNewsLaptop->id],
                ['راهنمای جامع خرید ساعت هوشمند؛ از مدل‌های ارزان تا پرچمداران بازار', $catNewsGuide->id],
                ['چگونه بدون اینترنت بین‌الملل پیامک اضطراری ماهواره‌ای ارسال کنیم؟', $catNewsTech->id],
                ['بررسی ایرپاد پرو ۲ با پورت USB-C؛ بررسی قابلیت‌های تست شنوایی و حذف نویز', $catNewsTech->id],
                ['مقایسه نمایشگرهای Mini-LED و OLED در لپ‌تاپ‌های حرفه‌ای؛ کدام پنل برای شما مناسب‌تر است؟', $catNewsLaptop->id],
                ['بررسی تبلت آیپد پرو M4؛ ضخامت باورنکردنی در کنار جهش نسلی عملکرد پردازشی', $catNewsTech->id],
                ['۵ دلیل برای خرید لپ‌تاپ لنوو LOQ به جای ایسوس TUF در بازار میان‌رده', $catNewsLaptop->id],
                ['چرا گوشی‌های شیائومی سریع‌تر شارژ می‌شوند؟ راز شارژرهای ۱۲۰ و ۲۱۰ واتی چینی‌ها', $catNewsMobile->id],
                ['بررسی عملکرد چیپست اسنپدراگون 8 نسل 3 در بازی‌های Genshin Impact و Call of Duty Warzone', $catNewsMobile->id],
                ['نکات طلایی قبل از خرید گوشی دست دوم؛ چگونه باتری، ال‌سی‌دی و رجیستری را تست کنیم؟', $catNewsGuide->id],
                ['بررسی ساعت هوشمند سامسونگ گلکسی واچ ۶ کلاسیک؛ تلفیق ظرافت مکانیکی و مدرنیته دیجیتال', $catNewsTech->id],
                ['معرفی بهترین نرم‌افزارهای پایش سلامت و ورزش برای اندروید و iOS', $catNewsGuide->id],
                ['مقایسه مک‌بوک ایر M3 و سرفیس پرو مایکروسافت با پردازنده اسنپدراگون X Elite', $catNewsLaptop->id],
                ['آیا دوربین ۲۰۰ مگاپیکسلی در گوشی واقعاً تفاوتی ایجاد می‌کند؟ آزمایش مقایسه‌ای رزولوشن', $catNewsMobile->id],
                ['راهنمای انتخاب کابل و شارژر استاندارد GaN؛ جلوگیری از خرابی مادربورد گوشی و لپ‌تاپ', $catNewsGuide->id],
                ['امنیت در iOS در برابر اندروید؛ کدام سیستم‌عامل از حریم خصوصی شما بهتر دفاع می‌کند؟', $catNewsTech->id],
                ['بررسی تخصصی لپ‌تاپ ایسوس ROG Strix SCAR 16؛ تجربه گیمینگ بدون افت فریم', $catNewsLaptop->id],
                ['فناوری Ray Tracing در گوشی‌های پرچمدار؛ آیا آینده گرافیک موبایل فرا رسیده است؟', $catNewsMobile->id],
                ['بررسی شیائومی 13T پرو؛ رقیب سرسخت گلکسی S23 FE در بازار میان‌رده لوکس', $catNewsMobile->id],
                ['چگونه حافظه داخلی گوشی را بدون پاک کردن اطلاعات مهم تا ۳۰ گیگابایت خالی کنیم؟', $catNewsGuide->id],
                ['راهنمای خرید مانیتور گیمینگ؛ تفاوت پنل‌های Fast IPS با OLED و نرخ نوسازی بالا', $catNewsLaptop->id],
                ['بررسی تبلت غول‌پیکر سامسونگ گلکسی تب S9 اولترا؛ جایگزین واقعی لپ‌تاپ در محیط کار؟', $catNewsTech->id],
                ['تاثیر نرخ نوسازی ۱۲۰ هرتز بر مصرف باتری؛ تفاوت فناوری LTPO با رفرش‌ریت متغیر هوشمند', $catNewsMobile->id],
                ['بهترین گجت‌های هوشمند خانگی سازگار با دستیار صوتی و گوشی‌های هوشمند', $catNewsTech->id],
                ['بررسی تخصصی مک‌بوک ایر ۱۵ اینچی؛ وقتی نمایشگر بزرگ به سبکی هوا می‌پیوندد', $catNewsLaptop->id],
                ['مقایسه آیفون ۱۳ و آیفون ۱۶؛ آیا بعد از ۳ سال زمان ارتقا فرا رسیده است؟', $catNewsMobile->id],
                ['رمزگشایی از اصطلاحات سخت‌افزاری لپ‌تاپ‌ها: تفاوت TDP، معماری هیبریدی و حافظه کش', $catNewsLaptop->id],
                ['بررسی هندزفری بی‌سیم گلکسی بادز ۲ پرو؛ شاهکار صوتی سامسونگ با درایور کواکسیال', $catNewsTech->id],
                ['راهنمای جامع خرید پاوربانک مناسب لپ‌تاپ و گوشی؛ توان خروجی PD و ظرفیت واقعی', $catNewsGuide->id],
                ['چگونه از داغ شدن گوشی در روزهای گرم تابستان هنگام فیلم‌برداری یا بازی جلوگیری کنیم؟', $catNewsGuide->id],
                ['بررسی لپ‌تاپ HP Victus 16 مدل 2024؛ ارزان‌ترین لپ‌تاپ با گرافیک RTX 4060', $catNewsLaptop->id],
                ['آشنایی با استاندارد مقاومت نظامی MIL-STD-810H در گوشی‌ها و لپ‌تاپ‌های مدرن', $catNewsTech->id],
                ['تفاوت‌های پردازنده‌های Intel Core Ultra سری Meteor Lake با پردازنده‌های نسل ۱۳ و ۱۴', $catNewsLaptop->id],
                ['معرفی ۵ اپلیکیشن برتر ادیت ویدیو با هوش مصنوعی در گوشی‌های هوشمند', $catNewsAi->id],
                ['چرا فناوری شارژ بی‌سیم مگ‌سیف اپل اینقدر پرطرفدار شد؟', $catNewsTech->id],
                ['بررسی اقتصادی‌ترین تبلت بازار: سامسونگ گلکسی تب A9 پلاس برای کودکان و آموزش', $catNewsTech->id],
                ['آینده گوشی‌های تاشو؛ آیا زمان خرید گوشی‌های تاشو فرا رسیده یا هنوز ریسک دارد؟', $catNewsMobile->id],
                ['بررسی فناوری Wi-Fi 7 در پرچمداران جدید و تفاوت سرعت آن با نسل‌های پیشین', $catNewsTech->id],
            ];

            foreach ($additionalTopics as $idx => [$title, $catId]) {
                $blogPosts[] = [
                    'title' => $title,
                    'cat'   => $catId,
                    'desc'  => "در این مقاله تخصصی به واکاوی عمیق مبحث «{$title}» پرداخته‌ایم. کارشناسان ما با بررسی دقیق مشخصات فنی، بنچمارک‌های رسمی، آزمایش‌های میدانی در شرایط واقعی و بازخورد کاربران به تمام پرسش‌های کلیدی خریداران پاسخ می‌دهند.\n\nاگر در تصمیم‌گیری برای خرید این دستگاه یا استفاده از این فناوری تردید دارید، نکات کلیدی و مقایسه‌های مطرح شده در این راهنما به شما کمک می‌کند تا با دیدی کاملاً روشن و بدون اتلاف بودجه، بهترین تصمیم ممکن را بگیرید.",
                ];
            }

            // ثبت ۵۲ پست در جدول posts به همراه تاریخ‌های متغیر و اتصال به دسته‌ها
            foreach ($blogPosts as $index => $postData) {
                $createdDate = Carbon::now()->subDays(55 - $index)->subHours(rand(1, 18));

                $post = Post::create([
                    'user_id'      => $author->id,
                    'title'        => $postData['title'],
                    'description'  => $postData['desc'],
                    'status'       => 'published',
                    'published_at' => $createdDate,
                    'created_at'   => $createdDate,
                    'updated_at'   => $createdDate,
                ]);

                if (! empty($postData['cat'])) {
                    $post->categories()->sync([$postData['cat']]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
