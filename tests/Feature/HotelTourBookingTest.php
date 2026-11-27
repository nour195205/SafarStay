<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HotelTourBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_and_locale_switching_work(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('سفر ستاي');
        $this->get(route('hotels.index'))->assertOk();
        $this->get(route('tours.index'))->assertOk();

        $this->get(route('locale.switch', 'en'))->assertRedirect();
        $this->get(route('home'))->assertOk()->assertSee('SafarStay');
    }

    public function test_customer_can_register_book_hotel_and_pay_by_card(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test Traveler',
            'email' => 'traveler@example.com',
            'phone' => '+201001112233',
            'country' => 'Egypt',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $response->assertRedirect(route('home'));

        $user = User::where('email', 'traveler@example.com')->firstOrFail();
        $hotel = Hotel::firstOrFail();
        $room = $hotel->rooms()->firstOrFail();

        $bookResponse = $this->actingAs($user)->post(route('hotels.rooms.book', [$hotel, $room]), [
            'check_in_date' => now()->addDays(20)->toDateString(),
            'check_out_date' => now()->addDays(23)->toDateString(),
            'rooms_count' => 1,
            'guests_count' => 2,
            'special_requests' => 'High floor',
        ]);

        $booking = Booking::where('user_id', $user->id)->latest('id')->firstOrFail();
        $bookResponse->assertRedirect(route('payments.checkout', $booking));

        $payResponse = $this->actingAs($user)->post(route('payments.process', $booking), [
            'payment_method' => 'card',
            'card_holder' => 'Test Traveler',
            'card_number' => '4532110022004242',
            'card_expiry' => '12/28',
            'card_cvv' => '424',
        ]);

        $payResponse->assertRedirect(route('bookings.show', $booking));
        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);
        $this->assertEquals('paid', $booking->latestPayment->status);
        $this->assertEquals('4242', $booking->latestPayment->card_last4);
    }

    public function test_hotel_booking_prevents_overbooking_room_inventory(): void
    {
        $user = User::where('role', 'customer')->firstOrFail();
        $hotel = Hotel::firstOrFail();
        $room = Room::where('hotel_id', $hotel->id)->firstOrFail();
        $room->update(['total_units' => 1]);

        $checkIn = now()->addDays(30)->toDateString();
        $checkOut = now()->addDays(32)->toDateString();

        $this->actingAs($user)->post(route('hotels.rooms.book', [$hotel, $room]), [
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'rooms_count' => 1,
            'guests_count' => 1,
        ])->assertRedirect();

        $this->actingAs($user)->post(route('hotels.rooms.book', [$hotel, $room]), [
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'rooms_count' => 1,
            'guests_count' => 1,
        ])->assertSessionHasErrors('rooms_count');
    }

    public function test_customer_can_book_tour_and_cancel_within_policy_with_refund(): void
    {
        $user = User::where('role', 'customer')->firstOrFail();
        $tour = Tour::firstOrFail();
        $schedule = $tour->upcomingSchedules()->firstOrFail();

        $this->actingAs($user)->post(route('tours.book', $tour), [
            'tour_schedule_id' => $schedule->id,
            'guests_count' => 2,
        ])->assertRedirect();

        $booking = Booking::where('user_id', $user->id)->where('booking_type', 'tour')->latest('id')->firstOrFail();

        $this->actingAs($user)->post(route('payments.process', $booking), [
            'payment_method' => 'wallet',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('bookings.cancel', $booking), [
            'cancellation_reason' => 'Change of plans',
        ])->assertRedirect(route('bookings.index'));

        $booking->refresh();
        $this->assertEquals('cancelled', $booking->status);
        $this->assertEquals('refunded', $booking->latestPayment->status);
    }

    public function test_customer_cannot_access_admin_or_other_users_bookings(): void
    {
        $sara = User::where('email', 'sara@example.com')->firstOrFail();
        $omar = User::where('email', 'omar@example.com')->firstOrFail();
        $omarBooking = Booking::where('user_id', $omar->id)->firstOrFail();

        $this->actingAs($sara)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($sara)->get(route('bookings.show', $omarBooking))->assertForbidden();
    }

    public function test_admin_can_manage_dashboard_pricing_and_payments(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $room = Room::firstOrFail();
        $pendingPayment = Payment::where('status', 'pending')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $this->actingAs($admin)->patch(route('admin.pricing.rooms.update', $room), [
            'price_per_night' => 250,
            'discount_percent' => 20,
        ])->assertRedirect();

        $room->refresh();
        $this->assertEquals(200.0, $room->effective_price);

        $this->actingAs($admin)->patch(route('admin.payments.status', $pendingPayment), [
            'status' => 'paid',
        ])->assertRedirect();

        $pendingPayment->refresh();
        $this->assertEquals('paid', $pendingPayment->status);
        $this->assertEquals('confirmed', $pendingPayment->booking->status);
    }
}
