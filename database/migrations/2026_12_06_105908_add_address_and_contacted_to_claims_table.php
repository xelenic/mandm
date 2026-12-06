<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Details the team fills in from the admin panel once they reach a winner:
 * where to deliver the voucher, and whether (and when) the winner was
 * contacted. Winners never see or set these.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->text('address')->nullable()->after('nic');
            $table->boolean('is_contacted')->default(false)->index()->after('status');
            $table->timestamp('contacted_at')->nullable()->after('is_contacted');
        });
    }

    public function down(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->dropIndex(['is_contacted']);
            $table->dropColumn(['address', 'is_contacted', 'contacted_at']);
        });
    }
};
