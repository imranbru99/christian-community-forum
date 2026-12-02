<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forum_threads', function (Blueprint $table) {
            $table->id();
            $table->string('thread_title');
            $table->date('opened_on')->nullable();
            $table->string('ministry');
            $table->string('author_name');
            $table->boolean('closed')->default(false);
            $table->unsignedInteger('replies')->default(0);
            $table->text('moderator_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_threads');
    }
};
