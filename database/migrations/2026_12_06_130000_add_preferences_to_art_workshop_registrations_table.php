<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('art_workshop_registrations', function (Blueprint $table) {
            $table->boolean('interested_in_participating')->default(false);
            $table->boolean('available_to_collaborate')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('art_workshop_registrations', function (Blueprint $table) {
            $table->dropColumn(['interested_in_participating', 'available_to_collaborate']);
        });
    }
};
