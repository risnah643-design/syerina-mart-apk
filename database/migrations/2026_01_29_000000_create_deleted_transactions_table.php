<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('deleted_transactions', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->string("transaction_number");
            $table->string("product_code")->nullable();
            $table->string("product_name");
            $table->bigInteger("price");
            $table->integer("quantity");
            $table->bigInteger("subtotal");
            $table->timestamp("transaction_created_at");
            $table->timestamp("deleted_at")->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deleted_transactions');
    }
};
