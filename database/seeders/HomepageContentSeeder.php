<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\HowItWorksStep;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class HomepageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. SERVICES
        $services = [
            [
                'title' => 'E-Waste Collection',
                'slug' => 'ewaste-collection',
                'icon' => 'truck',
                'short_description' => 'Scheduled doorstep pickup for residential, institutional, and commercial electronic surplus.',
                'full_description' => 'Fast and reliable logistics with digital custody handover, on-site weighing, and verified transport to authorized regional centers.',
                'image_path' => 'images/ewaste/ewaste-collection.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Electronics Recycling',
                'slug' => 'electronics-recycling',
                'icon' => 'recycle',
                'short_description' => 'Certified mechanical shredding, hydrometallurgical separation, and circular material recovery.',
                'full_description' => '98%+ resource recovery rates for copper, gold, aluminum, and engineering polymers under state pollution board supervision.',
                'image_path' => 'images/ewaste/ewaste-recycling.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Refurbishment and Reuse',
                'slug' => 'refurbishment-and-reuse',
                'icon' => 'sparkles',
                'short_description' => 'Diagnostic testing, parts upgrading, and second-life distribution for functional devices.',
                'full_description' => 'Extending IT asset longevity, reducing lifecycle carbon emissions, and provisioning affordable hardware for schools and NGOs.',
                'image_path' => 'images/ewaste/refurbished-electronics.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Corporate E-Waste Management',
                'slug' => 'corporate-ewaste-management',
                'icon' => 'office-building',
                'short_description' => 'Comprehensive enterprise asset decommissioning, compliance logging, and EPR quota fulfillment.',
                'full_description' => 'Tailored enterprise SLAs for bulk data center decommissioning, IT refreshes, audit-ready compliance manifests, and Green Certificates.',
                'image_path' => 'images/ewaste/desktop-computers.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Secure Electronic Waste Disposal',
                'slug' => 'secure-disposal',
                'icon' => 'shield-check',
                'short_description' => 'NIST SP 800-88 compliant cryptographic wiping and physical degaussing for sensitive data drives.',
                'full_description' => 'Guaranteed protection against data breach liabilities with serialized destruction certificates and video verification for corporate drives.',
                'image_path' => 'images/ewaste/sustainable-tech.jpg',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }

        // 2. HOW IT WORKS STEPS (Matching exact application lifecycle)
        $steps = [
            [
                'step_number' => 1,
                'title' => 'Customer Submits Request',
                'description' => 'Select electronic items, specify quantities and hardware conditions, and choose your preferred doorstep collection window.',
                'icon' => 'clipboard-document-list',
                'badge' => 'Step 1: Request',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'step_number' => 2,
                'title' => 'Admin Reviews & Assigns Partner',
                'description' => 'System administrators review item categories and dispatch the nearest verified, SPCB/CPCB accredited collection partner.',
                'icon' => 'user-check',
                'badge' => 'Step 2: Assignment',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'step_number' => 3,
                'title' => 'Partner Collects E-Waste',
                'description' => 'Authorized partner arrives in specialized transit vehicles, verifies device serials, weighs bulk hardware, and issues digital receipts.',
                'icon' => 'truck',
                'badge' => 'Step 3: Handover',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'step_number' => 4,
                'title' => 'Status Updated in Real Time',
                'description' => 'Every custody transfer and transport milestone updates automatically in the customer portal with GPS-stamped event history.',
                'icon' => 'refresh',
                'badge' => 'Step 4: Tracking',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'step_number' => 5,
                'title' => 'Processing & Outcome Recorded',
                'description' => 'Items are graded at authorized facilities for refurbishment, parts harvesting, or hydrometallurgical zero-landfill mineral recovery.',
                'icon' => 'cpu-chip',
                'badge' => 'Step 5: Processing',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'step_number' => 6,
                'title' => 'Customer Tracks Final Outcome',
                'description' => 'Customer reviews detailed recycling metrics, environmental CO2 offset data, and downloads an authenticated Green Certificate.',
                'icon' => 'document-check',
                'badge' => 'Step 6: Certificate',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($steps as $step) {
            HowItWorksStep::updateOrCreate(
                ['step_number' => $step['step_number']],
                $step
            );
        }

        // 3. FAQS
        $faqs = [
            [
                'category' => 'general',
                'question' => 'What kinds of electronic waste can I schedule for pickup?',
                'answer' => 'We accept all household and enterprise electronics including smartphones, laptops, desktop PCs, tablets, CRT and LCD monitors, printers, UPS batteries, cables, motherboards, servers, and household white goods.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'pickup',
                'question' => 'Is residential e-waste collection free of cost?',
                'answer' => 'Yes, standard residential pickup for registered households is 100% free. Operating costs are subsidized through circular resource recovery and our accredited recycling consortium.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'category' => 'security',
                'question' => 'How do you guarantee the destruction of personal or confidential data?',
                'answer' => 'All storage devices (HDDs, SSDs, flash memory) undergo NIST 800-88 multi-pass cryptographic erasure or physical mechanical shredding. Each device receives a serialized Green Disposal Certificate upon completion.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'category' => 'compliance',
                'question' => 'Are your collection partners and recycling facilities government certified?',
                'answer' => 'Every collection partner and downstream facility in the EcoTrace network is authorized by the Central and State Pollution Control Boards (CPCB/SPCB) and adheres strictly to ISO 14001 environmental standards.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'category' => 'tracking',
                'question' => 'Can I track the real-time status of my submitted collection request?',
                'answer' => 'Yes. Your customer dashboard provides real-time milestone updates from request submission and driver allocation to arrival, receipt generation, and final recycling processing outcomes.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'category' => 'business',
                'question' => 'How can commercial organizations book bulk IT asset decommissioning?',
                'answer' => 'Corporate clients can register as enterprise generators, submit batch item spreadsheets or inventory manifests, and receive customized pickup logistics along with full EPR credit documentation.',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }

        // 4. TESTIMONIALS (Transparently labeled as demonstration data)
        $testimonials = [
            [
                'author_name' => 'Rajesh K. Mehta',
                'author_role' => 'Head of Corporate Sustainability',
                'author_organization' => 'Apex Cloud Solutions',
                'quote' => 'EcoTrace transformed our office IT retirement process. They collected over 120 legacy desktop towers and monitors in a single morning and provided serialized certificates within 48 hours.',
                'rating' => 5,
                'avatar_image' => null,
                'is_demo' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'author_name' => 'Dr. Ananya Sen',
                'author_role' => 'Environmental Scientist & Resident',
                'author_organization' => 'Greenfield Tech Enclave',
                'quote' => 'Finding a legitimate e-waste recycler for obsolete lithium batteries and old laptops used to be frustrating. The doorstep collection service is punctual, professional, and transparent.',
                'rating' => 5,
                'avatar_image' => null,
                'is_demo' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'author_name' => 'Vikram Singhania',
                'author_role' => 'Operations Director',
                'author_organization' => 'Nexus Hardware Logistics',
                'quote' => 'As an authorized collection partner on the platform, EcoTrace streamlined route assignments and verified chain-of-custody handovers. The platform architecture is rock solid.',
                'rating' => 5,
                'avatar_image' => null,
                'is_demo' => true,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['author_name' => $testimonial['author_name']],
                $testimonial
            );
        }
    }
}
