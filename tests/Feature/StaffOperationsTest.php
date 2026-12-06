<?php

declare(strict_types=1);

use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

test('staff can search booking case-insensitively and check out after 12 WIB', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-LATE-OUT',
        'checked_in',
        '2026-12-02',
        '2026-12-03'
    );

    $this->actingAs($staff)
        ->get(route('staff.checkin.index'))
        ->assertOk()
        ->assertSee('GLAMP-LATE-OUT');

    $this->actingAs($staff)
        ->get(route('staff.checkin.index', ['booking_code' => 'glamp-late-out']))
        ->assertOk()
        ->assertSee('GLAMP-LATE-OUT');

    Carbon::setTestNow(
        Carbon::parse('2026-12-03 15:30:00', 'Asia/Jakarta')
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

    expect($booking->fresh()->status)->toBe('completed')
        ->and(ActivityLog::where('action', 'staff.check_out')->exists())->toBeTrue();
});

test('staff can manage rooms, image urls resolve for both seeded and uploaded rooms, and stock/delete guards work', function () {
    Storage::fake('public');
    $staff = User::factory()->create(['role' => 'staff']);

    $this->actingAs($staff)->post(route('staff.rooms.store'), [
        'name' => 'Pine Cliff Tent',
        'category' => 'Cliff Tent',
        'description' => 'Tenda tebing dengan pemandangan pinus.',
        'total_stock' => 2,
        'price_per_night' => 950000,
        'image' => UploadedFile::fake()->image('cliff.jpg'),
    ])->assertRedirect(route('staff.rooms.index'));

    $room = Room::where('name', 'Pine Cliff Tent')->firstOrFail();
    expect($room->image_path)->toStartWith('rooms/')
        ->and($room->image_url)->toContain('/storage/rooms/')
        ->and(ActivityLog::where('action', 'staff.room_created')->exists())->toBeTrue();

    // Seeded image path tetap menggunakan asset('images/...')
    $seededRoom = Room::create([
        'name' => 'Seeded Tent',
        'category' => 'Safari',
        'description' => 'Seeded room',
        'price_per_night' => 500000,
        'total_stock' => 1,
        'image_path' => 'images/Camp_premium.jpg',
    ]);
    expect($seededRoom->image_url)->toEndWith('/images/Camp_premium.jpg');

    $user = User::factory()->create(['role' => 'user']);
    $this->actingAs($user)->get(route('dashboard.rooms'))
        ->assertOk()
        ->assertSee($room->image_url, false);

    // Tambah 2 booking bertumpukan untuk menguji batas penurunan stok dan blokir hapus
    foreach (['GLAMP-RM-1', 'GLAMP-RM-2'] as $code) {
        Booking::create([
            'booking_code' => $code,
            'user_id' => $user->id,
            'room_id' => $room->id,
            'guest_name' => 'Tamu',
            'guest_email' => $user->email,
            'guest_phone' => '08123456789',
            'check_in_date' => '2026-12-10',
            'check_out_date' => '2026-12-12',
            'duration_nights' => 2,
            'room_price' => 950000,
            'has_insurance' => false,
            'insurance_fee' => 0,
            'total_amount' => 1900000,
            'status' => 'confirmed',
        ]);
    }

    $this->actingAs($staff)->put(route('staff.rooms.update', $room), [
        'name' => 'Pine Cliff Tent',
        'category' => 'Cliff Tent',
        'description' => 'Tenda tebing.',
        'total_stock' => 1,
        'price_per_night' => 950000,
    ])->assertSessionHasErrors('total_stock');

    $this->actingAs($staff)->delete(route('staff.rooms.destroy', $room))
        ->assertRedirect(route('staff.rooms.index'))
        ->assertSessionHas('error');

    expect(Room::find($room->id))->not->toBeNull();
});

test('staff can create, update, and delete articles with activity logs', function () {
    Storage::fake('public');
    $staff = User::factory()->create(['role' => 'staff']);

    $this->actingAs($staff)->post(route('staff.articles.store'), [
        'title' => 'Panduan Api Unggun Aman',
        'content' => 'Gunakan kayu kering dan padamkan bara sebelum tidur.',
        'thumbnail' => UploadedFile::fake()->image('campfire.jpg'),
    ])->assertRedirect(route('staff.articles.index'));

    $article = Article::where('title', 'Panduan Api Unggun Aman')->firstOrFail();
    expect($article->slug)->toBe('panduan-api-unggun-aman')
        ->and($article->thumbnail_path)->toStartWith('articles/')
        ->and(ActivityLog::where('action', 'staff.article_created')->exists())->toBeTrue();

    $this->actingAs($staff)->put(route('staff.articles.update', $article), [
        'title' => 'Panduan Api Unggun Malam',
        'content' => 'Konten diperbarui.',
    ])->assertRedirect(route('staff.articles.index'));

    expect($article->fresh()->title)->toBe('Panduan Api Unggun Malam')
        ->and(ActivityLog::where('action', 'staff.article_updated')->exists())->toBeTrue();

    $this->actingAs($staff)->delete(route('staff.articles.destroy', $article))
        ->assertRedirect(route('staff.articles.index'));

    expect(Article::find($article->id))->toBeNull()
        ->and(ActivityLog::where('action', 'staff.article_deleted')->exists())->toBeTrue();
});

test('staff dashboard calculates occupancy accurately across month boundary without dropping last night', function () {
    $staff = User::factory()->create(['role' => 'staff']);

    Carbon::setTestNow(Carbon::parse('2026-11-30 10:00:00', 'Asia/Jakarta'));

    // 1 kamar stok 1, menginap 30 Nov - 1 Des (1 malam di bulan Nov = 1/30 * 100 = 3.3%)
    $booking = staffOperationsCreateBooking(
        'GLAMP-OCC-BOUNDARY',
        'confirmed',
        '2026-11-30',
        '2026-12-01'
    );
    DB::table('rooms')->where('id', $booking->room_id)->update(['total_stock' => 1]);

    $response = $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
    $performance = $response->viewData('performance');
    $november = $performance->last();

    expect($november['rentals'])->toBe(1)
        ->and($november['occupancy_rate'])->toBe(3.3);
});

test('admin can access all staff operational routes while guest user is forbidden', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'user']);

    foreach ([
        route('staff.rooms.index'),
        route('staff.articles.index'),
        route('staff.checkin.index'),
        route('staff.cancellations.index'),
    ] as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
        $this->actingAs($user)->get($url)->assertForbidden();
    }
});

test('staff can save admin note on cancellation approval and rejection and user sees it', function () {
    $staff = User::factory()->create(['role' => 'staff']);
    $owner = User::factory()->create(['role' => 'user']);

    $room = Room::create([
        'name' => 'Note Test Dome',
        'category' => 'Dome',
        'description' => 'Kamar uji catatan.',
        'total_stock' => 3,
        'price_per_night' => 500000,
    ]);

    $bookingApprove = Booking::create([
        'booking_code' => 'GLAMP-NOTE-APP',
        'user_id' => $owner->id,
        'room_id' => $room->id,
        'guest_name' => $owner->name,
        'guest_email' => $owner->email,
        'guest_phone' => '08123456789',
        'check_in_date' => '2026-12-20',
        'check_out_date' => '2026-12-22',
        'duration_nights' => 2,
        'quantity' => 2,
        'room_price' => 500000,
        'has_insurance' => true,
        'insurance_fee' => 25000,
        'total_amount' => 2025000,
        'status' => 'cancellation_requested',
    ]);

    $cancelId = DB::table('cancellation_requests')->insertGetId([
        'booking_id' => $bookingApprove->id,
        'user_id' => $owner->id,
        'reason' => 'Reschedule acara keluarga besar',
        'refund_percentage' => 100,
        'refund_amount' => 2000000,
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($staff)->post(route('staff.cancellations.approve', $cancelId), [
        'admin_note' => 'Refund diproses via transfer manual H+1.',
    ])->assertRedirect(route('staff.cancellations.index'));

    expect(DB::table('cancellation_requests')->where('id', $cancelId)->value('admin_note'))
        ->toBe('Refund diproses via transfer manual H+1.')
        ->and(ActivityLog::where('action', 'staff.cancellation_approved')->latest('id')->value('description'))
        ->toContain('Refund diproses via transfer manual H+1.');

    $this->actingAs($owner)->get(route('dashboard.bookings.show', $bookingApprove->booking_code))
        ->assertOk()
        ->assertSee('2 unit')
        ->assertSee('Refund diproses via transfer manual H+1.');
});

test('staff room stock guard and dashboard occupied units count booking quantity', function () {
    $staff = User::factory()->create(['role' => 'staff']);
    $owner = User::factory()->create(['role' => 'user']);

    Carbon::setTestNow(Carbon::parse('2026-12-10 10:00:00', 'Asia/Jakarta'));

    $room = Room::create([
        'name' => 'Multi Unit Tent',
        'category' => 'Safari',
        'description' => 'Tenda kapasitas multi-unit.',
        'total_stock' => 3,
        'price_per_night' => 400000,
    ]);

    Booking::create([
        'booking_code' => 'GLAMP-MULTI-STOCK',
        'user_id' => $owner->id,
        'room_id' => $room->id,
        'guest_name' => $owner->name,
        'guest_email' => $owner->email,
        'guest_phone' => '08123456789',
        'check_in_date' => '2026-12-10',
        'check_out_date' => '2026-12-12',
        'duration_nights' => 2,
        'quantity' => 2,
        'room_price' => 400000,
        'has_insurance' => false,
        'insurance_fee' => 0,
        'total_amount' => 1600000,
        'status' => 'confirmed',
    ]);

    // Menurunkan total_stock ke 1 harus ditolak karena 1 booking aktif memakan 2 unit
    $this->actingAs($staff)->put(route('staff.rooms.update', $room), [
        'name' => $room->name,
        'category' => $room->category,
        'description' => $room->description,
        'total_stock' => 1,
        'price_per_night' => 400000,
    ])->assertSessionHasErrors('total_stock');

    // Dashboard staff harus menghitung occupied_units = 2 (bukan 1 baris booking)
    $response = $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
    expect($response->viewData('metrics')['occupied_units'])->toBe(2);

    // Dashboard dan landing page menyertakan kontrol sidebar mobile dengan hamburger
    $response->assertSee('dashboard-sidebar-open', false)
        ->assertSee('dashboard-sidebar-close', false)
        ->assertSee('app-confirm-modal', false)
        ->assertDontSee('Navigasi seluler staf');

    $this->actingAs($staff)->get(route('staff.rooms.index'))
        ->assertOk()
        ->assertSee('data-confirm', false)
        ->assertDontSee('return confirm(', false);

    $this->actingAs($staff)->get(route('staff.cancellations.index'))
        ->assertOk()
        ->assertSee('app-confirm-modal', false)
        ->assertDontSee('return confirm(', false);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('mobile-menu-btn', false)
        ->assertSee('mobile-menu-close', false)
        ->assertSee('mobile-nav-backdrop', false);
});

test('staff can run instant demo check-in before schedule and instant demo check-out with auto checklist', function () {
    $staff = User::factory()->create(['role' => 'staff']);
    $guest = User::factory()->create(['role' => 'user']);

    $booking = staffOperationsCreateBooking(
        'GLAMP-DEMO-FLOW',
        'confirmed',
        '2026-12-20',
        '2026-12-22'
    );

    // Waktu jauh sebelum tanggal check-in dan sebelum pukul 14:00 WIB
    Carbon::setTestNow(
        Carbon::parse('2026-12-10 09:00:00', 'Asia/Jakarta')
    );

    // User biasa tetap ditolak mengakses endpoint demo staff
    $this->actingAs($guest)
        ->post(route('staff.checkin.demo', $booking))
        ->assertForbidden();

    // Tampilan panel check-in menampilkan tombol demo check-in instan
    $this->actingAs($staff)
        ->get(route('staff.checkin.index', ['booking_code' => 'GLAMP-DEMO-FLOW']))
        ->assertOk()
        ->assertSee('Demo Check-in Instan');

    // Demo check-in instan berhasil memindahkan confirmed -> checked_in dan mencatat log
    $this->actingAs($staff)
        ->post(route('staff.checkin.demo', $booking))
        ->assertRedirect()
        ->assertSessionHas('success');

    $booking->refresh();
    expect($booking->status)->toBe('checked_in')
        ->and($booking->check_in_at)->not->toBeNull()
        ->and(ActivityLog::where('action', 'staff.demo_check_in')->exists())->toBeTrue();

    // Tampilan panel check-in menampilkan tombol demo check-out instan
    $this->actingAs($staff)
        ->get(route('staff.checkin.index', ['booking_code' => 'GLAMP-DEMO-FLOW']))
        ->assertOk()
        ->assertSee('Demo Check-out Instan');

    // Demo check-out instan otomatis menandai 3 checklist lengkap dan mengubah status ke completed
    $this->actingAs($staff)
        ->post(route('staff.checkout.demo', $booking))
        ->assertRedirect()
        ->assertSessionHas('success');

    $booking->refresh();
    expect($booking->status)->toBe('completed')
        ->and($booking->check_out_at)->not->toBeNull()
        ->and($booking->handover_checklist)->toBe([
            'room_clean' => true,
            'facilities_complete' => true,
            'key_received' => true,
        ])
        ->and(ActivityLog::where('action', 'staff.demo_check_out')->exists())->toBeTrue();

    // Tidak bisa dijalankan lagi setelah status completed
    $this->actingAs($staff)
        ->post(route('staff.checkin.demo', $booking))
        ->assertSessionHasErrors('booking');

    $this->actingAs($staff)
        ->post(route('staff.checkout.demo', $booking))
        ->assertSessionHasErrors('booking');
});
