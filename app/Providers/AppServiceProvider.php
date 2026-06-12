<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\JournalEntry;
use App\Models\Account;
use App\Models\Product;

use App\Policies\JournalEntryPolicy;
use App\Policies\AccountPolicy;
use App\Policies\ProductPolicy;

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
        Gate::policy(JournalEntry::class, JournalEntryPolicy::class);
        Gate::policy(Account::class, AccountPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
    }
}