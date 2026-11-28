<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ExperienceItem;
use App\Models\Post;
use App\Models\PricingFeature;
use App\Models\PricingPlan;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectResult;
use App\Models\Service;
use App\Models\ServiceFeature;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\Statistic;
use App\Models\Tag;
use App\Models\TechStackItem;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
            RoleSeeder::class,
            WebsiteContentSeeder::class,
            SiteSettingsSeeder::class,
            LegalPagesSeeder::class,
            MediaSeeder::class,
            LegacyProjectToPortfolioSeeder::class,
            KawkbaPortfolioSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        )->assignRole('super_admin');
    }
}
