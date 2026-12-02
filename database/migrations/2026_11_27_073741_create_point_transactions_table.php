
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('activity_type', 50);
            $table->string('reference_key', 120);
            $table->unsignedInteger('points');
            $table->string('description')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'reference_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
