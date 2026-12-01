<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom catatan administrasi staf pada tabel cancellation_requests.
     */
    public function up(): void
    {
        Schema::table('cancellation_requests', function (Blueprint $table): void {
            $table->text('admin_note')->nullable()->after('status');
        });
    }

    /**
     * Menghapus kolom catatan administrasi staf jika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('cancellation_requests', function (Blueprint $table): void {
            $table->dropColumn('admin_note');
        });
    }
};
