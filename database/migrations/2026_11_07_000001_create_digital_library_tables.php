<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for institutional digital library.
     */
    public function up(): void
    {
        // 1. ROLES
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('slug', 50)->unique();
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        // 2. CATEGORIES
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->index();
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('cover_image', 255)->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. AUTHORS
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->text('biography')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['last_name', 'first_name']);
        });

        // 4. PUBLISHERS (Editoriales)
        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->text('description')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('website', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        // 5. LANGUAGES (Idiomas)
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 10)->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 6. BOOKS (Libros y Publicaciones Digitales)
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->index();
            $table->string('slug', 280)->unique();
            $table->text('synopsis')->nullable();
            $table->foreignId('publisher_id')->nullable()->constrained('publishers')->nullOnDelete();
            $table->foreignId('language_id')->nullable()->constrained('languages')->nullOnDelete();
            $table->integer('publication_year')->nullable()->index();
            $table->string('isbn', 50)->nullable()->index();
            $table->integer('page_count')->nullable();
            $table->string('document_type', 50)->default('LIBRO')->index(); // LIBRO, DOCUMENTO, GUIA, REVISTA
            $table->string('cover_path', 255)->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->bigInteger('file_size_bytes')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('status', 30)->default('ACTIVO')->index(); // BORRADOR, ACTIVO, RETIRADO
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedBigInteger('views_count')->default(0)->index();
            $table->unsignedBigInteger('downloads_count')->default(0)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured', 'created_at']);
        });

        // 7. BOOK_AUTHOR (Pivote Libros - Autores)
        Schema::create('book_author', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('authors')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['book_id', 'author_id']);
        });

        // 8. BOOK_CATEGORY (Pivote Libros - Categorías)
        Schema::create('book_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['book_id', 'category_id']);
        });

        // 9. KEYWORDS (Palabras clave)
        Schema::create('keywords', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });

        // 10. BOOK_KEYWORD (Pivote Libros - Palabras clave)
        Schema::create('book_keyword', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('keyword_id')->constrained('keywords')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['book_id', 'keyword_id']);
        });

        // 11. BOOK_FILES (Historial de archivos de libros)
        Schema::create('book_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('file_name', 255);
            $table->string('original_name', 255);
            $table->string('file_path', 255);
            $table->bigInteger('file_size_bytes');
            $table->string('mime_type', 100);
            $table->integer('version')->default(1);
            $table->boolean('is_current')->default(true)->index();
            $table->timestamps();
        });

        // 12. BANNERS
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('image_path', 255);
            $table->string('button_text', 100)->nullable();
            $table->string('button_url', 255)->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->timestamp('start_date')->nullable()->index();
            $table->timestamp('end_date')->nullable()->index();
            $table->string('location', 50)->default('HOME_PRINCIPAL')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 13. GUIDES (Guías y documentos institucionales complementarios)
        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->index();
            $table->string('slug', 280)->unique();
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('cover_path', 255)->nullable();
            $table->string('file_path', 255);
            $table->string('file_name', 255);
            $table->bigInteger('file_size_bytes')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->integer('display_order')->default(0)->index();
            $table->string('status', 30)->default('ACTIVO')->index();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // 14. DOWNLOAD_LOGS (Registro de descargas)
        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('downloadable_type', 50)->index(); // 'Libro', 'Guia'
            $table->unsignedBigInteger('downloadable_id')->index();
            $table->string('ip_address', 45)->index();
            $table->text('user_agent')->nullable();
            $table->timestamp('downloaded_at')->index();

            $table->index(['user_id', 'downloaded_at']);
        });

        // 15. AUDIT_LOGS (Registro de auditoría)
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100)->index();
            $table->text('description');
            $table->string('entity_type', 100)->nullable()->index();
            $table->unsignedBigInteger('entity_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->mediumText('payload_before')->nullable();
            $table->mediumText('payload_after')->nullable();
            $table->timestamp('created_at')->index();

            $table->index(['action', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('download_logs');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('book_files');
        Schema::dropIfExists('book_keyword');
        Schema::dropIfExists('keywords');
        Schema::dropIfExists('book_category');
        Schema::dropIfExists('book_author');
        Schema::dropIfExists('books');
        Schema::dropIfExists('languages');
        Schema::dropIfExists('publishers');
        Schema::dropIfExists('authors');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('roles');
    }
};
