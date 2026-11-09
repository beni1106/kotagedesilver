<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_id');
            $table->string('name_en')->nullable();
            $table->string('slug')->unique();
            $table->string('group')->default('perhiasan'); // perhiasan | souvenir | tas (kelompok menu)
            $table->string('image')->nullable();           // foto kotak kategori di beranda (opsional)
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // restrict: kategori yang masih punya produk tidak bisa terhapus tanpa sengaja.
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description_id')->nullable();
            $table->text('description_en')->nullable();
            $table->string('material')->nullable();   // silver-925 | plated | brass
            $table->string('dimensions')->nullable();
            $table->string('weight')->nullable();
            $table->unsignedBigInteger('price')->nullable(); // kosong = "Hubungi kami"
            $table->json('images')->nullable();               // path di storage/app/public
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['is_active', 'category_id']);
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title_id');
            $table->string('title_en')->nullable();
            $table->string('slug')->unique();
            $table->longText('body_id');
            $table->longText('body_en')->nullable();
            $table->string('cover')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city')->nullable();
            $table->text('body');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('destination')->nullable();
            $table->string('courier')->nullable();
            $table->string('tracking_number')->nullable(); // hanya terlihat di admin
            $table->date('shipped_on')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question_id');
            $table->string('question_en')->nullable();
            $table->text('answer_id');
            $table->text('answer_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('title_id');
            $table->string('title_en')->nullable();
            $table->text('text_id')->nullable();
            $table->text('text_en')->nullable();
            $table->string('button_label_id')->nullable();
            $table->string('button_label_en')->nullable();
            $table->string('button_url')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_id');
            $table->string('title_en')->nullable();
            $table->longText('body_id')->nullable();
            $table->longText('body_en')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->text('value')->nullable();
            $table->text('value_en')->nullable(); // terjemahan Inggris (opsional)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'pages', 'slides', 'faqs', 'shipments', 'testimonials', 'articles', 'products', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
