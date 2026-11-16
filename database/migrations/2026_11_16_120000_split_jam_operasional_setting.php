<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $old = DB::table('settings')->where('key', 'jam_operasional')->value('value');

        if ($old && preg_match('/^(\w+)\s*-\s*(\w+),\s*(\d{1,2})[.:](\d{2})\s*-\s*(\d{1,2})[.:](\d{2})$/', trim($old), $m)) {
            $values = [
                'hari_buka' => $m[1],
                'hari_tutup' => $m[2],
                'jam_buka' => sprintf('%02d:%s', $m[3], $m[4]),
                'jam_tutup' => sprintf('%02d:%s', $m[5], $m[6]),
            ];

            foreach ($values as $key => $value) {
                DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
            }
        }

        DB::table('settings')->where('key', 'jam_operasional')->delete();
    }

    public function down(): void
    {
        $get = fn (string $key) => DB::table('settings')->where('key', $key)->value('value');

        if ($get('hari_buka') && $get('hari_tutup') && $get('jam_buka') && $get('jam_tutup')) {
            $value = $get('hari_buka').' - '.$get('hari_tutup').', '.str_replace(':', '.', $get('jam_buka')).' - '.str_replace(':', '.', $get('jam_tutup'));
            DB::table('settings')->updateOrInsert(['key' => 'jam_operasional'], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
        }

        DB::table('settings')->whereIn('key', ['hari_buka', 'hari_tutup', 'jam_buka', 'jam_tutup'])->delete();
    }
};
