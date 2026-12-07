<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skincares', function (Blueprint $table) {
            $table->string('merek')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('skincares', function (Blueprint $table) {
            $table->string('merek')->nullable(false)->change();
        });
    }
};