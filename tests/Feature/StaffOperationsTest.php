<?php

declare(strict_types=1);

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

/**
 * Membuat booking untuk pengujian operasional Staff.
 */
function staffOperationsCreateBooking(
    string $code,
    string $status,
    string $checkIn,
    string $checkOut
): Booking {
    $user = User::factory()->create([
        'role' => 'user',
    ]);

    $roomId = DB::table('rooms')->insertGetId([
        'name' => 'Kamar Test Staff',
        'category' => 'Dome',
        'description' => 'Kamar untuk pengujian Staff.',
        'price_per_night' => 160000,
        'total_stock' => 2,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $bookingId = DB::table('bookings')->insertGetId([
        'booking_code' => $code,
        'user_id' => $user->id,
        'room_id' => $roomId,
        'guest_name' => 'Tamu Pengujian',
        'guest_email' => $user->email,
        'guest_phone' => '08123456789',
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'duration_nights' => 1,
        'room_price' => 160000,
        'has_insurance' => false,
        'insurance_fee' => 0,
        'total_amount' => 160000,
        'status' => $status,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return Booking::findOrFail($bookingId);
}

afterEach(function () {
    Carbon::setTestNow();
});

test('staff can check in a confirmed booking from 14 WIB', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-STAFF-CHECKIN',
        'confirmed',
        '2026-12-02',
        '2026-12-03'
    );

    Carbon::setTestNow(
        Carbon::parse('2026-12-02 14:00:00', 'Asia/Jakarta')
    );

    $this->actingAs($staff)
        ->post(route('staff.checkin.process', $booking))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($booking->fresh()->status)->toBe('checked_in')
        ->and($booking->fresh()->check_in_at)->not->toBeNull();
});

test('staff cannot check in before 14 WIB', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-STAFF-EARLY',
        'confirmed',
        '2026-12-02',
        '2026-12-03'
    );

    Carbon::setTestNow(
        Carbon::parse('2026-12-02 13:59:00', 'Asia/Jakarta')
    );

    $this->actingAs($staff)
        ->post(route('staff.checkin.process', $booking))
        ->assertSessionHasErrors('booking');

    expect($booking->fresh()->status)->toBe('confirmed');
});

test('staff can check out a booking with all three checklist items', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-STAFF-CHECKOUT',
        'checked_in',
        '2026-12-02',
        '2026-12-03'
    );

    Carbon::setTestNow(
        Carbon::parse('2026-12-03 12:00:00', 'Asia/Jakarta')
    );

    $this->actingAs($staff)
        ->post(route('staff.checkout.process', $booking), [
            'handover_checklist' => [
                'room_clean' => '1',
                'facilities_complete' => '1',
                'key_received' => '1',
            ],
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $booking->refresh();

    expect($booking->status)->toBe('completed')
        ->and($booking->check_out_at)->not->toBeNull()
        ->and($booking->handover_checklist)->toBe([
            'room_clean' => true,
            'facilities_complete' => true,
            'key_received' => true,
        ]);
});

test('staff cannot check out without completing all checklist items', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-STAFF-NOCHECK',
        'checked_in',
        '2026-12-02',
        '2026-12-03'
    );

    Carbon::setTestNow(
        Carbon::parse('2026-12-03 11:00:00', 'Asia/Jakarta')
    );

    $this->actingAs($staff)
        ->post(route('staff.checkout.process', $booking), [
            'handover_checklist' => [
                'room_clean' => '1',
                'facilities_complete' => '1',
            ],
        ])
        ->assertSessionHasErrors([
            'handover_checklist.key_received',
        ]);

    expect($booking->fresh()->status)->toBe('checked_in');
});

test('staff can approve cancellation and booking becomes cancelled', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-STAFF-APPROVE',
        'cancellation_requested',
        '2026-12-10',
        '2026-12-11'
    );

    $cancellationId = DB::table('cancellation_requests')->insertGetId([
        'booking_id' => $booking->id,
        'user_id' => $booking->user_id,
        'reason' => 'Jadwal perjalanan berubah.',
        'refund_percentage' => 100,
        'refund_amount' => 160000,
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($staff)
        ->post(route('staff.cancellations.approve', $cancellationId))
        ->assertRedirect(route('staff.cancellations.index'))
        ->assertSessionHas('success');

    expect(DB::table('cancellation_requests')
        ->where('id', $cancellationId)
        ->value('status'))->toBe('approved');

    expect($booking->fresh()->status)->toBe('cancelled');

    expect((float) DB::table('cancellation_requests')
        ->where('id', $cancellationId)
        ->value('refund_amount'))->toBe(160000.0);
});

test('staff can reject cancellation and booking returns to confirmed', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-STAFF-REJECT',
        'cancellation_requested',
        '2026-12-10',
        '2026-12-11'
    );

    $cancellationId = DB::table('cancellation_requests')->insertGetId([
        'booking_id' => $booking->id,
        'user_id' => $booking->user_id,
        'reason' => 'Jadwal perjalanan berubah.',
        'refund_percentage' => 100,
        'refund_amount' => 160000,
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($staff)
        ->post(route('staff.cancellations.reject', $cancellationId))
        ->assertRedirect(route('staff.cancellations.index'))
        ->assertSessionHas('success');

    expect(DB::table('cancellation_requests')
        ->where('id', $cancellationId)
        ->value('status'))->toBe('rejected');

    expect($booking->fresh()->status)->toBe('confirmed');
});
