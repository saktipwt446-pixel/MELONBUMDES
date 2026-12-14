<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('melons')->where('nama', 'Melon Honey Globe')->update([
            'tingkat_manis' => '14,5° Brix',
            'brix' => 14.5,
            'estimasi_berat' => '1,4 – 1,8 kg',
            'deskripsi' => 'Melon unggulan hasil budidaya hidroponik Greenhouse 02 BUMDes Berseri Desa Kebocoran. Memiliki kulit putih susu yang mulus tanpa jaring dengan daging buah hijau muda yang manis, berair, dan beraroma wangi khas. Dipanen saat tingkat kematangan optimal sebelum dikirim ke alamat Anda.',
            'detail_image_url' => 'images/melon-honey-globe-detail.jpeg',
        ]);
    }

    public function down(): void
    {
        DB::table('melons')->where('nama', 'Melon Honey Globe')->update([
            'tingkat_manis' => '15,2° Brix',
            'brix' => 15.2,
            'estimasi_berat' => '1,6 – 2 kg',
            'deskripsi' => 'Kulit gading mulus dengan rasa manis madu yang tinggi.',
            'detail_image_url' => null,
        ]);
    }
};
