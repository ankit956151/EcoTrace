<?php

namespace Database\Seeders;

use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GalleryImageSeeder extends Seeder
{
    /**
     * Seed realistic gallery imagery representing active Indian e-waste operations.
     */
    public function run(): void
    {
        $images = [
            [
                'title' => 'GPS-Tracked Reverse Logistics Doorstep Fleet',
                'alt_text' => 'EcoTrace verified partner collection logistics van deployed for corporate e-waste doorstep pickup',
                'description' => 'Dedicated EV logistics vehicles equipped with calibrated digital scales and tamper-evident custody security seals operating across Mumbai and Pune.',
                'category' => 'Collection Routes',
                'image_path' => 'images/ewaste/ewaste-collection.jpg',
                'sort_order' => 1
            ],
            [
                'title' => 'Modern E-Waste Intake & Primary Sorting Facility',
                'alt_text' => 'Intake bay of certified e-waste dismantling facility with weighbridge',
                'description' => 'Automated weighbridge and barcoded QR intake bay where commercial e-waste consignments undergo initial triage and material classification.',
                'category' => 'Processing Facility',
                'image_path' => 'images/ewaste/recycling-center.jpg',
                'sort_order' => 2
            ],
            [
                'title' => 'PCB & Component Segregation Line',
                'alt_text' => 'Skilled technicians segregating recovered motherboards and electronic components',
                'description' => 'Precision demanufacturing of circuit boards, RAM modules, and heat sinks into isolated non-ferrous and precious metal streams.',
                'category' => 'Processing Facility',
                'image_path' => 'images/ewaste/components.jpg',
                'sort_order' => 3
            ],
            [
                'title' => 'Enterprise Laptop Fleet ITAD Disposition',
                'alt_text' => 'Palletized enterprise laptop consignment undergoing NIST 800-88 cryptographic sanitization',
                'description' => 'Bulk corporate laptop retirement for financial and IT enterprises with certified on-site disk shredding and chain-of-custody tracking.',
                'category' => 'Commercial ITAD',
                'image_path' => 'images/ewaste/laptops.jpg',
                'sort_order' => 4
            ],
            [
                'title' => 'Lithium-Ion & Industrial Battery Quarantine Bay',
                'alt_text' => 'Lithium battery energy storage modules isolated in temperature-controlled fire-safe enclosure',
                'description' => 'Hazardous handling zone where EV battery packs and UPS cells are discharged, cataloged, and dispatched to certified black-mass hydrometallurgy facilities.',
                'category' => 'Hazardous Handling',
                'image_path' => 'images/ewaste/batteries.jpg',
                'sort_order' => 5
            ],
            [
                'title' => 'Hardware Diagnostic & Refurbishment Bench',
                'alt_text' => 'Hardware engineering station repairing second-life laptops and testing displays',
                'description' => 'Circular economy lab where functional hardware is repaired, sanitized, upgraded with SSDs, and certified for digital learning initiatives.',
                'category' => 'Refurbishment',
                'image_path' => 'images/ewaste/refurbished-electronics.jpg',
                'sort_order' => 6
            ],
            [
                'title' => 'Visual Display & Monitor Landfill Diversion',
                'alt_text' => 'Recovered LCD and OLED monitors staged for phosphor and leaded glass extraction',
                'description' => 'Hazard-free breakdown of commercial monitors, ensuring mercury CCFL tubes and indium tin oxide layers are captured safely without environmental leakage.',
                'category' => 'Material Streams',
                'image_path' => 'images/ewaste/monitors.jpg',
                'sort_order' => 7
            ],
            [
                'title' => 'High-Throughput Enterprise Server ITAD Fleet',
                'alt_text' => 'Enterprise blade servers and rackmount infrastructure de-commissioned from corporate data center',
                'description' => 'High-value enterprise infrastructure de-commissioning featuring full serial-number audit reports and certificate of recycling issuance.',
                'category' => 'Commercial ITAD',
                'image_path' => 'images/ewaste/servers.jpg',
                'sort_order' => 8
            ],
            [
                'title' => 'Office Peripheral & Laser Printer Dismantling',
                'alt_text' => 'Enterprise multi-function printers and laser copiers segregated into toner, drum, and polymer fractions',
                'description' => 'Zero-waste mechanical shredding separating ABS polymer housings from copper induction coils and hazardous toner cartridges.',
                'category' => 'Processing Facility',
                'image_path' => 'images/ewaste/printers.jpg',
                'sort_order' => 9
            ],
            [
                'title' => 'Hydrometallurgical Precious Metal Recovery Chamber',
                'alt_text' => 'Closed-loop precious metal refining extracting gold and copper from pulverized circuit boards',
                'description' => 'Final circular stage: chemical leaching recovering 99.8% pure gold, silver, copper, and palladium for return to electronics manufacturing supply chains.',
                'category' => 'Processing Facility',
                'image_path' => 'images/ewaste/ewaste-recycling.jpg',
                'sort_order' => 10
            ],
            [
                'title' => 'Community Smartphone Collection Drive',
                'alt_text' => 'Smartphones and consumer gadgets gathered during municipal residential e-waste awareness drop-off',
                'description' => 'Neighborhood drop-off drive organized in housing societies, collecting over 1,200 obsolete smartphones for safe recycling.',
                'category' => 'Community',
                'image_path' => 'images/ewaste/smartphones.jpg',
                'sort_order' => 11
            ],
            [
                'title' => 'Zero Landfill Sustainable Tech Certification',
                'alt_text' => 'Green circular economy certification and sustainable technology ecosystem',
                'description' => 'EcoTrace circular framework verifying 100% diversion of hazardous electronic residues away from municipal landfills into compliant green supply chains.',
                'category' => 'Sustainability',
                'image_path' => 'images/ewaste/sustainable-tech.jpg',
                'sort_order' => 12
            ],
        ];

        // Clean out existing and re-seed
        GalleryImage::truncate();

        foreach ($images as $image) {
            GalleryImage::create($image + ['is_active' => true, 'is_sample' => false]);
        }
    }
}
