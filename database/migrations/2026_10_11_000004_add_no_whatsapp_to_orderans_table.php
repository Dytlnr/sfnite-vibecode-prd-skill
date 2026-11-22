<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orderans', 'no_whatsapp')) {
            Schema::table('orderans', function (Blueprint $table) {
                $table->string('no_whatsapp', 30)->nullable()->after('member_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orderans', 'no_whatsapp')) {
            Schema::table('orderans', function (Blueprint $table) {
                $table->dropColumn('no_whatsapp');
            });
        }
    }
};
