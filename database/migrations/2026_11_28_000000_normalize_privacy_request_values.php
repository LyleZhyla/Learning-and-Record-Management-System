<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('data_privacy_requests')) {
            return;
        }

        DB::table('data_privacy_requests')->where('request_type', 'access')->update(['request_type' => 'export']);
        DB::table('data_privacy_requests')->where('status', 'in_review')->update(['status' => 'in_progress']);
    }

    public function down(): void
    {
        // Canonical values remain valid and should not be changed back to legacy values.
    }
};
