<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Checklist;
use App\Models\User;

class ChecklistSeeder extends Seeder
{
    public function run(): void
    {
        $defaultItems = [
            'Clear and professional header',
            'Personal bio included',
            'Skills listed',
            'Experience details',
            'Projects showcased',
            'Blogs displayed',
            'Contact information',
            'Portfolio is mobile-friendly',
            'External links validated',
            'Visual elements look consistent'
        ];

        $users = User::all();

        foreach($users as $user){
            foreach($defaultItems as $item){
                Checklist::firstOrCreate([
                    'user_id' => $user->id,
                    'item' => $item
                ]);
            }
        }
    }
}
