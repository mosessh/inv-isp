<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('plans', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->decimal('price', 10, 2);
    $table->string('billing_cycle');  
    $table->text('features')->nullable();
      $table->string('status')->default('active'); 
    $table->timestamps();
});

// Customers subscribe to plans
Schema::create('subscriptions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
    $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
    $table->date('start_date');
    $table->date('end_date')->nullable();
    $table->string('status')->default('active');  
    $table->timestamps();
});

// Invoices
Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
    $table->string('invoice_number')->unique();
    $table->decimal('amount', 10, 2);
    $table->date('due_date');
    $table->string('status')->default('pending');  
    $table->timestamps();
});

// Payments
Schema::create('payments', function (Blueprint $table) { 
    $table->id();
    $table->string('name');
    $table->decimal('price', 10, 2);
    $table->string('billing_cycle');  
    $table->text('features')->nullable();
    $table->string('status')->default('active'); 
    $table->timestamps();
}); 
    }
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};