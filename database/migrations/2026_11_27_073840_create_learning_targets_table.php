
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_targets', function (Blueprint $table) {
            $table->string('category', 30)->default('Lainnya');
            $table->string('priority', 20)->default('Sedang');
        });
    }

    public function down(): void
    {
        Schema::table('learning_targets', function (Blueprint $table) {
            $table->dropColumn(['category', 'priority']);
        });
    }
};
