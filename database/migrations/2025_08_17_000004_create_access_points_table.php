<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('access_points', function (Blueprint $table) {
            $table->id();
            $table->string('ap_code')->nullable(); // e.g., AP001
            $table->string('model')->nullable();
            $table->string('mac_address')->nullable()->index();
            $table->date('installation_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'unknown'])->default('active');
            $table->foreignId('router_id')->constrained('routers')->cascadeOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('gis_code')->nullable();
            $table->string('photo_url')->nullable();
              $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDele ();
$table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
$table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
$table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('access_points');
    }
};