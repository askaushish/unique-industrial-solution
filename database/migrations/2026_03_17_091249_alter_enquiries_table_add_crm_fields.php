<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('quantity')->nullable()->after('product_name');
            $table->string('city')->nullable()->after('quantity');
            $table->string('use_case')->nullable()->after('city');
            $table->string('urgency')->nullable()->after('use_case');
            $table->string('source')->default('website')->after('urgency');

            $table->string('priority')->default('medium')->after('status');
            $table->timestamp('follow_up_at')->nullable()->after('priority');
            $table->timestamp('last_contacted_at')->nullable()->after('follow_up_at');
            $table->text('admin_notes')->nullable()->after('last_contacted_at');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn([
                'quantity',
                'city',
                'use_case',
                'urgency',
                'source',
                'priority',
                'follow_up_at',
                'last_contacted_at',
                'admin_notes',
            ]);
        });
    }
};