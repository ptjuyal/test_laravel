<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition()
    {
        return [
            'title' => $this->faker->words(rand(1, 3), true),
            'url' => '/' . $this->faker->slug(2),
            'icon' => $this->faker->randomElement([
                '🏠', '📝', '⚙️', '👥', '📊', 
                '💼', '📧', '🔔', '🎯', '📱',
                null
            ]),
            'order' => $this->faker->numberBetween(1, 100),
            'parent_id' => null,
            'is_active' => $this->faker->boolean(90), // 90% active
        ];
    }

    /**
     * Indicate that the menu is a parent menu
     */
    public function parent()
    {
        return $this->state(function (array $attributes) {
            return [
                'parent_id' => null,
            ];
        });
    }

    /**
     * Indicate that the menu is a child menu
     */
    public function child($parentId)
    {
        return $this->state(function (array $attributes) use ($parentId) {
            return [
                'parent_id' => $parentId,
            ];
        });
    }

    /**
     * Indicate that the menu is inactive
     */
    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }
}
