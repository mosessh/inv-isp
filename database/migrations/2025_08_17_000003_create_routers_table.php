<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('routers', function (Blueprint $table) {
            $table->id();
            $table->enum('router_type', ['starlink_kit', 'gateway', 'msp_kit', 'customer_kit']);
            $table->string('kit_number')->nullable()->index(); // Kit Number / Serial
            $table->string('model')->nullable();
            $table->string('mac_address')->nullable()->index();
            $table->date('activation_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'unknown'])->default('active');
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('region')->nullable(); // denormalized for quick views
            $table->json('meta')->nullable(); // payment, docs, extra fields
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDele ();
$table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
$table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
$table->timestamps();

        });
    }
    public function down(): void
    {
        Schema::dropIfExists('routers');
    }
};