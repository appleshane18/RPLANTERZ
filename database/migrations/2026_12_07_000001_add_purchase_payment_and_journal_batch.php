<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products_batches', function (Blueprint $table) {
            $table->string('payment_method', 20)->default('cash')->after('supplier_name');
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->foreignId('batch_id')
                ->nullable()
                ->after('refund_id')
                ->constrained('products_batches', 'batch_id');
        });
    }

    public function down(): void
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('batch_id');
        });

        Schema::table('products_batches', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
    }
};
