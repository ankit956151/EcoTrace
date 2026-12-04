<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AuditLog;
use App\Models\EwasteCategory;
use App\Models\PartnerDocument;
use App\Models\PartnerProfile;
use App\Models\PickupEvent;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\ProcessingOutcome;
use App\Models\RequestStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with comprehensive, authentic production-ready records.
     */
    public function run(): void
    {
        $commonPassword = Hash::make('password');

        // ==========================================
        // 0. Clean up existing operational tables
        // ==========================================
        $tables = [
            'processing_outcomes',
            'pickup_events',
            'custody_transfers',
            'evidence_files',
            'assignments',
            'request_status_histories',
            'pickup_request_items',
            'pickup_requests',
            'partner_documents',
            'partner_profiles',
            'audit_logs',
            'notifications',
        ];

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            foreach ($tables as $t) {
                DB::table($t)->delete();
            }
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            foreach ($tables as $t) {
                DB::table($t)->truncate();
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // ==========================================
        // 1. Seed Dynamic Content & Categories
        // ==========================================
        $this->call(EwasteCategorySeeder::class);
        $this->call(HomepageContentSeeder::class);
        $this->call(BlogArticleSeeder::class);
        $this->call(GalleryImageSeeder::class);

        // Fetch categories for item mapping
        $catPhones = EwasteCategory::where('code', 'phones')->first();
        $catLaptops = EwasteCategory::where('code', 'laptops')->first();
        $catTablets = EwasteCategory::where('code', 'tablets')->first();
        $catDesktop = EwasteCategory::where('code', 'desktop_computers')->first();
        $catMonitors = EwasteCategory::where('code', 'monitors')->first();
        $catPrinters = EwasteCategory::where('code', 'printers')->first();
        $catBattery = EwasteCategory::where('code', 'batteries')->first();
        $catComponents = EwasteCategory::where('code', 'components')->first();
        $catAppliances = EwasteCategory::where('code', 'large_appliances')->first();
        $catComp = EwasteCategory::where('code', 'comp_it')->first() ?? $catLaptops;

        // ==========================================
        // 2. Administrators, Partners & Customers
        // ==========================================

        // Lead Admin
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

        // Partner 1: GreenLogix (Verified Partner)
        $partnerUser1 = User::updateOrCreate(
            ['email' => 'partner@ecotrace.test'],
            [
                'name' => 'GreenLogix Environmental Services',
                'password' => $commonPassword,
                'role' => 'seller',
                'phone' => '+91 98200 11223',
                'status' => 'active',
                'city' => 'Mumbai',
                'postal_code' => '400051',
            ]
        );

        $partnerProfile1 = PartnerProfile::updateOrCreate(
            ['user_id' => $partnerUser1->id],
            [
                'company_name' => 'GreenLogix Environmental Services Pvt Ltd',
                'registration_number' => 'MPCB/EW/REG/2026/0891',
                'partner_type' => 'collector',
                'service_areas' => ['Mumbai', 'Thane', 'Navi Mumbai', 'Pune'],
                'verification_status' => 'verified',
                'verified_at' => now()->subMonths(6),
                'verified_by' => $admin->id,
            ]
        );

        // Partner 1 Documents (Real PDFs on disk)
        PartnerDocument::create([
            'partner_profile_id' => $partnerProfile1->id,
            'document_type' => 'spcb_authorization',
            'document_number' => 'MPCB/RO-HQ/EW/CR-2026/0891',
            'file_path' => 'partner_documents/mpcb_greenlogix_auth.pdf',
            'original_filename' => 'MPCB_Consent_to_Operate_2026.pdf',
            'file_size' => 2291,
            'mime_type' => 'application/pdf',
            'expiry_date' => now()->addYears(3)->toDateString(),
            'verification_status' => 'verified',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subMonths(6),
        ]);

        PartnerDocument::create([
            'partner_profile_id' => $partnerProfile1->id,
            'document_type' => 'iso_certification',
            'document_number' => 'ISO-EMS-2026-IND-88301',
            'file_path' => 'partner_documents/iso14001_greenlogix.pdf',
            'original_filename' => 'ISO_14001_Environmental_Management.pdf',
            'file_size' => 2093,
            'mime_type' => 'application/pdf',
            'expiry_date' => now()->addYears(2)->toDateString(),
            'verification_status' => 'verified',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subMonths(6),
        ]);

        // Partner 2: EcoShred (Pending Partner - For Admin Verification Workflow)
        $partnerUser2 = User::updateOrCreate(
            ['email' => 'partner2@ecotrace.test'],
            [
                'name' => 'EcoShred Material Recovery LLP',
                'password' => $commonPassword,
                'role' => 'seller',
                'phone' => '+91 98200 44556',
                'status' => 'active',
                'city' => 'Delhi',
                'postal_code' => '110020',
            ]
        );

        $partnerProfile2 = PartnerProfile::updateOrCreate(
            ['user_id' => $partnerUser2->id],
            [
                'company_name' => 'EcoShred Material Recovery LLP',
                'registration_number' => 'CPCB/EPR-RECY/REG/2026/0042',
                'partner_type' => 'recycler',
                'service_areas' => ['Delhi', 'Noida', 'Gurugram', 'Faridabad'],
                'verification_status' => 'pending',
                'verified_at' => null,
                'verified_by' => null,
            ]
        );

        // Partner 2 Document (Pending review, Real PDF on disk)
        PartnerDocument::create([
            'partner_profile_id' => $partnerProfile2->id,
            'document_type' => 'cpcb_license',
            'document_number' => 'CPCB/EPR-RECY/REG/2026/0042',
            'file_path' => 'partner_documents/cpcb_ecoshred_license.pdf',
            'original_filename' => 'CPCB_Recycler_Accreditation.pdf',
            'file_size' => 2178,
            'mime_type' => 'application/pdf',
            'expiry_date' => now()->addYears(3)->toDateString(),
            'verification_status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        // Partner 3: Saahas Zero Waste (Verified Partner, Bengaluru)
        $partnerUser3 = User::updateOrCreate(
            ['email' => 'partner3@ecotrace.test'],
            [
                'name' => 'Saahas Zero Waste Systems',
                'password' => $commonPassword,
                'role' => 'seller',
                'phone' => '+91 98800 77889',
                'status' => 'active',
                'city' => 'Bengaluru',
                'postal_code' => '560100',
            ]
        );

        $partnerProfile3 = PartnerProfile::updateOrCreate(
            ['user_id' => $partnerUser3->id],
            [
                'company_name' => 'Saahas Zero Waste Recycling Systems Pvt Ltd',
                'registration_number' => 'SPCB/EW-DISM/KAR/2026/102',
                'partner_type' => 'dismantler',
                'service_areas' => ['Bengaluru', 'Electronic City', 'Whitefield', 'Mysuru'],
                'verification_status' => 'verified',
                'verified_at' => now()->subMonths(3),
                'verified_by' => $admin->id,
            ]
        );

        PartnerDocument::create([
            'partner_profile_id' => $partnerProfile3->id,
            'document_type' => 'spcb_authorization',
            'document_number' => 'SPCB/EW-DISM/KAR/2026/102',
            'file_path' => 'partner_documents/ewaste_dismantler_auth_2026.pdf',
            'original_filename' => 'SPCB_Dismantler_Authorization_2026.pdf',
            'file_size' => 2144,
            'mime_type' => 'application/pdf',
            'expiry_date' => now()->addYears(2)->toDateString(),
            'verification_status' => 'verified',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now()->subMonths(3),
        ]);

        // Customers
        // Customer 1: TechNova Solutions Ltd (Corporate Enterprise Generator)
        $customer1 = User::updateOrCreate(
            ['email' => 'customer@ecotrace.test'],
            [
                'name' => 'TechNova Solutions Ltd (Corporate Desk)',
                'password' => $commonPassword,
                'role' => 'customer',
                'phone' => '+91 98201 99887',
                'status' => 'active',
                'address' => 'Tower 3, Level 8, Platina IT Park, Bandra Kurla Complex',
                'city' => 'Mumbai',
                'postal_code' => '400051',
            ]
        );

        // Customer 2: Dr. Rajesh Sharma (Residential Generator)
        $customer2 = User::updateOrCreate(
            ['email' => 'customer2@ecotrace.test'],
            [
                'name' => 'Dr. Rajesh Sharma',
                'password' => $commonPassword,
                'role' => 'customer',
                'phone' => '+91 91234 56789',
                'status' => 'active',
                'address' => 'Flat 502, Palm Breeze Apartments, Lokhandwala Complex, Andheri West',
                'city' => 'Mumbai',
                'postal_code' => '400053',
            ]
        );

        // Customer 3: Apex Institute of Technology (Institutional Generator)
        $customer3 = User::updateOrCreate(
            ['email' => 'customer3@ecotrace.test'],
            [
                'name' => 'Apex Institute of Technology (Campus Asset Admin)',
                'password' => $commonPassword,
                'role' => 'customer',
                'phone' => '+91 99887 76655',
                'status' => 'active',
                'address' => 'Central Engineering Block, Main Campus, Powai',
                'city' => 'Mumbai',
                'postal_code' => '400076',
            ]
        );

        // =========================================================================
        // 3. Operational Pickup Requests Across All Lifecycles
        // =========================================================================

        // --- REQUEST 1 (Scenario A): Submitted (Desktops, Monitors & Tablets) ---
        $req1 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO01',
            'user_id' => $customer2->id,
            'pickup_address' => $customer2->address,
            'pickup_city' => $customer2->city,
            'pickup_postal_code' => $customer2->postal_code,
            'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time_slot' => '10:00 - 13:00',
            'special_instructions' => 'Please bring heavy-duty bin for PC towers and fragile screens.',
            'current_status' => 'submitted',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req1->id,
            'category_id' => $catDesktop?->id ?? $catComp->id,
            'item_name' => 'HP EliteDesk 800 G5 Tower Workstations',
            'quantity' => 2,
            'estimated_weight_kg' => 14.50,
            'condition' => 'repairable',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req1->id,
            'category_id' => $catMonitors?->id ?? $catComp->id,
            'item_name' => 'Dell UltraSharp 24-inch IPS Monitors',
            'quantity' => 2,
            'estimated_weight_kg' => 8.20,
            'condition' => 'working',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req1->id,
            'category_id' => $catTablets?->id ?? $catPhones->id,
            'item_name' => 'Apple iPad Air 3rd Gen (Cracked Screen)',
            'quantity' => 1,
            'estimated_weight_kg' => 0.46,
            'condition' => 'repairable',
        ]);

        RequestStatusHistory::create([
            'pickup_request_id' => $req1->id,
            'from_status' => null,
            'to_status' => 'submitted',
            'actor_id' => $customer2->id,
            'reason' => 'Customer submitted residential e-waste doorstep pickup request',
            'created_at' => now()->subHours(5),
        ]);

        // --- REQUEST 2 (Scenario B): Assigned (Switches, UPS Batteries & PCBs) ---
        $req2 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO02',
            'user_id' => $customer1->id,
            'pickup_address' => $customer1->address,
            'pickup_city' => $customer1->city,
            'pickup_postal_code' => $customer1->postal_code,
            'preferred_date' => now()->addDays(1)->toDateString(),
            'preferred_time_slot' => '14:00 - 17:00',
            'special_instructions' => 'Security entry pass required at BKC building reception gate.',
            'current_status' => 'assigned',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req2->id,
            'category_id' => $catComponents?->id ?? $catComp->id,
            'item_name' => 'Cisco Catalyst 2960-X 48-Port Network Switches',
            'quantity' => 3,
            'estimated_weight_kg' => 12.00,
            'condition' => 'scrap',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req2->id,
            'category_id' => $catBattery?->id ?? $catComp->id,
            'item_name' => 'APC Smart-UPS 1500VA Sealed Lead-Acid Battery Packs',
            'quantity' => 2,
            'estimated_weight_kg' => 26.40,
            'condition' => 'hazardous',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req2->id,
            'category_id' => $catComponents?->id ?? $catComp->id,
            'item_name' => 'Server Motherboards & DDR4 ECC RAM Modules',
            'quantity' => 6,
            'estimated_weight_kg' => 4.50,
            'condition' => 'scrap',
        ]);

        Assignment::create([
            'pickup_request_id' => $req2->id,
            'partner_id' => $partnerProfile1->id,
            'assigned_by' => $admin->id,
            'status' => 'offered',
            'offered_at' => now()->subHours(3),
            'notes' => 'Allocated to GreenLogix BKC Route Van #04 for enterprise pickup.',
        ]);

        RequestStatusHistory::create([
            'pickup_request_id' => $req2->id,
            'from_status' => null,
            'to_status' => 'submitted',
            'actor_id' => $customer1->id,
            'reason' => 'Corporate IT asset request created',
            'created_at' => now()->subHours(6),
        ]);
        RequestStatusHistory::create([
            'pickup_request_id' => $req2->id,
            'from_status' => 'submitted',
            'to_status' => 'assigned',
            'actor_id' => $admin->id,
            'reason' => 'Dispatched to verified partner GreenLogix',
            'created_at' => now()->subHours(3),
        ]);

        // --- REQUEST 3 (Scenario C): Collected (Smartphones & Lithium Batteries) ---
        $req3 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO03',
            'user_id' => $customer2->id,
            'pickup_address' => $customer2->address,
            'pickup_city' => $customer2->city,
            'pickup_postal_code' => $customer2->postal_code,
            'preferred_date' => now()->toDateString(),
            'preferred_time_slot' => '09:00 - 12:00',
            'special_instructions' => 'Call ahead on cell phone upon arrival at Lokhandwala.',
            'current_status' => 'collected',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req3->id,
            'category_id' => $catPhones?->id ?? $catComp->id,
            'item_name' => 'Samsung Galaxy S20 & Note 10 Smartphones',
            'quantity' => 4,
            'estimated_weight_kg' => 0.85,
            'condition' => 'scrap',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req3->id,
            'category_id' => $catBattery?->id ?? $catComp->id,
            'item_name' => 'Assorted Li-ion Rechargeable Battery Units',
            'quantity' => 5,
            'estimated_weight_kg' => 1.00,
            'condition' => 'hazardous',
        ]);

        $asg3 = Assignment::create([
            'pickup_request_id' => $req3->id,
            'partner_id' => $partnerProfile1->id,
            'assigned_by' => $admin->id,
            'status' => 'collected',
            'offered_at' => now()->subDay(),
            'responded_at' => now()->subHours(18),
            'notes' => 'Collection completed by driver Ramesh Patel (Van MH-04-AZ-2810)',
        ]);

        PickupEvent::create([
            'pickup_request_id' => $req3->id,
            'assignment_id' => $asg3->id,
            'event_type' => 'collected',
            'event_time' => now()->subHours(2),
            'actor_id' => $partnerUser1->id,
            'actual_quantity_collected' => 9,
            'actual_weight_kg' => 1.85,
            'collector_signature_token' => 'SIG-TOKEN-MUM-4829',
            'customer_acknowledgement' => true,
            'notes' => 'Safely received and packed into antistatic transit bin with fire-safe liner.',
        ]);

        RequestStatusHistory::create([
            'pickup_request_id' => $req3->id,
            'from_status' => null,
            'to_status' => 'submitted',
            'actor_id' => $customer2->id,
            'created_at' => now()->subDays(2),
        ]);
        RequestStatusHistory::create([
            'pickup_request_id' => $req3->id,
            'from_status' => 'submitted',
            'to_status' => 'assigned',
            'actor_id' => $admin->id,
            'created_at' => now()->subDay(),
        ]);
        RequestStatusHistory::create([
            'pickup_request_id' => $req3->id,
            'from_status' => 'assigned',
            'to_status' => 'collected',
            'actor_id' => $partnerUser1->id,
            'created_at' => now()->subHours(2),
        ]);

        // --- REQUEST 4 (Scenario D & E): Completed & Certified (Laptops & Printers) ---
        $req4 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO04',
            'user_id' => $customer1->id,
            'pickup_address' => $customer1->address,
            'pickup_city' => $customer1->city,
            'pickup_postal_code' => $customer1->postal_code,
            'preferred_date' => now()->subDays(6)->toDateString(),
            'preferred_time_slot' => '10:00 - 13:00',
            'current_status' => 'completed',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req4->id,
            'category_id' => $catLaptops?->id ?? $catComp->id,
            'item_name' => 'Lenovo ThinkPad T480s Commercial Laptops',
            'quantity' => 2,
            'estimated_weight_kg' => 3.20,
            'condition' => 'repairable',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req4->id,
            'category_id' => $catPrinters?->id ?? $catComp->id,
            'item_name' => 'HP LaserJet Pro MFP M428fdw Laser Printer',
            'quantity' => 1,
            'estimated_weight_kg' => 12.60,
            'condition' => 'scrap',
        ]);

        $asg4 = Assignment::create([
            'pickup_request_id' => $req4->id,
            'partner_id' => $partnerProfile1->id,
            'assigned_by' => $admin->id,
            'status' => 'collected',
            'offered_at' => now()->subDays(6),
            'responded_at' => now()->subDays(6),
            'notes' => 'Corporate IT asset decommission completed.',
        ]);

        PickupEvent::create([
            'pickup_request_id' => $req4->id,
            'assignment_id' => $asg4->id,
            'event_type' => 'collected',
            'event_time' => now()->subDays(5),
            'actor_id' => $partnerUser1->id,
            'actual_quantity_collected' => 3,
            'actual_weight_kg' => 15.80,
            'collector_signature_token' => 'SIG-TOKEN-MUM-3190',
            'customer_acknowledgement' => true,
            'notes' => 'Collected from BKC Corporate Office.',
        ]);

        ProcessingOutcome::create([
            'pickup_request_id' => $req4->id,
            'partner_id' => $partnerProfile1->id,
            'outcome_type' => 'recycled_materials',
            'quantity' => 3,
            'recovered_materials_summary' => '72% Aluminum Alloy, 18% Engineering Polycarbonate, 4.2g Pure Copper, 98% Toner Segregation',
            'details' => 'Dismantled at GreenLogix Pawane Facility. Heavy metals extracted and sent to TSDF safe disposal.',
            'certificate_reference' => 'CERT-2026-DEMO04',
            'recorded_by' => $admin->id,
        ]);

        RequestStatusHistory::create([
            'pickup_request_id' => $req4->id,
            'from_status' => null,
            'to_status' => 'submitted',
            'actor_id' => $customer1->id,
            'created_at' => now()->subDays(6),
        ]);
        RequestStatusHistory::create([
            'pickup_request_id' => $req4->id,
            'from_status' => 'submitted',
            'to_status' => 'assigned',
            'actor_id' => $admin->id,
            'created_at' => now()->subDays(6),
        ]);
        RequestStatusHistory::create([
            'pickup_request_id' => $req4->id,
            'from_status' => 'assigned',
            'to_status' => 'collected',
            'actor_id' => $partnerUser1->id,
            'created_at' => now()->subDays(5),
        ]);
        RequestStatusHistory::create([
            'pickup_request_id' => $req4->id,
            'from_status' => 'collected',
            'to_status' => 'completed',
            'actor_id' => $admin->id,
            'created_at' => now()->subDays(3),
        ]);

        // --- REQUEST 5: Completed (Campus IT Lab Equipment) ---
        $req5 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO05',
            'user_id' => $customer3->id,
            'pickup_address' => $customer3->address,
            'pickup_city' => $customer3->city,
            'pickup_postal_code' => $customer3->postal_code,
            'preferred_date' => now()->subDays(12)->toDateString(),
            'preferred_time_slot' => '11:00 - 14:00',
            'current_status' => 'completed',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req5->id,
            'category_id' => $catAppliances?->id ?? $catComp->id,
            'item_name' => 'Lab Microwave Oven & Refrigerated Sample Cooler',
            'quantity' => 2,
            'estimated_weight_kg' => 38.00,
            'condition' => 'scrap',
        ]);

        $asg5 = Assignment::create([
            'pickup_request_id' => $req5->id,
            'partner_id' => $partnerProfile1->id,
            'assigned_by' => $admin->id,
            'status' => 'collected',
            'offered_at' => now()->subDays(12),
            'responded_at' => now()->subDays(12),
            'notes' => 'Educational lab e-waste intake completed.',
        ]);

        PickupEvent::create([
            'pickup_request_id' => $req5->id,
            'assignment_id' => $asg5->id,
            'event_type' => 'collected',
            'event_time' => now()->subDays(11),
            'actor_id' => $partnerUser1->id,
            'actual_quantity_collected' => 2,
            'actual_weight_kg' => 38.00,
            'collector_signature_token' => 'SIG-TOKEN-BKC-9012',
            'customer_acknowledgement' => true,
            'notes' => 'Heavy lab appliances safely strapped and loaded.',
        ]);

        ProcessingOutcome::create([
            'pickup_request_id' => $req5->id,
            'partner_id' => $partnerProfile1->id,
            'outcome_type' => 'scrap',
            'quantity' => 2,
            'recovered_materials_summary' => '31kg Heavy Structural Steel, 4.5kg Copper Windings, High-Impact Polystyrene',
            'details' => 'Refrigerant R134a safely evacuated into recovery cylinders per SPCB guidelines.',
            'certificate_reference' => 'CERT-2026-DEMO05',
            'recorded_by' => $admin->id,
        ]);

        // --- REQUEST 6: In-Transit (MacBook Pro Fleet) ---
        $req6 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO06',
            'user_id' => $customer1->id,
            'pickup_address' => $customer1->address,
            'pickup_city' => $customer1->city,
            'pickup_postal_code' => $customer1->postal_code,
            'preferred_date' => now()->toDateString(),
            'preferred_time_slot' => '14:00 - 17:00',
            'special_instructions' => 'All drives have undergone NIST 800-88 preliminary wiping.',
            'current_status' => 'in_transit',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req6->id,
            'category_id' => $catLaptops?->id ?? $catComp->id,
            'item_name' => 'Apple MacBook Pro 14-inch (M1 Pro) Corporate Fleet',
            'quantity' => 5,
            'estimated_weight_kg' => 8.00,
            'condition' => 'repairable',
        ]);

        $asg6 = Assignment::create([
            'pickup_request_id' => $req6->id,
            'partner_id' => $partnerProfile1->id,
            'assigned_by' => $admin->id,
            'status' => 'in_transit',
            'offered_at' => now()->subDay(),
            'responded_at' => now()->subHours(20),
            'notes' => 'Van MH-04-AZ-2810 en route to BKC pickup point.',
        ]);

        // --- REQUEST 7: Approved / Pending Dispatch ---
        $req7 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO07',
            'user_id' => $customer3->id,
            'pickup_address' => $customer3->address,
            'pickup_city' => $customer3->city,
            'pickup_postal_code' => $customer3->postal_code,
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time_slot' => '10:00 - 13:00',
            'special_instructions' => 'Powai campus security gate #2 entry permit attached.',
            'current_status' => 'approved',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req7->id,
            'category_id' => $catMonitors?->id ?? $catComp->id,
            'item_name' => 'Samsung 27-inch Curved LED Computer Monitors',
            'quantity' => 8,
            'estimated_weight_kg' => 36.00,
            'condition' => 'working',
        ]);

        // --- REQUEST 8: Rejected Request (Contaminated / Hazardous Waste) ---
        $req8 = PickupRequest::create([
            'reference_no' => 'REQ-2026-DEMO08',
            'user_id' => $customer2->id,
            'pickup_address' => $customer2->address,
            'pickup_city' => $customer2->city,
            'pickup_postal_code' => $customer2->postal_code,
            'preferred_date' => now()->subDays(4)->toDateString(),
            'preferred_time_slot' => '10:00 - 13:00',
            'special_instructions' => 'Corroded industrial chemical storage drums.',
            'current_status' => 'rejected',
        ]);

        PickupRequestItem::create([
            'pickup_request_id' => $req8->id,
            'category_id' => $catAppliances?->id ?? $catComp->id,
            'item_name' => 'Leaking Chemical Acid Storage Vat with Sensor Cables',
            'quantity' => 1,
            'estimated_weight_kg' => 45.00,
            'condition' => 'hazardous',
        ]);

        RequestStatusHistory::create([
            'pickup_request_id' => $req8->id,
            'from_status' => 'submitted',
            'to_status' => 'rejected',
            'actor_id' => $admin->id,
            'reason' => 'Item contains unauthorized liquid chemical residue. Outside scope of CPCB Schedule-I E-Waste rules.',
            'created_at' => now()->subDays(4),
        ]);

        // Partner 4: EcoCycle Solutions (Pending Verification for Admin Queue Demo)
        $partnerUser4 = User::updateOrCreate(
            ['email' => 'partner4@ecotrace.test'],
            [
                'name' => 'Karan Malhotra',
                'password' => $commonPassword,
                'role' => 'seller',
                'phone' => '+91 98204 55119',
                'status' => 'active',
                'city' => 'Pune',
                'postal_code' => '411001',
            ]
        );

        $partnerProfile4 = PartnerProfile::updateOrCreate(
            ['user_id' => $partnerUser4->id],
            [
                'company_name' => 'EcoCycle Solutions Pvt Ltd',
                'registration_number' => 'MPCB/EW/PEND/2026/408',
                'partner_type' => 'collector',
                'service_areas' => ['Pune', 'Pimpri-Chinchwad'],
                'verification_status' => 'pending',
                'verified_at' => null,
                'verified_by' => null,
            ]
        );

        PartnerDocument::create([
            'partner_profile_id' => $partnerProfile4->id,
            'document_type' => 'cpcb_license',
            'document_number' => 'MPCB/EW/PEND/2026/408',
            'file_path' => 'partner_documents/cpcb_ecoshred_license.pdf',
            'original_filename' => 'MPCB_EcoCycle_Authorization.pdf',
            'file_size' => 2178,
            'mime_type' => 'application/pdf',
            'expiry_date' => now()->addYears(3)->toDateString(),
            'verification_status' => 'pending',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        // Additional requests (REQ-09 to REQ-32) spread across the last 6 months for rich dashboard charts & presentation demos:
        $cities = ['Mumbai', 'Pune', 'Bengaluru', 'Delhi', 'Hyderabad'];
        $itemNames = [
            'Corporate Laptop Lot',
            'Workstation Desktop Fleet',
            'LED Monitor & Display Batch',
            'Server Rack & UPS Units',
            'Office Printers & Scanners',
            'Lithium Battery Packs',
        ];

        for ($i = 9; $i <= 32; $i++) {
            $num = str_pad($i, 2, '0', STR_PAD_LEFT);
            $monthsAgo = ($i - 9) % 6; // Spread evenly across last 6 months (0..5)
            $createdAt = now()->subMonths($monthsAgo)->subDays(($i * 3) % 20);
            $city = $cities[$i % count($cities)];
            $itemName = $itemNames[$i % count($itemNames)];
            $qty = ($i % 5) + 2;
            $weight = $qty * 6.5;
            $partnerProfile = ($i % 3 === 0) ? $partnerProfile3 : $partnerProfile1;
            $partnerActor = ($i % 3 === 0) ? $partnerUser3 : $partnerUser1;

            // Balanced lifecycle states for presentation
            if ($i <= 12) {
                $status = 'submitted';
                $assignStatus = null;
            } elseif ($i <= 16) {
                $status = 'assigned';
                $assignStatus = 'offered'; // Pending offers for Partner dashboard
            } elseif ($i <= 20) {
                $status = 'assigned';
                $assignStatus = ($i % 2 === 0) ? 'accepted' : 'in_transit'; // Active pickups
            } elseif ($i <= 23) {
                $status = 'collected';
                $assignStatus = 'collected';
            } else {
                $status = 'completed';
                $assignStatus = 'completed';
            }

            $req = PickupRequest::create([
                'reference_no' => "REQ-2026-DEMO{$num}",
                'user_id' => ($i % 2 === 0) ? $customer1->id : $customer2->id,
                'pickup_address' => 'Plot ' . ($i * 12) . ', Industrial Park Sector ' . ($i % 7 + 1),
                'pickup_city' => $city,
                'pickup_postal_code' => '4000' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'preferred_date' => $createdAt->copy()->addDays(2)->toDateString(),
                'preferred_time_slot' => ($i % 2 === 0) ? '10:00 - 13:00' : '14:00 - 17:00',
                'current_status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            PickupRequestItem::create([
                'pickup_request_id' => $req->id,
                'category_id' => $catDesktop?->id ?? $catComp->id,
                'item_name' => "{$itemName} #{$num}",
                'quantity' => $qty,
                'estimated_weight_kg' => $weight,
                'condition' => ($i % 3 === 0) ? 'repairable' : 'scrap',
            ]);

            if ($assignStatus !== null) {
                $asg = Assignment::create([
                    'pickup_request_id' => $req->id,
                    'partner_id' => $partnerProfile->id,
                    'assigned_by' => $admin->id,
                    'status' => $assignStatus,
                    'offered_at' => $createdAt->copy()->addHours(3),
                    'responded_at' => $assignStatus === 'offered' ? null : $createdAt->copy()->addHours(6),
                    'notes' => "Assigned to regional logistics unit for {$city}.",
                    'created_at' => $createdAt->copy()->addHours(3),
                    'updated_at' => $createdAt->copy()->addHours(6),
                ]);

                if (in_array($status, ['collected', 'completed'])) {
                    PickupEvent::create([
                        'pickup_request_id' => $req->id,
                        'assignment_id' => $asg->id,
                        'event_type' => 'collected',
                        'event_time' => $createdAt->copy()->addDays(2),
                        'actor_id' => $partnerActor->id,
                        'actual_quantity_collected' => $qty,
                        'actual_weight_kg' => $weight,
                        'collector_signature_token' => "SIG-TOKEN-{$city}-{$num}",
                        'customer_acknowledgement' => true,
                        'notes' => 'Weighed, verified, and loaded into transit containers.',
                        'created_at' => $createdAt->copy()->addDays(2),
                    ]);
                }

                // Leave DEMO30, DEMO31, DEMO32 without ProcessingOutcome so Admin can demo live certificate generation!
                if ($status === 'completed' && $i < 30) {
                    ProcessingOutcome::create([
                        'pickup_request_id' => $req->id,
                        'partner_id' => $partnerProfile->id,
                        'outcome_type' => ($i % 2 === 0) ? 'recycled_materials' : 'refurbished_reused',
                        'quantity' => $qty,
                        'recovered_materials_summary' => 'Recovered Copper, Tin, Aluminum and Engineering Thermoplastics',
                        'details' => "Processed under certified SPCB e-waste teardown facility in {$city}.",
                        'certificate_reference' => "CERT-2026-DEMO{$num}",
                        'recorded_by' => $admin->id,
                        'created_at' => $createdAt->copy()->addDays(3),
                        'updated_at' => $createdAt->copy()->addDays(3),
                    ]);
                }
            }

            RequestStatusHistory::create([
                'pickup_request_id' => $req->id,
                'from_status' => null,
                'to_status' => $status,
                'actor_id' => $admin->id,
                'reason' => "Lifecycle state updated to {$status}",
                'created_at' => $createdAt,
            ]);
        }

        // Audit Logs for Admin Dashboard Activity stream
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'verified_partner_application',
            'target_type' => 'PartnerProfile',
            'target_id' => $partnerProfile1->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'AdminWeb/Chrome',
            'metadata' => ['company' => 'GreenLogix Environmental Services', 'license' => 'MPCB/EW/REG/2026/0891'],
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'verified_partner_application',
            'target_type' => 'PartnerProfile',
            'target_id' => $partnerProfile3->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'AdminWeb/Chrome',
            'metadata' => ['company' => 'Saahas Zero Waste Systems', 'license' => 'SPCB/EW-DISM/KAR/2026/102'],
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'record_recycling_outcome',
            'target_type' => 'ProcessingOutcome',
            'target_id' => 1,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'AdminWeb/Chrome',
            'metadata' => ['certificate' => 'CERT-2026-DEMO04', 'weight_kg' => 15.80],
        ]);
    }
}
