<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus status 'ready', konversi data lama ke 'done'
        DB::table('service_progress')
            ->where('status', 'ready')
            ->update(['status' => 'done']);

        Schema::table('service_progress', function (Blueprint $table) {
            $table->enum('status', [
                'pending', 'on_progress', 'checking',
                'repairing', 'cleaning', 'done',
            ])->default('pending')->change();
        });

    }

    public function down(): void
    {
        Schema::table('service_progress', function (Blueprint $table) {
            $table->enum('status', [
                'pending', 'on_progress', 'checking',
                'repairing', 'cleaning', 'done', 'ready',
            ])->default('pending')->change();
        });
    }
};
