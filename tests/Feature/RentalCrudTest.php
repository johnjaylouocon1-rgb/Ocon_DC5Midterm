<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalCrudTest extends TestCase
{
    use RefreshDatabase;
 
    public function test_authenticated_user_can_create_rental()
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/rentals', [
            'title' => 'Test Room',
            'description' => 'Nice place',
            'price' => 5000,
            'location' => 'Test City',
        ])->assertRedirect('/rentals');

        $this->assertDatabaseHas('rentals', ['title' => 'Test Room', 'user_id' => $user->id]);
    }

    public function test_user_cannot_update_others_rental()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $rental = Rental::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)->put("/rentals/{$rental->id}", [
            'title' => 'Updated'
        ])->assertStatus(403);
    }

    public function test_owner_can_delete_rental()
    {
        $owner = User::factory()->create();
        $rental = Rental::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)->delete("/rentals/{$rental->id}")->assertRedirect('/rentals');
        $this->assertDatabaseMissing('rentals', ['id' => $rental->id]);
    }
}
