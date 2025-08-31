<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['region', 'district', 'sublocation'])->default('district');
            $table->string('code')->nullable(); // GIS or custom code
            $table->foreignId('parent_id')->nullable()->constrained('locations')->nullOnDelete();
              $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDele ();
$table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
$table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
$table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};