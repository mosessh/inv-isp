<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id')->nullable(); // actor (nullable for system actions)
            $table->string('action'); // created, updated, deleted
            $table->string('entity_type'); // e.g. App\Models\Router
            $table->uuid('entity_id'); // the affected record
            $table->json('old_values')->nullable(); // snapshot before change
            $table->json('new_values')->nullable(); // snapshot after change
            $table->timestamps(); // created_at = time of action
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
