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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('sale_id')->nullable()->unique(); // внутренний id продажи
        $table->dateTime('date')->index();
        $table->unsignedInteger('nm_id')->index();
        $table->string('name', 255)->nullable();
        $table->string('brand', 100)->nullable();
        $table->string('vendor_code', 100)->nullable();
        $table->unsignedInteger('quantity')->default(0);
        $table->decimal('total_price', 12, 2)->default(0);
        $table->decimal('price_with_discount', 12, 2)->default(0);
        $table->string('warehouse_name', 100)->nullable();
        $table->string('region', 100)->nullable();
        $table->string('srid', 100)->nullable()->index(); // важно для связи с заказом
        $table->timestamps();

        $table->index(['nm_id', 'date']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
