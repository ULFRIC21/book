<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\Plan;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackendFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_store_review(): void
    {
        $book = Book::create([
            'title' => 'Test Book',
            'slug' => 'test-book',
        ]);

        $response = $this->post(route('reviews.store', $book), [
            'body' => 'Guest review',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_user_cannot_delete_foreign_review(): void
    {
        $book = Book::create([
            'title' => 'Policy Book',
            'slug' => 'policy-book',
        ]);

        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $this->assertInstanceOf(User::class, $owner);
        $this->assertInstanceOf(User::class, $intruder);

        $review = Review::create([
            'book_id' => $book->id,
            'user_id' => $owner->id,
            'body' => 'Owner review',
        ]);

        $response = $this
            ->actingAs($intruder)
            ->delete(route('reviews.destroy', [$book, $review]));

        $response->assertForbidden();
    }

    public function test_wishlist_does_not_duplicate_items(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(User::class, $user);
        $book = Book::create([
            'title' => 'Wishlist Book',
            'slug' => 'wishlist-book',
        ]);

        $this->actingAs($user)->post(route('wishlist-items.store'), [
            'book_id' => $book->id,
        ]);

        $this->actingAs($user)->post(route('wishlist-items.store'), [
            'book_id' => $book->id,
        ]);

        $wishlist = Wishlist::query()->where('user_id', $user->id)->first();
        $this->assertNotNull($wishlist);
        $this->assertDatabaseCount('wishlist_items', 1);
    }

    public function test_checkout_creates_order_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(User::class, $user);
        $plan = Plan::create([
            'name' => 'Base',
            'slug' => 'base',
            'price_cents' => 999,
            'currency' => 'USD',
            'description' => 'Base plan',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'plan_id' => $plan->id,
        ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame($plan->id, $order->plan_id);
        $response->assertRedirect(route('orders.show', $order));
    }

    public function test_user_cannot_view_foreign_order(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $this->assertInstanceOf(User::class, $owner);
        $this->assertInstanceOf(User::class, $intruder);
        $order = Order::create([
            'user_id' => $owner->id,
            'amount_cents' => 500,
            'currency' => 'USD',
            'status' => 'created',
            'provider' => 'stub',
        ]);

        $response = $this->actingAs($intruder)->get(route('orders.show', $order));
        $response->assertForbidden();
    }
}

