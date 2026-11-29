<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\CompareList;
use App\Models\Permission;
use App\Models\Post;
use App\Policies\PostPolicy;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Gate::policy(Post::class, PostPolicy::class);
        Gate::define('permission', function($user, $permission){
            return $user->hasPermission($permission);
        });

        Gate::define('access-panel', function($user){
            return $user->canAccessPanel();
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('تأیید نشانی ایمیل')
                ->view(
                    ['emails.auth.verify-email', 'emails.auth.verify-email-text'],
                    ['url' => $url, 'user' => $notifiable]
                );
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token){
            $url = route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);

            return (new MailMessage)->subject('بازیابی رمز عبور — چی بهتره؟')->view('emails.auth.reset-password', [
                'user' => $notifiable,
                'url' => $url,
            ]);
        });

        try{
            $permissions = cache()->remember('app_permission_names', 86400, function(){
                return (Schema::hasTable('permissions')) ? Permission::pluck('name')->all() : [];
            });

            foreach ($permissions as $permissionName) {
                Gate::define($permissionName, function($user) use ($permissionName){
                    return $user->hasPermission($permissionName);
                });
            } 
        } catch(\Throwable $e){

        }

        View::composer(['layout.header', 'components.product-card', 'products.show'], function ($view) {
            $request = request();
            $counts = $request->attributes->get('_nav_counts');

            if ($counts === null) {
                $counts = [
                    'navCartCount' => 0,
                    'navCompareCount' => 0,
                    'navCompareIds' => [],
                ];

                try {
                    $userId = auth('api')->id();
                    if ($userId) {
                        $compareIds = CompareList::where('user_id', $userId)->pluck('product_id')->all();
                        $counts['navCompareIds'] = array_map('intval', $compareIds);
                        $counts['navCompareCount'] = count($counts['navCompareIds']);

                        $cart = Cart::where('user_id', $userId)->first();
                        if ($cart) {
                            $counts['navCartCount'] += (int) $cart->items()->sum('quantity');
                        }
                    }

                    if ($request->hasSession() && $request->session()->isStarted()) {
                        $sessionId = $request->session()->getId();
                        $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
                        if ($guestCart) {
                            $counts['navCartCount'] += (int) $guestCart->items()->sum('quantity');
                        }
                    }
                } catch (\Throwable $e) {
                    // Fail safely when database tables or sessions are not ready.
                }

                $request->attributes->set('_nav_counts', $counts);
            }

            $view->with($counts);
        });
    }
}
