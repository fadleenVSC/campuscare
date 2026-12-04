<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Wi-Fi/Network', 'description' => 'Internet connectivity, router, and LAN port issues', 'icon' => 'wifi', 'color_code' => '#3B82F6', 'default_priority' => 'high'],
            ['name' => 'Electrical', 'description' => 'Power outlets, lighting, air conditioning, and switches', 'icon' => 'bolt', 'color_code' => '#F59E0B', 'default_priority' => 'high'],
            ['name' => 'Plumbing', 'description' => 'Leaks, clogged drains, restrooms, and water supply', 'icon' => 'wrench', 'color_code' => '#06B6D4', 'default_priority' => 'high'],
            ['name' => 'Cleanliness', 'description' => 'Trash disposal, spills, and classroom or hallway cleaning', 'icon' => 'sparkles', 'color_code' => '#10B981', 'default_priority' => 'low'],
            ['name' => 'Furniture/Equipment', 'description' => 'Broken chairs, desks, projectors, and lab equipment', 'icon' => 'chair', 'color_code' => '#8B5CF6', 'default_priority' => 'medium'],
            ['name' => 'Safety', 'description' => 'Fire hazards, broken locks, exposed wires, and security concerns', 'icon' => 'shield', 'color_code' => '#EF4444', 'default_priority' => 'high'],
            ['name' => 'Other', 'description' => 'General campus maintenance requests', 'icon' => 'question-mark-circle', 'color_code' => '#6B7280', 'default_priority' => 'low'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}