<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('status')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'wallet_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('wallet_status')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'withdrawal_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('withdrawal_status')->default('active');
            });
        }
    }

    public function down(): void
    {
        // These columns may already be supplied by the existing users table.
    }
};
