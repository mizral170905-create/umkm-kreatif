<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Seed the UMKM profiles.
     */
    public function run(): void
    {
        $sellers = [
            [
                'name' => 'Batik Sekar Arum',
                'slug' => 'batik-sekar-arum',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'tagline' => 'Batik tulis dengan pewarna alami',
                'story' => 'Berawal dari ruang tamu keluarga pada 2016, Sekar Arum mengajak sepuluh pembatik perempuan di Yogyakarta untuk kembali menggunakan pewarna alami dari kulit mahoni, indigo, dan tingi. Setiap motifnya digambar tangan, sehingga tidak ada dua kain yang benar-benar sama.',
                'phone' => '081234567801',
                'instagram' => 'batiksekararum',
                'is_verified' => true,
                'followers' => 4820,
                'joined_at' => '2021-03-12',
            ],
            [
                'name' => 'Rumah Rotan Nusantara',
                'slug' => 'rumah-rotan-nusantara',
                'city' => 'Cirebon',
                'province' => 'Jawa Barat',
                'tagline' => 'Anyaman rotan untuk rumah modern',
                'story' => 'Rumah Rotan Nusantara bekerja bersama 24 pengrajin rotan di Plumbon, Cirebon. Kami percaya rotan bukan sekadar material lama: dengan bentuk yang tepat, anyaman tradisional bisa masuk ke ruang tamu, kafe, dan hotel modern tanpa kehilangan ceritanya.',
                'phone' => '081234567802',
                'instagram' => 'rumahrotan.id',
                'is_verified' => true,
                'followers' => 4210,
                'joined_at' => '2020-08-04',
            ],
            [
                'name' => 'Kopi Lereng Sumbing',
                'slug' => 'kopi-lereng-sumbing',
                'city' => 'Temanggung',
                'province' => 'Jawa Tengah',
                'tagline' => 'Kopi robusta dari lereng Sumbing',
                'story' => 'Kami membeli cherry kopi langsung dari 38 petani di lereng Gunung Sumbing dengan harga di atas pasar. Diolah honey process dan disangrai kecil-kecilan setiap pekan, supaya rasa cokelat dan rempahnya tetap segar saat sampai di cangkirmu.',
                'phone' => '081234567803',
                'instagram' => 'kopilerengsumbing',
                'is_verified' => true,
                'followers' => 5120,
                'joined_at' => '2019-11-22',
            ],
            [
                'name' => 'Tanah Liat Studio',
                'slug' => 'tanah-liat-studio',
                'city' => 'Kasongan',
                'province' => 'DI Yogyakarta',
                'tagline' => 'Keramik fungsional buatan tangan',
                'story' => 'Di sebuah studio kecil di Kasongan, kami membentuk cangkir, piring, dan vas dari tanah liat lokal. Setiap produk melalui pembakaran suhu tinggi sehingga aman untuk makanan dan minuman sehari-hari. Warna glasir kami campur sendiri dari oksida alami.',
                'phone' => '081234567804',
                'instagram' => 'tanahliat.studio',
                'is_verified' => true,
                'followers' => 2860,
                'joined_at' => '2022-01-17',
            ],
            [
                'name' => 'Aroma Bumi',
                'slug' => 'aroma-bumi',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'tagline' => 'Lilin dan sabun dari bahan alami',
                'story' => 'Aroma Bumi lahir dari keinginan mengurangi sampah kemasan di kamar mandi. Kami membuat sabun dan lilin dari minyak kelapa, shea butter, dan minyak esensial lokal, lalu membungkusnya dengan kertas daur ulang yang bisa dikompos.',
                'phone' => '081234567805',
                'instagram' => 'aromabumi',
                'is_verified' => true,
                'followers' => 3340,
                'joined_at' => '2021-06-09',
            ],
            [
                'name' => 'Tenun Sumba Kini',
                'slug' => 'tenun-sumba-kini',
                'city' => 'Waingapu',
                'province' => 'Nusa Tenggara Timur',
                'tagline' => 'Tenun ikat pewarna indigo',
                'story' => 'Tenun Sumba Kini menghubungkan penenun di Waingapu dengan pasar yang lebih luas. Kami memakai benang katun dan pewarna indigo alami, dengan motif yang diwariskan turun-temurun. Setiap lembar tenun membutuhkan dua hingga enam pekan pengerjaan.',
                'phone' => '081234567806',
                'instagram' => 'tenunsumbakini',
                'is_verified' => true,
                'followers' => 3980,
                'joined_at' => '2020-02-28',
            ],
            [
                'name' => 'Manis Nusantara',
                'slug' => 'manis-nusantara',
                'city' => 'Sukabumi',
                'province' => 'Jawa Barat',
                'tagline' => 'Gula aren dan camilan tradisional',
                'story' => 'Kami mengolah nira aren dari kebun keluarga di Sukabumi menjadi gula cetak dan gula semut. Tanpa pemanis tambahan, tanpa pengawet, dan dimasak dengan kayu bakar seperti yang dilakukan kakek kami sejak 1978.',
                'phone' => '081234567807',
                'instagram' => 'manisnusantara',
                'is_verified' => true,
                'followers' => 2140,
                'joined_at' => '2021-09-15',
            ],
            [
                'name' => 'Anyam Pandan Bali',
                'slug' => 'anyam-pandan-bali',
                'city' => 'Gianyar',
                'province' => 'Bali',
                'tagline' => 'Anyaman pandan ramah lingkungan',
                'story' => 'Di Gianyar, daun pandan laut dikeringkan lalu dianyam menjadi tas, keranjang, dan tempat tisu. Kami bekerja dengan 15 ibu rumah tangga yang bisa menganyam dari rumah, sambil tetap mengurus keluarga dan sawah.',
                'phone' => '081234567808',
                'instagram' => 'anyampandanbali',
                'is_verified' => true,
                'followers' => 2670,
                'joined_at' => '2022-04-11',
            ],
            [
                'name' => 'Perak Kotagede',
                'slug' => 'perak-kotagede',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'tagline' => 'Perak ukir warisan Kotagede',
                'story' => 'Perak Kotagede melanjutkan tradisi ukir perak yang sudah ada sejak abad ke-17. Tiga perajin muda kami memadukan teknik tatah tradisional dengan bentuk kontemporer, sehingga perhiasan perak tetap relevan untuk generasi sekarang.',
                'phone' => '081234567809',
                'instagram' => 'perakkotagede',
                'is_verified' => true,
                'followers' => 1890,
                'joined_at' => '2023-02-06',
            ],
            [
                'name' => 'Sambal Bu Tini',
                'slug' => 'sambal-bu-tini',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'tagline' => 'Sambal rumahan resep tiga generasi',
                'story' => 'Resep sambal bawang Bu Tini diwarisi dari ibunya, dan kini dimasak bersama enam tetangga di dapur komunitas Malang. Semua cabai dibeli dari petani lokal, digoreng dengan minyak kelapa, lalu dikemas dalam botol kaca yang bisa dikembalikan.',
                'phone' => '081234567810',
                'instagram' => 'sambalbutini',
                'is_verified' => false,
                'followers' => 1520,
                'joined_at' => '2023-07-19',
            ],
        ];

        foreach ($sellers as $seller) {
            Seller::query()->updateOrCreate(['slug' => $seller['slug']], $seller);
        }
    }
}
