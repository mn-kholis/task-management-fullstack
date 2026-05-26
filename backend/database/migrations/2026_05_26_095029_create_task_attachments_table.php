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
    Schema::create('task_attachments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('task_id')
            ->constrained('tasks')
            ->cascadeOnDelete();

        $table->string('file_name');
        $table->text('file_path');

        $table->bigInteger('file_size')->nullable();
        $table->string('mime_type')->nullable();

        $table->timestamp('uploaded_at')
            ->useCurrent();
    });
}
};
