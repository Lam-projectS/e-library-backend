<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->boolean('denda_lunas')->default(false)->after('denda');
            $table->date('tanggal_pelunasan')->nullable()->after('denda_lunas');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn(['denda_lunas', 'tanggal_pelunasan']);
        });
    }
};
