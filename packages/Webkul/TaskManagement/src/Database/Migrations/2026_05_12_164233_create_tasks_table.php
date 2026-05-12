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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            $table->unsignedInteger('created_by');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedInteger('assigned_to')->nullable();
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');

            $table->unsignedBigInteger('group_id')->nullable();
            $table->foreign('group_id')->references('id')->on('task_groups')->onDelete('set null');

            $table->dateTime('deadline')->nullable();

            /**
             * pending    = task created, not started yet
             * in_progress = actively being worked on
             * on_hold    = paused / waiting on something
             * completed  = done
             * cancelled  = dropped
             */
            $table->enum('status', [
                'pending',
                'in_progress',
                'on_hold',
                'completed',
                'cancelled',
            ])->default('pending');

            /**
             * low, medium, high, urgent
             */
            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'urgent',
            ])->default('medium');

            $table->timestamps();

            $table->index('status');
            $table->index('priority');
            $table->index('deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};