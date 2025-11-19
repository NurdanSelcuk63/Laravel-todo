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
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table ->string( column:'title' );
            $table ->text( column: 'description') ->nullable();
            $table ->foreignId (column: 'user_id') ->constrained() ->cascadeOnDelete();
            $table ->foreignId (column: 'category_id')->nullable() ->constrained() ->cascadeOnDelete();
            $table ->enum(column: 'status', allowed: ['pending', 'in_progress', 'completed']) ->default(value: 'pending');
            $table ->enum(column: 'priority', allowed: ['low', 'medium', 'high']) ->default(value: 'low');
            $table ->dateTime(column: 'due_date') ->nullable();
            $table ->dateTime(column: 'completed_at') ->nullable();
            $table ->boolean( column: 'is_starred') ->default(value: false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
