<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {   
// SMS templates
Schema::create('sms_templates', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // e.g. Payment Reminder
    $table->string('slug')->unique(); // payment_reminder
    $table->text('content'); // "Hello {name}, your invoice {invoice_number} is due {due_date}."
    $table->timestamps();
});
 
Schema::create('sms_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
    $table->string('phone_number');
    $table->string('template_used')->nullable();
    $table->text('message');
    $table->string('status')->default('queued'); // queued, sent, failed
    $table->timestamp('sent_at')->nullable();
    $table->timestamps();
});

        }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
 