<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom jumlah unit kamar pada tabel bookings.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->unsignedInteger('quantity')->default(1)->after('duration_nights');
        });
    }

    /**
     * Menghapus kolom jumlah unit kamar jika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropColumn('quantity');
        });
    }
};
