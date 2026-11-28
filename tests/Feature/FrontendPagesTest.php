<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('EcoTrace');
        $this->get('/about')->assertStatus(200)->assertSee('About Us');
        $this->get('/services')->assertStatus(200)->assertSee('Services');
        $this->get('/how-it-works')->assertStatus(200)->assertSee('How the EcoTrace System Operates');
        $this->get('/blog')->assertStatus(200)->assertSee('E-Waste Knowledge');
        $this->get('/contact')->assertStatus(200)->assertSee('Get in Touch');
        $this->get('/faq')->assertStatus(200)->assertSee('Frequently Asked Questions');
        $this->get('/privacy')->assertStatus(200)->assertSee('Privacy Policy');
        $this->get('/terms')->assertStatus(200)->assertSee('Terms of Service');
    }

    public function test_auth_pages_render_successfully(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('Sign In');
        $this->get('/register')->assertStatus(200)->assertSee('Join the EcoTrace Network');
        $this->get('/forgot-password')->assertStatus(200)->assertSee('Reset Your Password');
    }

    public function test_customer_pages_render_for_customer(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer);

        $this->get('/customer/dashboard')->assertStatus(200)->assertSee('Welcome back');
        $this->get('/customer/requests')->assertStatus(200)->assertSee('My Collection Requests');
        $this->get('/customer/requests/create')->assertStatus(200)->assertSee('New E-Waste Collection Request');
        $this->get('/customer/history')->assertStatus(200)->assertSee('Collection History');
        $this->get('/customer/notifications')->assertStatus(200)->assertSee('Notifications Center');
        $this->get('/customer/profile')->assertStatus(200)->assertSee('Account Profile');
    }

    public function test_partner_pages_render_for_seller(): void
    {
        $seller = User::where('role', 'seller')->first();
        $this->actingAs($seller);

        $this->get('/seller/dashboard')->assertStatus(200)->assertSee('Partner');
        $this->get('/seller/requests')->assertStatus(200)->assertSee('Assigned collection orders');
        $this->get('/seller/schedule')->assertStatus(200)->assertSee('Field pickup schedule');
        $this->get('/seller/history')->assertStatus(200)->assertSee('Collection history');
        $this->get('/seller/documents')->assertStatus(200)->assertSee('Statutory permits required');
        $this->get('/seller/notifications')->assertStatus(200)->assertSee('Partner notifications');
        $this->get('/seller/profile')->assertStatus(200)->assertSee('Partner profile');
    }

    public function test_admin_pages_render_for_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('Administrative Overview');
        $this->get('/admin/customers')->assertStatus(200)->assertSee('Registered E-Waste Customers');
        $this->get('/admin/partners')->assertStatus(200)->assertSee('Collection Partner');
        $this->get('/admin/verifications')->assertStatus(200)->assertSee('Partner Accreditation Queue');
        $this->get('/admin/requests')->assertStatus(200)->assertSee('All E-Waste Collection Requests');
        $this->get('/admin/assignments')->assertStatus(200)->assertSee('Field Partner Assignments');
        $this->get('/admin/tracking')->assertStatus(200)->assertSee('Collection Tracking & Custody Handover');
        $this->get('/admin/outcomes')->assertStatus(200)->assertSee('Recycling Outcomes');
        $this->get('/admin/reports')->assertStatus(200)->assertSee('Regulatory Reports');
        $this->get('/admin/notifications')->assertStatus(200)->assertSee('Platform Activity Notifications');
        $this->get('/admin/settings')->assertStatus(200)->assertSee('System Settings');
        $this->get('/admin/profile')->assertStatus(200)->assertSee('System Administrator Profile');
    }
}
