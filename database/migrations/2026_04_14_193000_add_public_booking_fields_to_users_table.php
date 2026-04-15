<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('public_booking_slug')->nullable()->unique()->after('specialty');
            $table->boolean('public_booking_enabled')->default(true)->after('public_booking_slug');
        });

        User::query()->orderBy('id')->get()->each(function (User $user): void {
            if (blank($user->public_booking_slug)) {
                $user->forceFill([
                    'public_booking_slug' => User::generatePublicBookingSlug($user->clinic_name ?: $user->name),
                ])->saveQuietly();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'public_booking_slug',
                'public_booking_enabled',
            ]);
        });
    }
};
