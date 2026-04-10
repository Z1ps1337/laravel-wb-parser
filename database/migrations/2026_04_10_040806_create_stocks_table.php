<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('stocks', function (Blueprint $table) {
        $table->id();
        $table->date('date')->index();                    
        $table->unsignedInteger('nm_id')->index();
        $table->string('name', 255)->nullable();
        $table->string('brand', 100)->nullable();
        $table->string('vendor_code', 100)->nullable();
        $table->unsignedInteger('quantity')->default(0);
        $table->string('warehouse_name', 100)->nullable();
        $table->timestamps();

        $table->unique(['date', 'nm_id', 'warehouse_name']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
