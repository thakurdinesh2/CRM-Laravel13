<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            return;
        }

        DB::unprepared(file_get_contents(database_path('schema/office.sql')));
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('followups');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('placement_events');
        Schema::dropIfExists('placements');
        Schema::dropIfExists('demands');
        Schema::dropIfExists('employers');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('users');
    }
};
