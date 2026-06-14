<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulk_order_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->string('product_type');
            $table->string('quantity');
            $table->text('design_details')->nullable();
            $table->string('fabric_preference')->nullable();
            $table->string('delivery_timeline')->nullable();
            $table->enum('status', ['new', 'in_review', 'quoted', 'confirmed', 'rejected'])->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulk_order_requests');
    }
};
