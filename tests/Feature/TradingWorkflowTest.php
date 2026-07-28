<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Skin;
use App\Models\User;
use App\Models\UserSkin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TradingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_list_an_item_and_purchase_it(): void
    {
        $seller = User::factory()->create(['balance' => 1000.00]);
        $buyer = User::factory()->create(['balance' => 1000.00]);
        $skin = Skin::create([
            'name' => 'AWP | Asiimov',
            'weapon_type' => 'Rifle',
            'rarity' => 'Covert',
            'image' => 'awp.png',
        ]);

        $userSkin = UserSkin::create([
            'user_id' => $seller->id,
            'skin_id' => $skin->id,
            'wear' => 0.15,
            'is_stat_trak' => false,
            'status' => 'in_inventory',
        ]);

        $this->actingAs($seller);

        $response = $this->post(route('listings.store'), [
            'user_skin_id' => $userSkin->id,
            'price' => 250.00,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('listings', [
            'user_skin_id' => $userSkin->id,
            'seller_id' => $seller->id,
            'price' => '250.00',
            'status' => 'active',
        ]);

        $userSkin->refresh();
        $this->assertSame('for_sale', $userSkin->status);

        $this->actingAs($buyer);
        $purchaseResponse = $this->post(route('listings.purchase', ['listing' => $listing = Listing::first()]), []);

        $purchaseResponse->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $seller->id, 'balance' => '1250.00']);
        $this->assertDatabaseHas('users', ['id' => $buyer->id, 'balance' => '750.00']);
        $this->assertDatabaseHas('user_skins', ['id' => $userSkin->id, 'user_id' => $buyer->id, 'status' => 'in_inventory']);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'status' => 'sold']);
    }
}
