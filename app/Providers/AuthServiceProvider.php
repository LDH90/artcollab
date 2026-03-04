<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider; // ✅ Correct one

use App\Policies\ArticlePolicy;
use App\Policies\PartnerPolicy;
use App\Policies\BrandPolicy;
use App\Policies\ServiceProviderPolicy;
use App\Policies\EventOrganizerPolicy;
use App\Policies\CulturalInstitutionPolicy;
use App\Policies\EventPolicy;
use App\Models\Artist;
use App\Models\Brand;
use App\Models\Partner;
use App\Models\CulturalInstitution;
use App\Models\EventOrganizer;
use App\Models\ServiceProvider as ServiceProviderModel; // ✅ Alias your model
use App\Models\Article;
use App\Models\Event;
use App\Policies\PermissionPolicy;
use App\Models\Permission;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Artist::class => ArticlePolicy::class,
        Brand::class => BrandPolicy::class,
        Partner::class => PartnerPolicy::class,
        CulturalInstitution::class => CulturalInstitutionPolicy::class,
        EventOrganizer::class => EventOrganizerPolicy::class,
        ServiceProviderModel::class => ServiceProviderPolicy::class, // ✅ use alias
        Article::class => ArticlePolicy::class,
        Event::class => EventPolicy::class,
        Permission::class => PermissionPolicy::class,

    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability, $model = null) {
            if (is_string($ability) && str_contains($ability, ':')) {
                return $user->can($ability) ? true : false;
            }
            return null;
        });
    }
}