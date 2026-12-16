<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('payments', function (Blueprint $table) {
        $table->index(['status', 'paid_at']);
    });

    Schema::table('orders', function (Blueprint $table) {
        $table->index('created_at');
        $table->index('payment_status');
        $table->index('status');
    });
}

public function down(): void
{
    Schema::table('payments', function (Blueprint $table) {
        $table->dropIndex(['status', 'paid_at']);
    });

    Schema::table('orders', function (Blueprint $table) {
        $table->dropIndex(['created_at']);
        $table->dropIndex(['payment_status']);
        $table->dropIndex(['status']);
    });
}
};
