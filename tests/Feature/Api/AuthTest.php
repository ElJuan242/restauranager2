<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    public function test_user_can_login_with_valid_credentials()
    {
        $user = $this->createUser([
            'email'    => 'test@restauranager.com',
            'password' => bcrypt('testpassword'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'test@restauranager.com',
            'password' => 'testpassword',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'user'  => ['id', 'name', 'email', 'role'],
                'token',
            ]);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'email'    => 'wrong@email.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_user_can_logout()
    {
        $token = $this->createAuthToken();

        $response = $this->postJson('/api/logout', [], $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJson(['message' => 'Sesión cerrada correctamente.']);
    }

    public function test_user_can_get_profile()
    {
        $user = $this->createUser();
        $token = $this->createAuthToken($user);

        $response = $this->getJson('/api/profile', $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJson([
                'id'    => $user->id,
                'email' => $user->email,
            ]);
    }

    public function test_unauthenticated_user_cannot_access_protected_routes()
    {
        $response = $this->getJson('/api/profile');

        $response->assertStatus(401);
    }
}
