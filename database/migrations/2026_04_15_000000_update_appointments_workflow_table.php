<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'confirmation_last_sent_at')) {
                $table->timestamp('confirmation_last_sent_at')->nullable()->after('confirmation_sent');
            }

            if (!Schema::hasColumn('appointments', 'confirmation_attempts')) {
                $table->unsignedSmallInteger('confirmation_attempts')->default(0)->after('confirmation_last_sent_at');
            }

            if (!Schema::hasColumn('appointments', 'pre_consultation_sent_at')) {
                $table->timestamp('pre_consultation_sent_at')->nullable()->after('confirmation_attempts');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE appointments MODIFY status ENUM('requested', 'scheduled', 'confirmed', 'attended', 'missed', 'negotiating') NOT NULL DEFAULT 'requested'"
            );
        } elseif (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys=off');
            DB::statement('BEGIN TRANSACTION');
            DB::statement('
                CREATE TABLE appointments_new (
                    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                    user_id INTEGER NOT NULL,
                    patient_id INTEGER NOT NULL,
                    date_time DATETIME NOT NULL,
                    status VARCHAR CHECK("status" IN (\'requested\', \'scheduled\', \'confirmed\', \'attended\', \'missed\', \'negotiating\')) NOT NULL DEFAULT \'requested\',
                    notes TEXT,
                    confirmation_token VARCHAR(64) UNIQUE,
                    confirmed_at DATETIME,
                    payment_link VARCHAR,
                    payment_status VARCHAR CHECK("payment_status" IN (\'pending\', \'paid\', \'cancelled\')) NOT NULL DEFAULT \'pending\',
                    price DECIMAL(10,2),
                    reminder_sent TINYINT(1) NOT NULL DEFAULT 0,
                    confirmation_sent TINYINT(1) NOT NULL DEFAULT 0,
                    confirmation_last_sent_at DATETIME,
                    confirmation_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
                    pre_consultation_sent_at DATETIME,
                    created_at DATETIME,
                    updated_at DATETIME,
                    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
                )
            ');
            DB::statement('INSERT INTO appointments_new SELECT * FROM appointments');
            DB::statement('DROP TABLE appointments');
            DB::statement('ALTER TABLE appointments_new RENAME TO appointments');
            DB::statement('COMMIT');
            DB::statement('PRAGMA foreign_keys=on');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE appointments MODIFY status ENUM('scheduled', 'confirmed', 'attended', 'missed', 'negotiating') NOT NULL DEFAULT 'scheduled'"
            );
        }

        Schema::table('appointments', function (Blueprint $table) {
            $columns = collect([
                'confirmation_last_sent_at',
                'confirmation_attempts',
                'pre_consultation_sent_at',
            ])->filter(fn (string $column) => Schema::hasColumn('appointments', $column))->all();

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
