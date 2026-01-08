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
    Schema::create('issued_books', function (Blueprint $table) {
        $table->id();

        // logged-in user
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // book + user info
        $table->string('book_id');
        $table->string('book_name');
        $table->string('author');
        $table->string('category');

        $table->date('issue_date');
        $table->date('return_date');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issued_books');
    }
};
