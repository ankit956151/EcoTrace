<?php

namespace Database\Seeders;

use App\Models\EwasteCategory;
use App\Models\PartnerProfile;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\RequestStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Categories
        $categories = [
            [
                'name' => 'Computers & IT Hardware',
                'code' => 'comp_it',
                'description' => 'Desktops, laptops, monitors, servers, switches, and network routers.',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Phones & Tablets',
                'code' => 'phones',
                'description' => 'Smartphones, feature phones, tablets, e-readers, and smartwatches.',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Consumer Electronics',
                'code' => 'consumer_elec',
                'description' => 'TVs, audio systems, microwave ovens, cameras, and gaming consoles.',
                'hazardous_level' => 'low',
                'is_active' => true,
            ],
            [
                'name' => 'Batteries & Energy Storage',
                'code' => 'batteries',
                'description' => 'Li-ion batteries, lead-acid UPS batteries, power banks, and dry cells.',
                'hazardous_level' => 'high',
                'is_active' => true,
            ],
            [
                'name' => 'Large White Goods',
                'code' => 'large_appliances',
                'description' => 'Refrigerators, washing machines, air conditioners, and dishwashers.',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            EwasteCategory::updateOrCreate(['code' => $cat['code']], $cat);
        }

        // 2. Seed Default Accounts (password: 'password')
        $commonPassword = Hash::make('password');

        // Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@ecotrace.test'],
            [
                'name' => 'Lead System Administrator',
                'password' => $commonPassword,
                'role' => 'admin',
                'phone' => '+91 98765 43210',
                'status' => 'active',
                'city' => 'Mumbai',
                'postal_code' => '400001',
            ]
        );

        // Seller / Partner User
        $partnerUser = User::updateOrCreate(
            ['email' => 'partner@ecotrace.test'],
            [
                'name' => 'GreenLogix Eco-Recyclers',
                'password' => $commonPassword,
                'role' => 'seller',
                'phone' => '+91 98200 11223',
                'status' => 'active',
                'city' => 'Mumbai',
                'postal_code' => '400051',
            ]
        );

        $partnerProfile = PartnerProfile::updateOrCreate(
            ['user_id' => $partnerUser->id],
            [
                'company_name' => 'GreenLogix Environmental Services Pvt Ltd',
                'registration_number' => 'MPCB/EW/REG/2026/089',
                'partner_type' => 'collector',
                'service_areas' => ['Mumbai', 'Thane', 'Navi Mumbai'],
                'verification_status' => 'verified',
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ]
        );

        // Customer User
        $customerUser = User::updateOrCreate(
            ['email' => 'customer@ecotrace.test'],
            [
                'name' => 'Ankit Sharma',
                'password' => $commonPassword,
                'role' => 'customer',
                'phone' => '+91 91234 56789',
                'status' => 'active',
                'address' => 'Flat 402, Greenfield Residency, Andheri West',
                'city' => 'Mumbai',
                'postal_code' => '400053',
            ]
        );

        // 3. Sample Demo Request
        $compCat = EwasteCategory::where('code', 'comp_it')->first();
        $sampleReq = PickupRequest::updateOrCreate(
            ['reference_no' => 'REQ-2026-DEMO01'],
            [
                'user_id' => $customerUser->id,
                'pickup_address' => $customerUser->address,
                'pickup_city' => $customerUser->city,
                'pickup_postal_code' => $customerUser->postal_code,
                'preferred_date' => now()->addDays(2)->toDateString(),
                'preferred_time_slot' => '10:00 - 13:00',
                'special_instructions' => 'Please bring cart for multiple towers.',
                'current_status' => 'submitted',
            ]
        );

        PickupRequestItem::updateOrCreate(
            ['pickup_request_id' => $sampleReq->id, 'item_name' => 'HP EliteDesk Tower PC'],
            [
                'category_id' => $compCat->id,
                'quantity' => 2,
                'condition' => 'repairable',
            ]
        );

        RequestStatusHistory::firstOrCreate(
            ['pickup_request_id' => $sampleReq->id, 'to_status' => 'submitted'],
            [
                'actor_id' => $customerUser->id,
                'reason' => 'Initial submission by customer',
                'created_at' => now(),
            ]
        );
    }
}
