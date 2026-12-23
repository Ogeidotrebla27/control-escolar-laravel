<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personals', function (Blueprint $table) {
            $table->string('token_validacion')->unique()->nullable()->after('curp');
            $table->index('token_validacion');
        });
    }

    public function down(): void
    {
        Schema::table('personals', function (Blueprint $table) {
            $table->dropIndex(['token_validacion']);
            $table->dropColumn('token_validacion');
        });
    }
};
