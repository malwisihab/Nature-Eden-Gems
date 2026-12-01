<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Gem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuctionAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Batu Safir', string $slug = 'safir'): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
            'origin' => 'Sri Lanka',
        ]);
    }

    private function createGem(Category $category, array $overrides = []): Gem
    {
        return Gem::create(array_merge([
            'category_id' => $category->id,
            'store_name' => 'Nature Eden Studio',
            'title' => 'Natural Royal Blue Sapphire 3.25 Ct',
            'slug' => 'sapphire-' . uniqid(),
            'description' => 'Natural gemstone with memo.',
            'carat' => 3.25,
            'dimensions' => '9.0 x 7.0 x 5.0 mm',
            'origin' => 'Ceylon',
            'item_type' => 'loose',
            'is_free_resize' => false,
            'treatment' => 'no_treatment',
            'certificate' => 'GRI Memo',
            'start_price' => 1000000,
            'open_bid' => 1000000,
            'current_bid' => 1000000,
            'bid_increment' => 50000,
            'bid_increments' => [50000, 100000, 300000],
            'buy_now_price' => 3000000,
            'image_url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80',
            'end_time' => now()->addDays(2),
        ], $overrides));
    }

    public function test_guest_is_redirected_from_protected_routes(): void
    {
        $category = $this->createCategory();
        $gem = $this->createGem($category);

        $this->get('/akun')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));
        $this->post(route('gems.bid', $gem->id), ['bid_amount' => 1000000])->assertRedirect(route('login'));
        $this->post(route('gems.buynow', $gem->id))->assertRedirect(route('login'));
    }

    public function test_non_admin_even_with_admin_in_email_cannot_access_admin_panel(): void
    {
        $user = User::create([
            'name' => 'Sneaky User',
            'email' => 'fakeadmin@gmail.com',
            'password' => Hash::make('Password123'),
        ]);

        $this->actingAs($user)->get('/admin')->assertStatus(403);
        $this->actingAs($user)->post('/admin/tambah-batu', ['title' => 'Hack'])->assertStatus(403);
    }

    public function test_register_ignores_is_admin_mass_assignment_and_honeypot_blocks_bots(): void
    {
        // Honeypot filled -> blocked
        $this->post('/register', [
            '_hp_website' => 'http://spam.example.com',
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('users', ['email' => 'bot@example.com']);

        // Mass-assignment attempt for is_admin=1 -> ignored
        $this->post('/register', [
            'name' => 'Normal Bidder',
            'email' => 'bidder@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'is_admin' => 1,
        ])->assertRedirect(route('gems.index'));

        $user = User::where('email', 'bidder@example.com')->firstOrFail();
        $this->assertFalse($user->isAdmin());
    }

    public function test_admin_can_view_create_edit_close_extend_and_delete_gem(): void
    {
        $category = $this->createCategory();
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'owner@gems.id',
            'password' => Hash::make('Password123'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin)->get(route('admin.index'))->assertStatus(200);

        // Reject javascript: XSS image_url
        $this->actingAs($admin)->post(route('admin.store'), [
            'title' => 'XSS Gem',
            'category_id' => $category->id,
            'item_type' => 'loose',
            'treatment' => 'no_treatment',
            'carat' => '2.5 Cts',
            'open_bid' => 1000000,
            'end_time' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'image_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('image_url');

        // Valid ring store with Sapphire heat_a treatment
        $this->actingAs($admin)->post(route('admin.store'), [
            'title' => 'Sapphire Heat A Ring Silver 925',
            'category_id' => $category->id,
            'item_type' => 'ring',
            'silver_purity' => '925',
            'side_stone' => 'diamond',
            'treatment' => 'heat_a',
            'carat' => '3.45 Cts',
            'dimensions' => '10 x 8 x 5 mm',
            'origin' => 'Sri Lanka',
            'open_bid' => 1500000,
            'buy_now_price' => 4500000,
            'bid_increments' => '50, 100, 300',
            'end_time' => now()->addDays(3)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.index'));

        $gem = Gem::where('title', 'Sapphire Heat A Ring Silver 925')->firstOrFail();
        $this->assertSame('heat_a', $gem->treatment);
        $this->assertEquals([50000, 100000, 300000], $gem->bid_increments);

        $this->actingAs($admin)->get(route('admin.gem.edit', $gem->id))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.gem.close', $gem->id))->assertSessionHas('success');
        $this->assertTrue($gem->fresh()->isEnded());

        $this->actingAs($admin)->post(route('admin.gem.extend', $gem->id))->assertSessionHas('success');
        $this->assertFalse($gem->fresh()->isEnded());

        $this->actingAs($admin)->delete(route('admin.destroy', $gem->id))->assertRedirect(route('admin.index'));
        $this->assertDatabaseMissing('gems', ['id' => $gem->id]);
    }

    public function test_bidding_and_buy_now_flow_enforces_increments_and_locks_ended_auctions(): void
    {
        $category = $this->createCategory();
        $gem = $this->createGem($category);

        $bidder1 = User::create([
            'name' => 'Bidder One',
            'email' => 'b1@example.com',
            'password' => Hash::make('Password123'),
        ]);
        $bidder2 = User::create([
            'name' => 'Bidder Two',
            'email' => 'b2@example.com',
            'password' => Hash::make('Password123'),
        ]);

        // Below open bid rejected
        $this->actingAs($bidder1)
            ->post(route('gems.bid', $gem->id), ['bid_amount' => 900000])
            ->assertSessionHas('error');

        // First bid at open bid succeeds
        $this->actingAs($bidder1)
            ->post(route('gems.bid', $gem->id), ['bid_amount' => 1000000])
            ->assertSessionHas('success');

        // Second bid below current + increment (1.050.000) rejected
        $this->actingAs($bidder2)
            ->post(route('gems.bid', $gem->id), ['bid_amount' => 1020000])
            ->assertSessionHas('error');

        // Valid outbid succeeds
        $this->actingAs($bidder2)
            ->post(route('gems.bid', $gem->id), ['bid_amount' => 1100000])
            ->assertSessionHas('success');

        $this->assertEquals(1100000, (int) $gem->fresh()->current_bid);

        // Buy Now closes auction and sets winner
        $this->actingAs($bidder1)
            ->post(route('gems.buynow', $gem->id))
            ->assertSessionHas('success');

        $gem->refresh();
        $this->assertTrue($gem->isEnded());
        $this->assertSame($bidder1->id, (int) $gem->winner_id);
        $this->assertEquals(3000000, (int) $gem->current_bid);

        // Further bids rejected
        $this->actingAs($bidder2)
            ->post(route('gems.bid', $gem->id), ['bid_amount' => 3500000])
            ->assertSessionHas('error');

        // Catalog & Detail render cleanly
        $this->get(route('gems.index'))->assertStatus(200);
        $this->get(route('gems.show', $gem->slug))->assertStatus(200);
        $this->actingAs($bidder1)->get(route('account.index'))->assertStatus(200);
    }
}
