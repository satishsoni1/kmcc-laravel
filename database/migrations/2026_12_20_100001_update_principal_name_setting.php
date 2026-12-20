<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->updateOrInsert(
            ['key' => 'principal_name'],
            ['value' => 'Prof. Dr. Vikas B. Suryawanshi', 'type' => 'text', 'label' => 'Principal Name', 'group' => 'general', 'updated_at' => now()]
        );
        Cache::forget('setting_principal_name');
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'principal_name')
            ->update(['value' => 'Dr. Dayanand Prabhu Gaikwad', 'updated_at' => now()]);
        Cache::forget('setting_principal_name');
    }
};
