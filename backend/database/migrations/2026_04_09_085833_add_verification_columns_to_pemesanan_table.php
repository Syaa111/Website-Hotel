<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->string('kode_booking')->unique()->after('nomor_pemesanan')->nullable();
            $table->timestamp('waktu_checkin_aktual')->nullable()->after('check_out');
            $table->timestamp('waktu_checkout_aktual')->nullable()->after('waktu_checkin_aktual');
        });
    }

    public function down()
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn(['kode_booking', 'waktu_checkin_aktual', 'waktu_checkout_aktual']);
        });
    }
};