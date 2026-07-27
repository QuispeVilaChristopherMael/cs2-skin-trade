<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_skins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('skin_id')->constrained()->onDelete('cascade');
            $table->float('wear')->default(0.15);
            $table->boolean('is_stat_trak')->default(false);
            $table->string('status')->default('in_inventory'); // 'in_inventory', 'for_sale'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_skins');
    }
};
