<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            // Membuat perusahaan awal
            $companyId = DB::table('companies')->insertGetId([
                'nama_company' => 'MediaGear',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Menghubungkan seluruh data lama
            DB::table('categories')->update([
                'company_id' => $companyId,
            ]);

            DB::table('equipment')->update([
                'company_id' => $companyId,
            ]);

            DB::table('loans')->update([
                'company_id' => $companyId,
            ]);
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            // Menghapus relasi perusahaan awal dari data lama
            $company = DB::table('companies')
                ->where('nama_company', 'MediaGear')
                ->first();

            if ($company) {
                DB::table('categories')
                    ->where('company_id', $company->id)
                    ->update(['company_id' => null]);

                DB::table('equipment')
                    ->where('company_id', $company->id)
                    ->update(['company_id' => null]);

                DB::table('loans')
                    ->where('company_id', $company->id)
                    ->update(['company_id' => null]);

                DB::table('companies')
                    ->where('id', $company->id)
                    ->delete();
            }
        });
    }
};
