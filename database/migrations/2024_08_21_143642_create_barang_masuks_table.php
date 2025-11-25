<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBarangMasuksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->bigIncrements('BarangMasukID'); // Primary key
            $table->unsignedInteger('SupplierID'); // Foreign key
            $table->string('KodeBarang')->unique(); 
            $table->string('NamaBarang');
            $table->decimal('Harga', 15, 2); // Menggunakan decimal untuk harga
            $table->date('TanggalKadaluwarsa'); // Menambahkan tanggal kadaluarsa
            $table->integer('jumlahBarang');
            $table->date('TanggalMasuk');
            $table->timestamps(); // created_at dan updated_at
    
        
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barang_masuks');
    }
}
