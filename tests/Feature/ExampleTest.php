<?php

namespace Tests\Feature;

use App\Models\DeliveryRequest;
use App\Models\NewsletterSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Home Delivery Made Simple')
            ->assertSee('N2,500')
            ->assertSee('Excel Logisttics');
    }

    public function test_customer_can_submit_a_delivery_request_with_flat_rate(): void
    {
        $response = $this->post('/delivery-requests', [
            'customer_name' => 'Ada Obi',
            'customer_phone' => '08012345678',
            'package_description' => 'One medium-sized box of electronics accessories.',
            'pickup_location' => '12 Allen Avenue, Ikeja, Lagos',
            'delivery_location' => '8 Ahmadu Bello Way, Victoria Island, Lagos',
        ]);

        $response->assertRedirect('/request-rider');

        $this->assertDatabaseHas('delivery_requests', [
            'customer_name' => 'Ada Obi',
            'customer_phone' => '08012345678',
            'flat_rate_amount' => DeliveryRequest::FLAT_RATE_NAIRA,
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_assign_rider_to_pending_request(): void
    {
        $deliveryRequest = DeliveryRequest::create([
            'customer_name' => 'Tobi Adebayo',
            'customer_phone' => '08011223344',
            'package_description' => 'Food package',
            'pickup_location' => 'Yaba, Lagos',
            'delivery_location' => 'Lekki, Lagos',
            'flat_rate_amount' => DeliveryRequest::FLAT_RATE_NAIRA,
            'status' => 'pending',
        ]);

        $response = $this->patch(route('admin.requests.assign', $deliveryRequest), [
            'rider_name' => 'Emeka Rider',
            'rider_phone' => '08099887766',
        ]);

        $response->assertRedirect(route('admin.requests.index'));

        $this->assertDatabaseHas('delivery_requests', [
            'id' => $deliveryRequest->id,
            'status' => 'assigned',
            'rider_name' => 'Emeka Rider',
            'rider_phone' => '08099887766',
        ]);
    }

    public function test_delivery_request_requires_all_fields(): void
    {
        $response = $this->from('/request-rider')->post('/delivery-requests', []);

        $response->assertRedirect('/request-rider');
        $response->assertSessionHasErrors([
            'customer_name',
            'customer_phone',
            'package_description',
            'pickup_location',
            'delivery_location',
        ]);
    }

    public function test_visitor_can_subscribe_to_newsletter(): void
    {
        $response = $this->from('/about')->post(route('newsletter-subscriptions.store'), [
            'email' => 'subscriber@example.com',
            'source_page' => 'http://127.0.0.1:8000/about',
        ]);

        $response->assertRedirect('/about');
        $response->assertSessionHas('newsletter_success');

        $this->assertDatabaseHas('newsletter_subscriptions', [
            'email' => 'subscriber@example.com',
            'source_page' => 'http://127.0.0.1:8000/about',
        ]);
    }

    public function test_admin_can_view_newsletter_subscribers_page(): void
    {
        NewsletterSubscription::create([
            'email' => 'subscriber@example.com',
            'source_page' => 'http://127.0.0.1:8000/contact',
        ]);

        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.newsletter-subscriptions.index'));

        $response->assertOk()
            ->assertSee('Newsletter Subscribers')
            ->assertSee('subscriber@example.com');
    }
}
