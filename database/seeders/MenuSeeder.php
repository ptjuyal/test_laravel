<?php
    namespace Database\Seeders;

    use App\Models\Menu;
    use Illuminate\Database\Seeder;

    class MenuSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         */
        public function run()
        {
            // Clear existing menus
            Menu::truncate();

            // Create main navigation structure
            $this->createMainNavigation();

            // Optionally create random test data
            // $this->createRandomMenus();
        }

        /**
         * Create a realistic main navigation structure
         */
        private function createMainNavigation()
        {
            // Home
            Menu::create([
                'title' => 'Home',
                'url' => '/',
                'icon' => '🏠',
                'order' => 1,
                'is_active' => true,
            ]);

            // About Us with children
            $about = Menu::create([
                'title' => 'About Us',
                'url' => '/about',
                'icon' => 'ℹ️',
                'order' => 2,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Our Team',
                'url' => '/about/team',
                'icon' => '👥',
                'order' => 1,
                'parent_id' => $about->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Our Story',
                'url' => '/about/story',
                'icon' => '📖',
                'order' => 2,
                'parent_id' => $about->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Careers',
                'url' => '/about/careers',
                'icon' => '💼',
                'order' => 3,
                'parent_id' => $about->id,
                'is_active' => true,
            ]);

            // Services with nested children
            $services = Menu::create([
                'title' => 'Services',
                'url' => '/services',
                'icon' => '⚙️',
                'order' => 3,
                'is_active' => true,
            ]);

            $webDev = Menu::create([
                'title' => 'Web Development',
                'url' => '/services/web-development',
                'icon' => '💻',
                'order' => 1,
                'parent_id' => $services->id,
                'is_active' => true,
            ]);

            // Third level menu items
            Menu::create([
                'title' => 'Frontend Development',
                'url' => '/services/web-development/frontend',
                'icon' => '🎨',
                'order' => 1,
                'parent_id' => $webDev->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Backend Development',
                'url' => '/services/web-development/backend',
                'icon' => '🔧',
                'order' => 2,
                'parent_id' => $webDev->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Mobile Apps',
                'url' => '/services/mobile-apps',
                'icon' => '📱',
                'order' => 2,
                'parent_id' => $services->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'SEO Services',
                'url' => '/services/seo',
                'icon' => '🔍',
                'order' => 3,
                'parent_id' => $services->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Digital Marketing',
                'url' => '/services/digital-marketing',
                'icon' => '📊',
                'order' => 4,
                'parent_id' => $services->id,
                'is_active' => true,
            ]);

            // Products
            $products = Menu::create([
                'title' => 'Products',
                'url' => '/products',
                'icon' => '🛍️',
                'order' => 4,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'SaaS Solutions',
                'url' => '/products/saas',
                'icon' => '☁️',
                'order' => 1,
                'parent_id' => $products->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Enterprise Tools',
                'url' => '/products/enterprise',
                'icon' => '🏢',
                'order' => 2,
                'parent_id' => $products->id,
                'is_active' => true,
            ]);

            // Resources
            $resources = Menu::create([
                'title' => 'Resources',
                'url' => '/resources',
                'icon' => '📚',
                'order' => 5,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Blog',
                'url' => '/resources/blog',
                'icon' => '✍️',
                'order' => 1,
                'parent_id' => $resources->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Documentation',
                'url' => '/resources/docs',
                'icon' => '📄',
                'order' => 2,
                'parent_id' => $resources->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Case Studies',
                'url' => '/resources/case-studies',
                'icon' => '📋',
                'order' => 3,
                'parent_id' => $resources->id,
                'is_active' => true,
            ]);

            Menu::create([
                'title' => 'Downloads',
                'url' => '/resources/downloads',
                'icon' => '⬇️',
                'order' => 4,
                'parent_id' => $resources->id,
                'is_active' => true,
            ]);

            // Contact
            Menu::create([
                'title' => 'Contact',
                'url' => '/contact',
                'icon' => '📧',
                'order' => 6,
                'is_active' => true,
            ]);
        }

        /**
         * Create random menu items for testing
         */
        private function createRandomMenus()
        {
            // Create 5 parent menus
            Menu::factory()
                ->count(5)
                ->parent()
                ->create()
                ->each(function ($parent) {
                    // Create 2-5 children for each parent
                    Menu::factory()
                        ->count(rand(2, 5))
                        ->child($parent->id)
                        ->create()
                        ->each(function ($child) {
                            // 30% chance to create grandchildren
                            if (rand(1, 100) <= 30) {
                                Menu::factory()
                                    ->count(rand(1, 3))
                                    ->child($child->id)
                                    ->create();
                            }
                        });
                });
        }
    }
?>