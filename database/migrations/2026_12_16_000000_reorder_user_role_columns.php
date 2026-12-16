<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY `nis_nip` VARCHAR(25) NOT NULL AFTER `id`, MODIFY `role` ENUM('laboran','siswa') NOT NULL DEFAULT 'siswa' AFTER `email`");
        }
    }

    public function down(): void
    {
        //
    }
};
