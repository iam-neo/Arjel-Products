<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Owner
        $owner = User::firstOrCreate(
            ['email' => 'neo@arjel.com'],
            [
                'name' => 'Neo Rokamagar',
                'password' => Hash::make('password'),
            ]
        );
        $owner->assignRole('owner');

        // 2. Content Manager
        $content = User::firstOrCreate(
            ['email' => 'content@arjel.com'],
            [
                'name' => 'Sita Thapa',
                'password' => Hash::make('password'),
            ]
        );
        $content->assignRole('content_manager');

        // 3. Order Fulfillment
        $fulfillment = User::firstOrCreate(
            ['email' => 'fulfillment@arjel.com'],
            [
                'name' => 'Ram Bahadur',
                'password' => Hash::make('password'),
            ]
        );
        $fulfillment->assignRole('order_fulfillment');

        // 4. Support Staff
        $support = User::firstOrCreate(
            ['email' => 'support@arjel.com'],
            [
                'name' => 'Hari Maya',
                'password' => Hash::make('password'),
            ]
        );
        $support->assignRole('support_staff');
    }
}
