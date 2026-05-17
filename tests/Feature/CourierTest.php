<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_paginated_couriers(): void
    {
        Courier::factory()->count(15)->create();

        $response = $this->getJson('/api/couriers');

        $response->assertOk()
            ->assertJsonStructure([
                'data',

                'per_page',
                'current_page',
                'last_page',

                'first_page_url',
                'last_page_url',
                'next_page_url',
                'prev_page_url',
            ]);
    }

    public function test_can_show_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $courier->id,
                'name' => $courier->name,
            ]);
    }

    public function test_can_create_courier(): void
    {
        $payload = [
            'name' => 'Budiono Hadi Agung',
            'phone' => '081234567890',
            'email' => 'budiono@mail.com',
            'address' => 'Jakarta',
            'level' => 2,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonFragment([
                'name' => 'Budiono Hadi Agung',
                'level' => 2,
            ]);

        $this->assertDatabaseHas('couriers', [
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono@mail.com',
            'level' => 2,
        ]);
    }

    public function test_create_courier_validation_error(): void
    {
        $response = $this->postJson('/api/couriers', [
            'name' => '',
            'level' => 6,
            'email' => 'invalid-email',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'level',
            ]);
    }

    public function test_can_update_courier(): void
    {
        $courier = Courier::factory()->create();

        $payload = [
            'name' => 'Updated Courier',
            'phone' => '081111111111',
            'email' => 'updated@mail.com',
            'address' => 'Bandung',
            'level' => 4,
            'is_active' => true,
        ];

        $response = $this->putJson("/api/couriers/{$courier->id}", $payload);

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Updated Courier',
                'level' => 4,
            ]);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Updated Courier',
            'email' => 'updated@mail.com',
            'level' => 4,
        ]);
    }

    public function test_update_courier_validation_error(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'name' => '',
            'email' => 'wrong-email',
            'level' => 10,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'level',
            ]);
    }

    public function test_can_delete_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }

    public function test_can_search_courier_by_name(): void
    {
        Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
        ]);

        Courier::factory()->create([
            'name' => 'Andi Saputra',
        ]);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Budiono Hadi Agung',
            ])
            ->assertJsonMissing([
                'name' => 'Andi Saputra',
            ]);
    }

    public function test_can_filter_couriers_by_level(): void
    {
        Courier::factory()->create(['name' => 'Courier Level 2', 'level' => 2]);
        Courier::factory()->create(['name' => 'Courier Level 3', 'level' => 3]);
        Courier::factory()->create(['name' => 'Courier Level 5', 'level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk()
            ->assertJsonFragment(['name' => 'Courier Level 2'])
            ->assertJsonFragment(['name' => 'Courier Level 3'])
            ->assertJsonMissing(['name' => 'Courier Level 5']);
    }

    public function test_default_sort_by_name(): void
    {
        Courier::factory()->create(['name' => 'Z Courier']);
        Courier::factory()->create(['name' => 'A Courier']);

        $response = $this->getJson('/api/couriers');

        $response->assertOk();

        $this->assertEquals('A Courier', $response->json('data.0.name'));
    }

    public function test_can_sort_by_registered_date(): void
    {
        Courier::factory()->create([
            'name' => 'Old Courier',
            'created_at' => now()->subDay(),
        ]);

        Courier::factory()->create([
            'name' => 'New Courier',
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/couriers?sort=registered_at');

        $response->assertOk();

        $this->assertEquals('New Courier', $response->json('data.0.name'));
    }
}
