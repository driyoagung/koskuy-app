<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateViews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'view:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate all view files and folders structure under resources/views';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $views = [
            // Layouts
            'layouts/app.blade.php',
            'layouts/guest.blade.php',
            'layouts/admin.blade.php',
            'layouts/owner.blade.php',
            'layouts/tenant.blade.php',

            // Auth
            'auth/login.blade.php',
            'auth/register.blade.php',
            'auth/forgot-password.blade.php',

            // Admin
            'admin/dashboard/index.blade.php',
            'admin/users/index.blade.php',
            'admin/users/show.blade.php',
            'admin/kos/index.blade.php',
            'admin/kos/show.blade.php',
            'admin/kos/verify.blade.php',
            'admin/bookings/index.blade.php',
            'admin/bookings/show.blade.php',
            'admin/commissions/index.blade.php',
            'admin/commissions/history.blade.php',
            'admin/settings/index.blade.php',

            // Owner
            'owner/dashboard/index.blade.php',
            'owner/kos/index.blade.php',
            'owner/kos/create.blade.php',
            'owner/kos/edit.blade.php',
            'owner/kos/show.blade.php',
            'owner/bookings/index.blade.php',
            'owner/bookings/show.blade.php',
            'owner/bookings/confirm.blade.php',
            'owner/payments/index.blade.php',
            'owner/reviews/index.blade.php',

            // Tenant
            'tenant/dashboard/index.blade.php',
            'tenant/search/index.blade.php',
            'tenant/kos/show.blade.php',
            'tenant/bookings/index.blade.php',
            'tenant/bookings/create.blade.php',
            'tenant/bookings/show.blade.php',
            'tenant/payments/index.blade.php',
            'tenant/payments/create.blade.php',
            'tenant/reviews/create.blade.php',
            'tenant/reviews/index.blade.php',

            // Shared
            'shared/profile/edit.blade.php',
            'shared/profile/show.blade.php',
            'shared/kos/detail.blade.php',

            // Components
            'components/navbars/admin-navbar.blade.php',
            'components/navbars/owner-navbar.blade.php',
            'components/navbars/tenant-navbar.blade.php',
            'components/sidebars/admin-sidebar.blade.php',
            'components/sidebars/owner-sidebar.blade.php',
            'components/sidebars/tenant-sidebar.blade.php',
            'components/kos/card.blade.php',
            'components/kos/gallery.blade.php',
            'components/kos/facilities.blade.php',
        ];

        foreach ($views as $view) {
            $path = resource_path('views/' . $view);

            if (!File::exists(dirname($path))) {
                File::makeDirectory(dirname($path), 0777, true, true);
            }

            if (!File::exists($path)) {
                File::put($path, '');
                $this->info("✅ Created: resources/views/{$view}");
            } else {
                $this->warn("⚠️ Already exists: resources/views/{$view}");
            }
        }

        $this->info('🎉 All view files have been generated successfully!');
    }
}
