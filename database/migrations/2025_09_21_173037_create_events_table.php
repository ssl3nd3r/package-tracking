<?php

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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipient_id')->constrained('recipients')->onDelete('cascade');
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
            $table->foreignId('model_id')->nullable()->constrained('models')->onDelete('cascade');
            $table->enum('event_type', ['view_package', 'view_model', 'shortlist_model', 'download_model', 'comment_model', 'comment_package']);
            $table->json('event_data')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index('recipient_id');
            $table->index('package_id');
            $table->index('model_id');
            $table->index('event_type');
            $table->index('created_at');
            $table->index(['recipient_id', 'event_type']);
            $table->index(['package_id', 'event_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
