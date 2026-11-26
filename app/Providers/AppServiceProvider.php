<?php

namespace App\Providers;

use App\Models\Batch;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use App\Policies\BatchPolicy;
use App\Policies\MedicinePolicy;
use App\Policies\SalePolicy;
use App\Policies\SupplierPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Medicine::class, MedicinePolicy::class);
        Gate::policy(Supplier::class, SupplierPolicy::class);
        Gate::policy(Batch::class, BatchPolicy::class);
        Gate::policy(Sale::class, SalePolicy::class);

        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-master-data', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-inventory', fn (User $user): bool => $user->isAdmin());
        Gate::define('view-reports', fn (User $user): bool => $user->isAdmin());
        Gate::define('view-audit-logs', fn (User $user): bool => $user->isAdmin());
        Gate::define('process-sales', fn (User $user): bool => $user->is_active);
    }
}
