<?php

namespace Database\Seeders;

use App\Models\BlogArticle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BlogArticleSeeder extends Seeder
{
    /**
     * Seed production-ready, authentic articles on E-Waste regulations and operations.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Understanding India E-Waste Management Rules: Mandatory EPR Targets & Producer Responsibilities',
                'slug' => 'understanding-india-e-waste-management-rules',
                'category' => 'Policy & Compliance',
                'excerpt' => 'A comprehensive breakdown of statutory mandates requiring electronics manufacturers, brand owners, and bulk consumers to ensure verified end-of-life recycling channels.',
                'content' => <<<EOT
<p class="lead">With technological innovation accelerating replacement cycles for laptops, smartphones, and servers, discarded electronic hardware has become the fastest-growing municipal waste stream globally.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">The Extended Producer Responsibility (EPR) Mandate</h3>
<p>Extended Producer Responsibility (EPR) places the financial and operational burden of post-consumer product management on manufacturers, importers, and brand owners. Under updated environmental protection guidelines, companies must systematically collect and channel a designated percentage of equipment sold back into authorized recycling streams.</p>

<p class="my-4">Failure to comply with annual EPR quotas carries severe financial penalties and potential operational license suspensions from state pollution control boards.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">Key Stakeholder Responsibilities</h3>
<ul class="list-disc pl-5 space-y-2 my-4 text-slate-700">
    <li><strong>Bulk Consumers:</strong> Enterprises, IT parks, and educational institutions are legally barred from auctioning electronic scrap to uncertified scrap dealers.</li>
    <li><strong>Collection Partners:</strong> Must operate GPS-tracked logistics, tamper-evident transport containers, and maintain digital item inventories.</li>
    <li><strong>Accredited Dismantlers:</strong> Must maintain hydrometallurgical separation equipment with zero effluent runoff into local water bodies.</li>
</ul>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">How EcoTrace Enables Audit-Proof Compliance</h3>
<p>EcoTrace resolves the compliance gap by generating tamper-evident digital manifests, barcoded collection certificates, and real-time chain-of-custody tracking verifying that equipment was transferred only to government-authorized dismantling plants.</p>
EOT,
                'author_name' => 'Dr. Ananya Sen',
                'author_role' => 'Senior Environmental Policy Fellow',
                'image_path' => 'images/ewaste/ewaste-recycling.jpg',
                'reading_time_minutes' => 6,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'Why Formatting a Hard Drive Is Not Enough: NIST 800-88 Data Sanitization Standards',
                'slug' => 'why-formatting-hard-drive-is-not-enough',
                'category' => 'Data Security',
                'excerpt' => 'Standard operating system format commands leave magnetic fragments readable by recovery tools. Discover why NIST SP 800-88 cryptographic wiping is essential before asset retirement.',
                'content' => <<<EOT
<p class="lead">Every organization retiring corporate computing hardware faces a critical security exposure: discarded storage media retaining trade secrets, customer records, and cryptographic credentials.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">The Illusion of the Quick Format</h3>
<p>When an operating system executes a "quick format" or deletes a partition, it merely deletes the Master File Table (MFT) or partition index pointers. The raw magnetic flux patterns on platter sectors or NAND flash blocks remain entirely intact and readily extractable with inexpensive forensic utilities.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">NIST SP 800-88 Revision 1 Guidelines</h3>
<p>The National Institute of Standards and Technology (NIST) defines three rigorous levels of storage sanitization:</p>
<ul class="list-disc pl-5 space-y-2 my-4 text-slate-700">
    <li><strong>Clear:</strong> Logical sanitization using standard read/write commands on user-accessible storage areas.</li>
    <li><strong>Purge:</strong> Physical or logical techniques that render target data recovery infeasible using state-of-the-art laboratory tools.</li>
    <li><strong>Destroy:</strong> Ultimate physical destruction via degaussing, disintegration, incineration, or mechanical shredding into sub-2mm particles.</li>
</ul>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">The EcoTrace Chain-of-Custody Assurance</h3>
<p>Through our verified ITAD partners, every disk processed through EcoTrace receives a serialized Certificate of Data Destruction linked directly to the hardware asset tag and serial number.</p>
EOT,
                'author_name' => 'Vikramaditya Roy',
                'author_role' => 'Chief Information Security Officer',
                'image_path' => 'images/ewaste/components.jpg',
                'reading_time_minutes' => 8,
                'is_featured' => true,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(5),
            ],
            [
                'title' => 'From Motherboards to Pure Gold: The Science of Circular Hydrometallurgical Extraction',
                'slug' => 'motherboards-to-gold-hydrometallurgical-extraction',
                'category' => 'Recycling Technology',
                'excerpt' => 'High-grade circuit boards contain up to 40 times more gold per ton than natural ores. Explore modern clean-room hydrometallurgy replacing toxic artisanal acid-leaching.',
                'content' => <<<EOT
<p class="lead">A single metric ton of printed circuit boards can yield over 200 grams of gold, alongside copper, silver, palladium, and rare earth elements like neodymium and tantalum.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">The Ecological Catastrophe of Backyard Smelting</h3>
<p>In unorganized informal sectors, toxic open-air cyanide and aqua-regia baths leach metals while releasing carcinogenic fumes into urban air and waterways. Workers lack basic protective equipment, resulting in irreversible heavy metal poisoning.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">The Modern Closed-Loop Hydrometallurgical Approach</h3>
<p>Accredited EcoTrace recyclers deploy closed-loop, low-temperature hydrometallurgical reactors:</p>
<ol class="list-decimal pl-5 space-y-2 my-4 text-slate-700">
    <li><strong>Mechanical Pre-treatment:</strong> Two-stage shredding and air-classifier density separation isolating metals from thermoset plastics.</li>
    <li><strong>Selective Leaching:</strong> Reagent baths selectively dissolving copper and gold at near-ambient temperatures.</li>
    <li><strong>Electrowinning:</strong> Passing electric current through purified solutions to deposit 99.9% pure cathode gold sheets.</li>
</ol>
EOT,
                'author_name' => 'Meera Krishnan',
                'author_role' => 'Principal Materials Scientist',
                'image_path' => 'images/ewaste/recycling-center.jpg',
                'reading_time_minutes' => 7,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(8),
            ],
            [
                'title' => 'Lithium-Ion Battery Recycling: Preventing Fires & Recovering Strategic Critical Minerals',
                'slug' => 'lithium-ion-battery-recycling-safety',
                'category' => 'Battery Tech',
                'excerpt' => 'With smartphones and EV fleets proliferating, spent lithium batteries represent both a thermal runaway hazard and a vital source of cobalt, nickel, and lithium salts.',
                'content' => <<<EOT
<p class="lead">Discarding lithium-ion batteries into municipal trash compactors causes hundreds of catastrophic waste facility fires annually due to thermal runaway initiated by mechanical puncture.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">Safe Handling & Storage Protocols</h3>
<p>EcoTrace collection logistics mandate specialized fire-suppressant containers lined with vermiculite and insulated terminal taping for all lithium battery intakes.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">The Black Mass Recovery Revolution</h3>
<p>Once safely discharged, battery modules are shredded under inert gas blankets to produce 'black mass'—a concentrated powder of lithium, nickel, cobalt, and graphite that is hydrometallurgically refined back into battery-grade precursor chemicals.</p>
EOT,
                'author_name' => 'Prof. S. R. Nambiar',
                'author_role' => 'Chair of Renewable Energy Systems',
                'image_path' => 'images/ewaste/batteries.jpg',
                'reading_time_minutes' => 5,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(12),
            ],
            [
                'title' => 'Corporate ESG Reporting & Circular Supply Chains: Transforming E-Waste Liabilities into Green Assets',
                'slug' => 'corporate-esg-reporting-circular-supply-chains',
                'category' => 'Corporate Sustainability',
                'excerpt' => 'How Fortune 500 enterprises leverage verified e-waste diversion certificates to boost BRSR sustainability scores and substantiate Net Zero climate claims.',
                'content' => <<<EOT
<p class="lead">Under Securities and Exchange Board of India (SEBI) guidelines, Business Responsibility and Sustainability Reporting (BRSR) now requires quantifiable waste diversion metrics for top listed entities.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">Moving Past Token Corporate CSR</h3>
<p>Leading enterprises are retiring equipment not as disposable scrap, but as circular feedstock. By tracking recycling outcomes through EcoTrace, corporate sustainability officers obtain tamper-proof data on Scope 3 emissions avoided through secondary material usage.</p>
EOT,
                'author_name' => 'Ritika Deshmukh',
                'author_role' => 'ESG Advisory Lead',
                'image_path' => 'images/ewaste/sustainable-tech.jpg',
                'reading_time_minutes' => 6,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(15),
            ],
            [
                'title' => 'Data Center Decommissioning: Securing Multi-Tenant Cloud Hardware at End-of-Life',
                'slug' => 'data-center-decommissioning-cloud-hardware',
                'category' => 'Enterprise ITAD',
                'excerpt' => 'Step-by-step operational handbook for decommissioning high-density enterprise servers, SAN arrays, and networking fabric without downtime or audit vulnerabilities.',
                'content' => <<<EOT
<p class="lead">De-commissioning hyperscale data centers requires orchestrating cryptographic asset erasure, physical rack removal, logistics security, and certified recycling under strict compliance deadlines.</p>

<h3 class="text-xl font-bold text-slate-900 mt-6 mb-3">Key De-commissioning Milestones</h3>
<ul class="list-disc pl-5 space-y-2 my-4 text-slate-700">
    <li><strong>Asset Reconciliation:</strong> 100% barcode scanning and serial validation against CMDB inventory.</li>
    <li><strong>On-Premises Destruction:</strong> Magnetic media degaussing or mechanical hole-punching before perimeter departure.</li>
    <li><strong>Secure Transport:</strong> Dual-driver GPS monitored trucks with electronic tamper-evident seal locks.</li>
</ul>
EOT,
                'author_name' => 'Vikramaditya Roy',
                'author_role' => 'Chief Information Security Officer',
                'image_path' => 'images/ewaste/servers.jpg',
                'reading_time_minutes' => 9,
                'is_featured' => false,
                'is_published' => true,
                'published_at' => Carbon::now()->subDays(18),
            ],
        ];

        // Clean out and reseed
        BlogArticle::truncate();

        foreach ($articles as $art) {
            BlogArticle::create($art);
        }
    }
}
