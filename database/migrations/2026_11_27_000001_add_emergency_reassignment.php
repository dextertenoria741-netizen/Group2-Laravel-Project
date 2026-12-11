<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "Is this vet physically in the shop today?" (set by the shop owner)
        Schema::table('veterinarians', function (Blueprint $table) {
            $table->timestamp('checked_in_at')->nullable()->after('is_active');
        });

        // Remember who a booking was moved from, and why.
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('original_veterinarian_id')->nullable()->after('veterinarian_id')
                ->constrained('veterinarians')->nullOnDelete();
            $table->timestamp('reassigned_at')->nullable()->after('arrived');
            $table->string('reassign_reason')->nullable()->after('reassigned_at');
        });

        // Time windows where a vet is busy (e.g. emergency surgery) and cannot take bookings.
        Schema::create('vet_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('veterinarian_id')->constrained()->cascadeOnDelete();
            $table->date('block_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('reason')->default('Emergency surgery');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vet_blocks');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['original_veterinarian_id']);
            $table->dropColumn(['original_veterinarian_id', 'reassigned_at', 'reassign_reason']);
        });

        Schema::table('veterinarians', function (Blueprint $table) {
            $table->dropColumn('checked_in_at');
        });
    }
};
