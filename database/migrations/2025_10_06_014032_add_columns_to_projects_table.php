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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->text('description')->nullable()->after('name');
            $table->enum('status', ['planning', 'active', 'on_hold', 'completed', 'cancelled'])->default('planning')->after('description');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium')->after('status');
            $table->date('start_date')->nullable()->after('priority');
            $table->date('end_date')->nullable()->after('start_date');
            $table->decimal('budget', 15, 2)->nullable()->after('end_date');
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade')->after('budget');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn(['name', 'description', 'status', 'priority', 'start_date', 'end_date', 'budget', 'owner_id']);
        });
    }
};
