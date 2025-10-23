<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('column_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('priority')->default(0);
            $table->timestamp('due_date')->nullable();
            $table->unsignedBigInteger('assigned_user_id')->nullable();
            $table->string('label', 100)->nullable();
            $table->text('attachment_url')->nullable();
            $table->integer('position')->default(0);
            $table->timestamps();

            // Foreign keys
            $table->foreign('column_id')->references('id')->on('columns')->onDelete('cascade');
            $table->foreign('assigned_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
