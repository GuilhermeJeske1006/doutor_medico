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
        Schema::table('users', function (Blueprint $table) {
            $table->string('clinic_name')->nullable()->after('name');
            $table->string('phone', 20)->nullable()->after('clinic_name');
            $table->string('crm')->nullable()->after('phone');
            $table->string('specialty')->nullable()->after('crm');
            $table->boolean('auto_confirm')->default(true)->after('specialty');
            $table->boolean('auto_reminder')->default(true)->after('auto_confirm');
            $table->text('confirm_message_template')->nullable()->after('auto_reminder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['clinic_name', 'phone', 'crm', 'specialty', 'auto_confirm', 'auto_reminder', 'confirm_message_template']);
        });
    }
};
