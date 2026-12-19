<?php

namespace App\Providers;

use App\Models\Address;
use App\Models\AdminActivityLog;
use App\Models\ArtisanStory;
use App\Models\HomepageBanner;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\PromoCampaign;
use App\Models\Review;
use App\Models\SellerProfile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Wishlist;
use App\Observers\OrderObserver;
use App\Observers\SellerProfileObserver;
use App\Policies\AddressPolicy;
use App\Policies\AdminActivityLogPolicy;
use App\Policies\ArtisanStoryPolicy;
use App\Policies\HomepageBannerPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ProductViewPolicy;
use App\Policies\PromoCampaignPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\SiteSettingPolicy;
use App\Policies\UserPolicy;
use App\Policies\WishlistPolicy;
use App\Services\SiteSettingsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SiteSettingsService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('pagination::tailwind');
        Blade::directive('money', static fn (string $expression): string => '<?php echo e(\App\Support\Money::format('.$expression.')); ?>');
        Gate::policy(Address::class, AddressPolicy::class);
        Gate::policy(AdminActivityLog::class, AdminActivityLogPolicy::class);
        Gate::policy(ArtisanStory::class, ArtisanStoryPolicy::class);
        Gate::policy(HomepageBanner::class, HomepageBannerPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(PromoCampaign::class, PromoCampaignPolicy::class);
        Gate::policy(ProductView::class, ProductViewPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);
        Gate::policy(SiteSetting::class, SiteSettingPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Wishlist::class, WishlistPolicy::class);
        View::composer('*', function ($view): void {
            $view->with('siteSettings', app(SiteSettingsService::class));
        });
        Order::observe(OrderObserver::class);
        SellerProfile::observe(SellerProfileObserver::class);
    }
}
