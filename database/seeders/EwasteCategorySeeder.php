<?php

namespace Database\Seeders;

use App\Models\EwasteCategory;
use Illuminate\Database\Seeder;

class EwasteCategorySeeder extends Seeder
{
    /**
     * Run the e-waste category seeds with realistic descriptions, local image paths, and icons.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Smartphones & Mobile Phones',
                'code' => 'phones',
                'description' => 'Flagship smartphones, 4G/5G mobile devices, feature phones, charging docks, and accessories.',
                'image_path' => 'images/ewaste/smartphones.jpg',
                'icon' => 'smartphone',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Laptops & Portable Computers',
                'code' => 'laptops',
                'description' => 'Ultrabooks, business laptops, mobile workstations, MacBooks, Chromebooks, and chargers.',
                'image_path' => 'images/ewaste/laptops.jpg',
                'icon' => 'laptop',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Tablets & E-Readers',
                'code' => 'tablets',
                'description' => 'iPads, Android tablets, Kindle e-readers, graphic drawing pads, and portable media slates.',
                'image_path' => 'images/ewaste/tablets.jpg',
                'icon' => 'tablet',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Desktop Computers & Workstations',
                'code' => 'desktop_computers',
                'description' => 'Full-tower PCs, corporate small-form-factor units, servers, NAS appliances, and chassis.',
                'image_path' => 'images/ewaste/desktop-computers.jpg',
                'icon' => 'monitor',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Monitors & Visual Displays',
                'code' => 'monitors',
                'description' => 'IPS/OLED monitors, legacy CRT screens, digital signage displays, and television screens.',
                'image_path' => 'images/ewaste/monitors.jpg',
                'icon' => 'tv',
                'hazardous_level' => 'high',
                'is_active' => true,
            ],
            [
                'name' => 'Printers & Office Peripherals',
                'code' => 'printers',
                'description' => 'Laser printers, inkjet all-in-ones, flatbed scanners, enterprise copiers, and toner cartridges.',
                'image_path' => 'images/ewaste/printers.jpg',
                'icon' => 'printer',
                'hazardous_level' => 'low',
                'is_active' => true,
            ],
            [
                'name' => 'Batteries & Energy Storage',
                'code' => 'batteries',
                'description' => 'Lithium-ion cells, lead-acid inverter batteries, power banks, and industrial UPS battery banks.',
                'image_path' => 'images/ewaste/batteries.jpg',
                'icon' => 'battery',
                'hazardous_level' => 'high',
                'is_active' => true,
            ],
            [
                'name' => 'Electronic Components & PCBs',
                'code' => 'components',
                'description' => 'Printed circuit boards, motherboards, CPUs, RAM modules, GPUs, power supplies, and network cards.',
                'image_path' => 'images/ewaste/components.jpg',
                'icon' => 'cpu',
                'hazardous_level' => 'high',
                'is_active' => true,
            ],
            [
                'name' => 'Large White Goods & Appliances',
                'code' => 'large_appliances',
                'description' => 'Refrigerators, washing machines, microwaves, air conditioner compressors, and heat pumps.',
                'image_path' => 'images/ewaste/refurbished-electronics.jpg',
                'icon' => 'washing-machine',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
            [
                'name' => 'Consumer Audio & Visual Tech',
                'code' => 'consumer_elec',
                'description' => 'Hi-Fi amplifiers, studio speakers, digital cameras, gaming consoles, and streaming players.',
                'image_path' => 'images/ewaste/ewaste-collection.jpg',
                'icon' => 'radio',
                'hazardous_level' => 'low',
                'is_active' => true,
            ],
            // Backward compatibility alias for comp_it
            [
                'name' => 'Computers & IT Hardware',
                'code' => 'comp_it',
                'description' => 'Integrated computer hardware, data center racks, switches, routers, and IT peripherals.',
                'image_path' => 'images/ewaste/laptops.jpg',
                'icon' => 'laptop',
                'hazardous_level' => 'medium',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            EwasteCategory::updateOrCreate(['code' => $cat['code']], $cat);
        }
    }
}
