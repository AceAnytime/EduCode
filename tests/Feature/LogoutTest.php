<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_logout_successfully()
    {
        // Create a test user
        $user = User::factory()->create([
            'role' => 'siswa',
            'gaya_belajar' => 'visual',
        ]);

        // Login the user
        $this->actingAs($user);

        // Verify user is authenticated
        $this->assertAuthenticatedAs($user);

        // Make logout request
        $response = $this->post('/logout');

        // Assert redirect to login page
        $response->assertRedirect('/login');

        // Assert user is no longer authenticated
        $this->assertGuest();
    }

    /** @test */
    public function teacher_can_logout_successfully()
    {
        // Create a test teacher
        $teacher = User::factory()->create([
            'role' => 'guru',
        ]);

        // Login the teacher
        $this->actingAs($teacher);

        // Verify teacher is authenticated
        $this->assertAuthenticatedAs($teacher);

        // Make logout request
        $response = $this->post('/logout');

        // Assert redirect to login page
        $response->assertRedirect('/login');

        // Assert teacher is no longer authenticated
        $this->assertGuest();
    }

    /** @test */
    public function logout_requires_authentication()
    {
        // Try to logout without being authenticated
        $response = $this->post('/logout');

        // Should redirect to login (middleware protection)
        $response->assertRedirect('/login');
    }

    /** @test */
    public function logout_invalidates_session()
    {
        // Create a test user
        $user = User::factory()->create([
            'role' => 'siswa',
        ]);

        // Login the user
        $this->actingAs($user);

        // Store session data before logout
        $sessionId = session()->getId();

        // Make logout request
        $this->post('/logout');

        // Verify session is invalidated (new session ID)
        $this->assertNotEquals($sessionId, session()->getId());
    }

    /** @test */
    public function logout_regenerates_csrf_token()
    {
        // Create a test user
        $user = User::factory()->create([
            'role' => 'siswa',
        ]);

        // Login the user
        $this->actingAs($user);

        // Get CSRF token before logout
        $csrfTokenBefore = csrf_token();

        // Make logout request
        $this->post('/logout');

        // Get CSRF token after logout
        $csrfTokenAfter = csrf_token();

        // CSRF token should be regenerated
        $this->assertNotEquals($csrfTokenBefore, $csrfTokenAfter);
    }

    /** @test */
    public function logout_route_exists_and_is_protected()
    {
        // Check that logout route exists
        $this->assertTrue(collect(app('router')->getRoutes())->contains(function ($route) {
            return $route->uri() === 'logout' && in_array('POST', $route->methods());
        }));

        // Check that route has auth middleware
        $logoutRoute = collect(app('router')->getRoutes())->first(function ($route) {
            return $route->uri() === 'logout' && in_array('POST', $route->methods());
        });

        $this->assertContains('auth', $logoutRoute->middleware());
    }
}
