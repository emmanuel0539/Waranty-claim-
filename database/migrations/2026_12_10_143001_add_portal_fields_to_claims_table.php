
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->foreignId('purchased_product_id')
                ->nullable()
                ->constrained('purchased_products')
                ->restrictOnDelete();

            $table->text('rejection_reason')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamp('resolved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->dropForeign(['purchased_product_id']);
            $table->dropForeign(['reviewed_by']);

            $table->dropColumn([
                'purchased_product_id',
                'rejection_reason',
                'reviewed_by',
                'reviewed_at',
                'resolved_at'
            ]);
        });
    }
};
