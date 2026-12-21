<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('language_tests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('test_type');
            $table->date('schedule_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('mode')->default('offline');
            $table->string('location');
            $table->integer('quota');
            $table->integer('registered_count')->default(0);
            $table->integer('fee_internal');
            $table->integer('fee_external');
            $table->text('requirements')->nullable();
            $table->text('description');
            $table->string('registration_link')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('status')->default('open');
            $table->boolean('is_published')->default(true);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['is_published', 'status', 'schedule_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('language_tests');
    }
};
