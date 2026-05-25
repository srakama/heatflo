<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class AddFireplaceCategorySeeder extends Seeder
{
    public function run()
    {
        Category::firstOrCreate(
            ['slug' => 'fireplaces'],
            [
                'name' => 'Fireplaces',
            ]
        );
        
        $this->command->info('Fireplaces category added!');
    }
}
