<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notify_by_email')->default(true)->after('auto_reminder');
            $table->boolean('notify_by_whatsapp')->default(false)->after('notify_by_email');
            $table->text('reminder_message_template')->nullable()->after('confirm_message_template');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notify_by_email',
                'notify_by_whatsapp',
                'reminder_message_template',
            ]);
        });
    }
};
