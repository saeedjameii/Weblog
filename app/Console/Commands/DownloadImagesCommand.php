<?php

namespace App\Console\Commands;

use App\Models\Image;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadImagesCommand extends Command
{
    /**
     * نام و امضای دستور در ترمینال.
     */
    protected $signature = 'images:fetch 
                            {--type=all : نوع دانلود: all, products, یا posts} 
                            {--limit= : حداکثر تعداد آیتم‌ها برای پردازش} 
                            {--force : دانلود مجدد و جایگزینی تصاویر حتی در صورت وجود}';

    /**
     * توضیحات دستور.
     */
    protected $description = 'دانلود و انتساب خودکار تصاویر باکیفیت و متناسب برای محصولات و مقالات فروشگاه';

    /**
     * بانک تصاویر منتخب و متناسب Unsplash بر اساس دسته‌بندی موضوعی.
     */
    private array $productImagePools = [
        'iphone' => [
            'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1565849904461-04a58ad377e0?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1512054502232-10a0a035d672?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1530319067432-f2a729c03db5?auto=format&fit=crop&w=800&q=80',
        ],
        'samsung' => [
            'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1584006682522-dc17d6c0d9ac?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=800&q=80',
        ],
        'xiaomi' => [
            'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1585060544812-6b45742d762f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=800&q=80',
        ],
        'macbook' => [
            'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=80',
        ],
        'laptop_gaming' => [
            'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=800&q=80',
        ],
        'tablet' => [
            'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1561154464-82e9adf32764?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1585790050230-5dd28404ccb9?auto=format&fit=crop&w=800&q=80',
        ],
        'watch' => [
            'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?auto=format&fit=crop&w=800&q=80',
        ],
        'headphones' => [
            'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1572536147248-ac59a8abfa4b?auto=format&fit=crop&w=800&q=80',
        ],
    ];

    /**
     * بانک تصاویر منتخب برای مقالات و اخبار تکنولوژی.
     */
    private array $postImagePool = [
        'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80',
        'https://images.unsplash.com/photo-1525547719571-a2d4ac8945e2?auto=format&fit=crop&w=900&q=80',
    ];

    /**
     * اجرای دستور.
     */
    public function handle(): int
    {
        $type = $this->option('type') ?? 'all';
        $limit = $this->option('limit') ? (int) $this->option('limit') : null;
        $force = (bool) $this->option('force');

        $this->info("🚀 شروع فرآیند دریافت خودکار تصاویر ({$type})...");

        $productsCount = 0;
        $postsCount = 0;

        if (in_array($type, ['all', 'products'])) {
            $productsCount = $this->processProducts($limit, $force);
        }

        if (in_array($type, ['all', 'posts'])) {
            $postsCount = $this->processPosts($limit, $force);
        }

        $this->newLine();
        $this->info("✨ عملیات با موفقیت به پایان رسید!");
        $this->line("📦 مجموع محصولات تصویردار شده: <comment>{$productsCount}</comment>");
        $this->line("📰 مجموع مقالات تصویردار شده: <comment>{$postsCount}</comment>");

        return Command::SUCCESS;
    }

    /**
     * پردازش و انتساب تصویر به محصولات.
     */
    private function processProducts(?int $limit, bool $force): int
    {
        $query = Product::query();

        if (! $force) {
            $query->whereDoesntHave('images');
        }

        if ($limit) {
            $query->limit($limit);
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            $this->warn("⚠️ محصولی بدون تصویر یافت نشد (یا قبلاً تصاویر ثبت شده است). برای جایگزینی از پرچم --force استفاده کنید.");
            return 0;
        }

        $this->line("\n📸 در حال پردازش {$products->count()} محصول...");
        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        $successCount = 0;

        foreach ($products as $index => $product) {
            $pool = $this->determineProductPool($product);
            $savedPath = $this->downloadWithFallback($pool, $index, 'products');

            if ($savedPath) {
                if ($force) {
                    // حذف عکس‌های قبلی
                    foreach ($product->images as $oldImg) {
                        Storage::disk('public')->delete($oldImg->path);
                        $oldImg->delete();
                    }
                }

                $product->images()->create(['path' => $savedPath]);
                $successCount++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        return $successCount;
    }

    /**
     * پردازش و انتساب تصویر به مقالات و اخبار.
     */
    private function processPosts(?int $limit, bool $force): int
    {
        $query = Post::query();

        if (! $force) {
            $query->whereDoesntHave('images');
        }

        if ($limit) {
            $query->limit($limit);
        }

        $posts = $query->get();

        if ($posts->isEmpty()) {
            $this->warn("⚠️ مقاله‌ای بدون تصویر یافت نشد.");
            return 0;
        }

        $this->line("\n📰 در حال پردازش {$posts->count()} مقاله وبلاگ...");
        $bar = $this->output->createProgressBar($posts->count());
        $bar->start();

        $successCount = 0;

        foreach ($posts as $index => $post) {
            $savedPath = $this->downloadWithFallback($this->postImagePool, $index, 'posts');

            if ($savedPath) {
                if ($force) {
                    foreach ($post->images as $oldImg) {
                        Storage::disk('public')->delete($oldImg->path);
                        $oldImg->delete();
                    }
                }

                $post->images()->create(['path' => $savedPath]);
                $successCount++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        return $successCount;
    }

    /**
     * تعیین استخر تصاویر متناسب با نام محصول.
     */
    private function determineProductPool(Product $product): array
    {
        $name = mb_strtolower($product->name);

        if (Str::contains($name, ['iphone', 'آیفون', 'اپل'])) {
            return $this->productImagePools['iphone'];
        } elseif (Str::contains($name, ['macbook', 'مک‌بوک'])) {
            return $this->productImagePools['macbook'];
        } elseif (Str::contains($name, ['ipad', 'آیپد', 'تبلت'])) {
            return $this->productImagePools['tablet'];
        } elseif (Str::contains($name, ['watch', 'ساعت'])) {
            return $this->productImagePools['watch'];
        } elseif (Str::contains($name, ['airpods', 'ایرپاد', 'هدفون', 'هندزفری', 'buds'])) {
            return $this->productImagePools['headphones'];
        } elseif (Str::contains($name, ['rog', 'tuf', 'legion', 'victus', 'nitro', 'loq', 'لپ‌تاپ', 'گیمینگ'])) {
            return $this->productImagePools['laptop_gaming'];
        } elseif (Str::contains($name, ['xiaomi', 'شیائومی', 'poco', 'redmi'])) {
            return $this->productImagePools['xiaomi'];
        } elseif (Str::contains($name, ['galaxy', 'سامسونگ'])) {
            return $this->productImagePools['samsung'];
        }

        return $this->productImagePools['samsung'];
    }

    /**
     * دانلود با مکانیزم Fallback در صورت بروز خطا در یک لینک خاص.
     */
    private function downloadWithFallback(array $pool, int $startIndex, string $folder): ?string
    {
        $poolCount = count($pool);
        if ($poolCount === 0) {
            return null;
        }

        $attempts = min(3, $poolCount);
        for ($i = 0; $i < $attempts; $i++) {
            $url = $pool[($startIndex + $i) % $poolCount];
            $savedPath = $this->downloadAndSaveImage($url, $folder);
            if ($savedPath) {
                return $savedPath;
            }
        }

        return null;
    }

    /**
     * دانلود فایل تصویر از اینترنت و ذخیره در دیسک public با نام امن.
     */
    private function downloadAndSaveImage(string $url, string $folder): ?string
    {
        try {
            $response = Http::timeout(12)
                ->retry(2, 250)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                ])
                ->get($url);

            if ($response->successful()) {
                $filename = Str::random(40) . '.jpg';
                $path = "{$folder}/{$filename}";

                Storage::disk('public')->put($path, $response->body());

                return $path;
            }
        } catch (\Throwable $e) {
            // در صورت خطای شبکه یا قطعی موقت نادیده بگیر تا فرآیند متوقف نشود
        }

        return null;
    }
}
