<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_columns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('report_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('row_type', 20)->default('data');
            $table->unsignedTinyInteger('indent')->default(0);
            $table->boolean('is_bold')->default(false);
            $table->string('value_format', 20)->default('number');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('report_cells', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_row_id')->constrained()->cascadeOnDelete();
            $table->foreignId('report_column_id')->constrained()->cascadeOnDelete();
            $table->text('raw_value')->nullable();
            $table->decimal('calculated_value', 20, 4)->nullable();
            $table->string('error', 30)->nullable();
            $table->timestamps();

            $table->unique(['report_row_id', 'report_column_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_cells');
        Schema::dropIfExists('report_rows');
        Schema::dropIfExists('report_columns');
    }
};
