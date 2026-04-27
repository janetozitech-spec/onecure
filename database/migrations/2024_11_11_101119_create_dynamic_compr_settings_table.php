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
        Schema::create('dynamic_compr_settings', function (Blueprint $table) {
            $table->id()->comment('auto increment and dynamic stage');
            $table->string('name')->unique()->comment('Matrix stage name');
            $table->string('name_slug')->unique()->comment('name slug');
            $table->enum('matrix', ['2x1','2x2', '2x3'])->default('2x1')->comment('Matrix');
            $table->integer('member_count')->default(0)->comment('total members');
            $table->double('bonus_per_member')->default(0)->comment('fixed bonus for upline per new member');
            $table->double('bonus_per_stage')->default(0)->comment('fixed bonus on matrix stage completion');
            $table->string('level_bonus')->nullable()->comment('eg: 3|5|7');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamic_compr_settings');
    }
};
