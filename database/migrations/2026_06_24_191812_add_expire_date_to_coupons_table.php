<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // Drop multiple columns at once
            $table->dropColumn(['discount', 'expire_date']);

            // Add new columns
            $table->date('start_date')->nullable()->after('discount_percentage');
            $table->date('end_date')->nullable()->after('start_date');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // Drop the new columns
            $table->dropColumn(['start_date', 'end_date']);

            // Restore the old columns
            $table->decimal('discount')->nullable()->after('code');
            $table->date('expire_date')->after('discount');
        });
    }
};
