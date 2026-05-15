<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\Reservation;
use App\Models\User;

class ReservationTest extends TestCase
{
    public function test_can_list_reservations()
    {
        $token = $this->createAuthToken();
        Reservation::factory()->count(3)->create();

        $response = $this->getJson('/api/reservations', $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'client_name', 'reservation_date', 'people_count', 'status'],
                ],
                'meta' => ['current_page', 'last_page', 'total'],
            ]);
    }

    public function test_can_show_reservation()
    {
        $token = $this->createAuthToken();
        $reservation = Reservation::factory()->create();

        $response = $this->getJson("/api/reservations/{$reservation->id}", $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id'          => $reservation->id,
                    'client_name' => $reservation->client_name,
                ],
            ]);
    }

    public function test_can_create_reservation()
    {
        $user = $this->createUser();
        $token = $this->createAuthToken($user);

        $response = $this->postJson('/api/reservations', [
            'client_name'      => 'Juan Pérez',
            'client_phone'     => '3001234567',
            'client_email'     => 'juan@example.com',
            'reservation_date' => now()->addDay()->format('Y-m-d\TH:i'),
            'people_count'     => 4,
            'table_number'     => '5',
            'status'           => 'pending',
            'notes'            => 'Mesa cerca de la ventana',
        ], $this->authHeaders($token));

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'client_name'  => 'Juan Pérez',
                    'people_count' => 4,
                    'status'       => 'pending',
                ],
            ]);
    }

    public function test_can_update_reservation_status()
    {
        $token = $this->createAuthToken();
        $reservation = Reservation::factory()->create(['status' => 'pending']);

        $response = $this->patchJson(
            "/api/reservations/{$reservation->id}/status",
            ['status' => 'confirmed'],
            $this->authHeaders($token)
        );

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id'     => $reservation->id,
                    'status' => 'confirmed',
                ],
            ]);
    }

    public function test_can_delete_reservation()
    {
        $token = $this->createAuthToken();
        $reservation = Reservation::factory()->create();

        $response = $this->deleteJson(
            "/api/reservations/{$reservation->id}",
            [],
            $this->authHeaders($token)
        );

        $response->assertStatus(200)
            ->assertJson(['message' => 'Reserva eliminada.']);
        $this->assertSoftDeleted($reservation);
    }

    public function test_can_list_statuses()
    {
        $token = $this->createAuthToken();

        $response = $this->getJson('/api/reservations/statuses', $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'statuses',
            ]);
    }

    public function test_cannot_create_reservation_with_invalid_data()
    {
        $token = $this->createAuthToken();

        $response = $this->postJson('/api/reservations', [
            'client_name'      => '',
            'reservation_date' => 'not-a-date',
            'people_count'     => -1,
        ], $this->authHeaders($token));

        $response->assertStatus(422);
    }
}
