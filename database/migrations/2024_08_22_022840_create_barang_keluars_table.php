<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBarangKeluarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barang_keluars', function (Blueprint $table) {
            $table->bigIncrements('BarangKeluarID');
            $table->integer('productID');
            $table->integer('CabangID');
            $table->integer('jBarang_Keluar');
            $table->enum('BarangKeluar',['Terjual','reject']); // Ganti 'Value1', 'Value2', dll. dengan nilai enum yang sesuai
            $table->date('TanggalKeluar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barang_keluars');
    }
}
