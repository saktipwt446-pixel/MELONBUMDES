<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('melons', 'greenhouse')) {
            Schema::table('melons', function (Blueprint $table) {
                $table->string('greenhouse')->default('Greenhouse 01');
            });
        }

        if (! Schema::hasColumn('melons', 'jadwal_panen')) {
            Schema::table('melons', function (Blueprint $table) {
                $table->date('jadwal_panen')->nullable();
            });
        } elseif (Schema::getColumnType('melons', 'jadwal_panen') !== 'date') {
            Schema::table('melons', function (Blueprint $table) {
                $table->string('jadwal_panen')->nullable()->change();
            });

            foreach (DB::table('melons')->whereNotNull('jadwal_panen')->get(['id', 'jadwal_panen']) as $melon) {
                if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $melon->jadwal_panen, $dateParts)
                    || ! checkdate((int) $dateParts[2], (int) $dateParts[3], (int) $dateParts[1])) {
                    DB::table('melons')->where('id', $melon->id)->update(['jadwal_panen' => null]);
                }
            }

            Schema::table('melons', function (Blueprint $table) {
                $table->date('jadwal_panen')->nullable()->change();
            });
        }

        Schema::table('melons', function (Blueprint $table) {
            if (! Schema::hasColumn('melons', 'status')) {
                $table->string('status')->default('Panen Aktif');
            }
            if (! Schema::hasColumn('melons', 'harga_per_kg')) {
                $table->unsignedInteger('harga_per_kg')->default(0);
            }
            if (! Schema::hasColumn('melons', 'tingkat_manis')) {
                $table->decimal('tingkat_manis', 4, 1)->default(0);
            }
            if (! Schema::hasColumn('melons', 'estimasi_berat')) {
                $table->decimal('estimasi_berat', 8, 2)->default(0);
            }
            if (! Schema::hasColumn('melons', 'kualitas')) {
                $table->string('kualitas')->default('Premium');
            }
        });

        if (Schema::hasColumn('melons', 'harga')) {
            DB::table('melons')->where('harga_per_kg', 0)->update([
                'harga_per_kg' => DB::raw('harga'),
            ]);
        }

        if (Schema::hasColumn('melons', 'brix')) {
            DB::table('melons')->where('tingkat_manis', 0)->update([
                'tingkat_manis' => DB::raw('brix'),
            ]);
        }

        DB::table('melons')->where('nama', 'Melon Golden Aroma')->update([
            'jadwal_panen' => '2026-12-07',
            'status' => 'Panen Aktif',
        ]);
        DB::table('melons')->where('nama', 'Melon Honey Globe')->update([
            'jadwal_panen' => '2026-12-08',
            'status' => 'Stok Siap',
        ]);
    }

    public function down(): void
    {
        Schema::table('melons', function (Blueprint $table) {
            $table->string('jadwal_panen')->nullable()->change();
        });

        Schema::table('melons', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'harga_per_kg',
                'tingkat_manis',
                'estimasi_berat',
                'kualitas',
            ]);
        });
    }
};
