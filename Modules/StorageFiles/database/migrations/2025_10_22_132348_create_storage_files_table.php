<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storage_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('name');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->string('path')->nullable();
            $table->boolean('is_folder')->default(false)->index();
            $table->foreignId('parent_id')->nullable()->constrained('storage_files')->onDelete('cascade')->index();
            $table->text('description')->nullable();
            $table->string('extension')->nullable()->index();
            $table->softDeletes()->index();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storage_files');
    }
};
