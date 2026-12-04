<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationAndSessionSecurityTest extends TestCase
{
    public function test_admin_login_success_and_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@ecotrace.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->assertEquals('admin', auth()->user()->role);
    }

    public function test_seller_login_success_and_redirects_to_seller_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'partner@ecotrace.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/seller/dashboard');
        $this->assertAuthenticated();
        $this->assertEquals('seller', auth()->user()->role);
    }

    public function test_customer_login_success_and_redirects_to_customer_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'customer@ecotrace.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/customer/dashboard');
        $this->assertAuthenticated();
        $this->assertEquals('customer', auth()->user()->role);
    }

    public function test_invalid_credentials_returns_generic_error_and_does_not_authenticate(): void
    {
        $response = $this->post('/login', [
            'email' => 'customer@ecotrace.test',
            'password' => 'completely_wrong_password',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('The provided credentials do not match our records.', $errors[0]);
    }

    public function test_inactive_or_suspended_account_is_blocked_from_login(): void
    {
        $suspendedUser = User::where('email', 'suspended_test@ecotrace.test')->first();
        if (! $suspendedUser) {
            $suspendedUser = new User();
            $suspendedUser->forceFill([
                'name' => 'Suspended Customer',
                'email' => 'suspended_test@ecotrace.test',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'status' => 'suspended',
            ])->save();
        }

        $response = $this->post('/login', [
            'email' => 'suspended_test@ecotrace.test',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('suspended or pending verification', $errors[0]);
    }

    public function test_login_regenerates_session_id_to_prevent_fixation(): void
    {
        $this->get('/login');
        $originalSessionId = session()->getId();

        $this->post('/login', [
            'email' => 'customer@ecotrace.test',
            'password' => 'password',
        ]);

        $newSessionId = session()->getId();
        $this->assertNotEquals($originalSessionId, $newSessionId);
    }

    public function test_logout_requires_post_and_invalidates_session(): void
    {
        $customer = User::where('email', 'customer@ecotrace.test')->first();

        // GET /logout should not be allowed
        $getLogoutResponse = $this->actingAs($customer)->get('/logout');
        $this->assertNotEquals(302, $getLogoutResponse->getStatusCode() === 302 && $getLogoutResponse->headers->get('Location') === 'http://localhost/login');

        // POST /logout invalidates session and logs out
        $response = $this->actingAs($customer)->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_logout_revokes_api_token_if_present(): void
    {
        $customer = User::where('email', 'customer@ecotrace.test')->first();
        $dummyToken = hash('sha256', 'test_plain_token_123');
        $customer->update([
            'api_token' => $dummyToken,
            'api_token_expires_at' => now()->addDays(7),
        ]);

        $this->actingAs($customer)->post('/logout');

        $customer->refresh();
        $this->assertNull($customer->api_token);
        $this->assertNull($customer->api_token_expires_at);
    }

    public function test_protected_dashboard_routes_have_no_cache_headers_and_cannot_be_accessed_after_logout(): void
    {
        $customer = User::where('email', 'customer@ecotrace.test')->first();

        // 1. Authenticated dashboard request sends anti-caching headers
        $dashResponse = $this->actingAs($customer)->get('/customer/dashboard');
        $dashResponse->assertStatus(200);
        $this->assertStringContainsString('no-cache', (string) $dashResponse->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', (string) $dashResponse->headers->get('Cache-Control'));
        $this->assertEquals('no-cache', $dashResponse->headers->get('Pragma'));

        // 2. Perform logout
        $this->post('/logout');
        $this->assertGuest();

        // 3. Attempting to revisit dashboard yields redirect to login
        $revisitResponse = $this->get('/customer/dashboard');
        $revisitResponse->assertRedirect('/login');
    }

    public function test_api_bearer_token_authentication_and_revocation(): void
    {
        // 1. Login via API to receive high-entropy token
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@ecotrace.test',
            'password' => 'password',
        ]);

        $loginResponse->assertStatus(200);
        $plainToken = $loginResponse->json('data.token');
        $this->assertNotEmpty($plainToken);
        $this->assertEquals('Bearer', $loginResponse->json('data.token_type'));

        // Verify SHA-256 hash is in DB, never plain text
        $user = User::where('email', 'customer@ecotrace.test')->first();
        $this->assertEquals(hash('sha256', $plainToken), $user->api_token);

        // 2. Access protected API endpoint using Bearer token without session cookie
        $apiResponse = $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->getJson('/api/v1/customer/requests');
        $apiResponse->assertStatus(200);
        $apiResponse->assertJson(['success' => true]);

        // 3. Logout via API to revoke token
        $logoutResponse = $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->postJson('/api/v1/auth/logout');
        $logoutResponse->assertStatus(200);

        // 4. Subsequent request with revoked token must be rejected
        $rejectedResponse = $this->withHeader('Authorization', 'Bearer ' . $plainToken)
            ->getJson('/api/v1/customer/requests');
        $rejectedResponse->assertStatus(401);
    }

    public function test_password_reset_requires_valid_cryptographic_token(): void
    {
        $customer = User::where('email', 'customer@ecotrace.test')->first();

        // Invalid reset attempt with fake token fails
        $responseBad = $this->post('/reset-password', [
            'token' => 'invalid-fake-token-999',
            'email' => $customer->email,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $responseBad->assertSessionHasErrors(['email']);
        $errors = session('errors')->get('email');
        $this->assertStringContainsString('invalid or has expired', $errors[0]);

        // Valid token generated through broker succeeds
        $validToken = PasswordBroker::broker()->createToken($customer);

        $responseGood = $this->post('/reset-password', [
            'token' => $validToken,
            'email' => $customer->email,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $responseGood->assertRedirect('/login');
        $customer->refresh();
        $this->assertTrue(Hash::check('NewSecurePassword123!', $customer->password));

        // Restore original password for other tests
        $customer->update(['password' => Hash::make('password')]);
    }

    public function test_registration_validates_phone_pincode_and_partner_fields(): void
    {
        // Rejects short/non-digit phone (<10 digits), invalid PIN (not 6 digits), and invalid partner fields
        $response = $this->post('/register', [
            'name' => 'Partner Test',
            'email' => 'partner-validation@example.com',
            'role' => 'seller',
            'phone' => '987654321',
            'address' => '123 Industrial Area',
            'city' => 'Mumbai',
            'postal_code' => '040001',
            'company_name' => 'A',
            'registration_number' => '1',
            'terms' => '1',
            'password' => 'StrongPass1!',
            'password_confirmation' => 'StrongPass1!',
        ]);

        $response->assertSessionHasErrors([
            'phone',
            'postal_code',
            'company_name',
            'registration_number',
        ]);

        // Rejects honeypot bot submission
        $botResponse = $this->post('/register', [
            'website' => 'https://spam.example.com',
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'role' => 'customer',
            'phone' => '+91 98765 43210',
            'address' => '123 Main Street',
            'city' => 'Mumbai',
            'postal_code' => '400001',
            'terms' => '1',
            'password' => 'StrongPass1!',
            'password_confirmation' => 'StrongPass1!',
        ]);

        $botResponse->assertSessionHasErrors(['email']);

        // Accepts valid customer registration
        $customerOk = $this->post('/register', [
            'name' => 'Valid Customer',
            'email' => 'valid-customer@example.com',
            'role' => 'customer',
            'phone' => '+91 98765 43210',
            'address' => '42 MG Road, Camp',
            'city' => 'Pune',
            'postal_code' => '411001',
            'terms' => '1',
            'password' => 'StrongPass1!',
            'password_confirmation' => 'StrongPass1!',
        ]);

        $customerOk->assertRedirect('/customer/dashboard');
        $this->assertAuthenticated();
        $this->post('/logout');

        // Accepts valid partner registration and creates pending PartnerProfile
        $partnerOk = $this->post('/register', [
            'name' => 'Valid Partner',
            'email' => 'valid-partner@example.com',
            'role' => 'seller',
            'phone' => '9876543210',
            'address' => 'Plot 14, MIDC Bhosari',
            'city' => 'Pune',
            'postal_code' => '411026',
            'company_name' => 'GreenLogix Recyclers',
            'registration_number' => 'MPCB/EW/2026/089',
            'terms' => '1',
            'password' => 'StrongPass1!',
            'password_confirmation' => 'StrongPass1!',
        ]);

        $partnerOk->assertRedirect('/seller/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('partner_profiles', [
            'company_name' => 'GreenLogix Recyclers',
            'registration_number' => 'MPCB/EW/2026/089',
            'verification_status' => 'pending',
        ]);
    }
}
