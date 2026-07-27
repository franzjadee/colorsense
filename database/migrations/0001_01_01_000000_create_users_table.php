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
        // Users table: guests, clients, admins
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();        
            $table->string('email')->nullable()->unique(); 
            $table->string('password')->nullable();    
            $table->enum('role', ['guest', 'client', 'admin'])->default('guest');
            $table->rememberToken();
            $table->timestamps();
        });

        // Games table
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('image')->nullable();
            $table->string('view')->nullable();
            $table->enum('type', ['game', 'test']);
            $table->timestamps();
        });

        // Game scores
        Schema::create('game_scores', function (Blueprint $table) {

            $table->bigIncrements('id');

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();

            $table->integer('score')->default(0);

            $table->timestamps();

        });

        // Learning modules
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('source')->nullable();
            $table->text('description')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });

        // Laravel default password resets
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Laravel default session table
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('game_scores');
        Schema::dropIfExists('games');
        Schema::dropIfExists('users');
    }
};