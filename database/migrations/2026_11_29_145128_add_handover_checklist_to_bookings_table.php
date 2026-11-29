<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom checklist serah terima kamar.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->json('handover_checklist')->nullable();
        });
    }

    /**
     * Menghapus kolom checklist jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropColumn('handover_checklist');
        });
    }
};
