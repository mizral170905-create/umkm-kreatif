<?php

namespace Database\Seeders;

use App\Models\Idea;
use Illuminate\Database\Seeder;

class IdeaSeeder extends Seeder
{
    /**
     * Seed community ideas and stories.
     */
    public function run(): void
    {
        $ideas = [
            [
                'title' => '5 Cara Memotret Produk UMKM Hanya dengan HP',
                'slug' => '5-cara-memotret-produk-umkm-hanya-dengan-hp',
                'topic' => 'Fotografi',
                'excerpt' => 'Tidak perlu kamera mahal. Dengan cahaya jendela dan latar sederhana, foto produkmu bisa terlihat profesional dan menjual.',
                'cover' => '/images/idea-photography.svg',
                'author_name' => 'Nadia Prameswari',
                'author_role' => 'Fotografer produk',
                'read_minutes' => 6,
                'likes' => 248,
                'is_featured' => true,
                'published_at' => '2026-11-28 09:00:00',
                'content' => "Foto produk adalah etalase pertama yang dilihat calon pembeli. Kabar baiknya, kamu tidak perlu kamera mahal untuk membuat foto yang meyakinkan. Ponsel yang kamu pakai sehari-hari sudah cukup, asalkan tahu cara memanfaatkan cahaya dan komposisi.\n\nPertama, carilah cahaya alami. Letakkan produk di dekat jendela pada pagi atau sore hari, lalu matikan lampu ruangan yang berwarna kuning. Cahaya jendela yang lembut membuat warna produk terlihat jujur dan detail teksturnya lebih terasa. Hindari sinar matahari langsung karena akan membuat bayangan keras dan warna terlalu kontras.\n\nKedua, pilih latar yang tidak mengalihkan perhatian. Kertas putih, kain linen, atau meja kayu sudah lebih dari cukup. Pastikan tidak ada barang lain yang masuk ke bingkai. Untuk produk kecil seperti aksesoris, gunakan mode portrait di ponsel agar latar belakang blur secara alami.\n\nKetiga, ambil foto dari beberapa sudut. Minimal sediakan satu foto depan, satu foto detail, satu foto saat produk dipakai atau dipegang, dan satu foto ukuran sebagai pembanding. Pembeli online tidak bisa menyentuh produk, jadi foto dari banyak sudut membantu mereka membayangkan bentuk dan skalanya.\n\nKeempat, jaga kebersihan gambar. Lap lensa ponsel sebelum memotret, rapikan label, dan hilangkan debu dari permukaan produk. Detail kecil seperti ini sering menjadi pembeda antara toko yang terlihat amatir dan toko yang dipercaya.\n\nTerakhir, lakukan penyuntingan ringan. Naikkan sedikit kecerahan dan ketajaman, tapi jangan berlebihan sampai warna produk berubah. Pembeli yang menerima barang tidak sesuai foto akan kecewa, dan ulasan buruk lebih mahal daripada sesi foto yang rapi.\n\nMulailah dari satu produk favoritmu hari ini. Cukup 30 menit, satu jendela, dan satu lembar kertas putih. Konsistensi foto yang baik akan membuat etalekmu terlihat semakin profesional dari waktu ke waktu.",
            ],
            [
                'title' => 'Kemasan Ramah Lingkungan yang Bikin Produk Naik Kelas',
                'slug' => 'kemasan-ramah-lingkungan-yang-bikin-produk-naik-kelas',
                'topic' => 'Kemasan',
                'excerpt' => 'Kemasan bukan sekadar pelindung produk. Ia adalah pesan pertama tentang nilai yang kamu percaya, termasuk soal lingkungan.',
                'cover' => '/images/idea-packaging.svg',
                'author_name' => 'Raka Wicaksana',
                'author_role' => 'Pendiri Aroma Bumi',
                'read_minutes' => 5,
                'likes' => 184,
                'is_featured' => false,
                'published_at' => '2026-11-20 10:30:00',
                'content' => "Saat pertama kali memulai Aroma Bumi, kami memakai kemasan plastik biasa karena murah dan praktis. Pelanggan tidak protes. Tapi lama-kelamaan, kami sadar ada yang janggal: produk yang kami buat dari bahan alami justru dikemas dengan bahan yang bertahan ratusan tahun di tempat pembuangan akhir.\n\nPerubahan pertama yang kami lakukan sederhana: mengganti kantong plastik dengan kertas daur ulang dan pita kertas. Biayanya naik sekitar 12 persen, tetapi respons pelanggan berubah. Banyak yang mengirim pesan bahwa mereka menyimpan kotaknya karena terlalu cantik untuk dibuang.\n\nKunci kemasan yang baik bukan sekadar bahan yang ramah lingkungan. Ia harus melindungi produk, mudah dibuka, dan memberi informasi yang jelas. Kami mencetak nama produk, bahan, cara pakai, dan tanggal produksi langsung di kertas, tanpa lapisan laminasi yang membuatnya sulit didaur ulang.\n\nUntuk produk makanan, kami beralih ke botol kaca yang bisa dikembalikan. Pelanggan yang mengembalikan tiga botol kosong mendapat potongan harga untuk pembelian berikutnya. Program kecil ini mengurangi limbah sekaligus membuat pelanggan datang kembali.\n\nTentu ada tantangan. Kertas lebih mudah basah, kaca lebih berat, dan biaya pengiriman naik. Kami mengatasinya dengan memilih ukuran kemasan yang pas, mengurangi ruang kosong, dan bekerja sama dengan kurir lokal untuk pengiriman di dalam kota.\n\nMulailah dari satu perubahan yang paling mudah. Ganti stiker plastik dengan stiker kertas, atau hilangkan satu lapisan kemasan yang sebenarnya tidak perlu. Ceritakan perubahan itu kepada pelanggan. Mereka menghargai usaha kecil yang konsisten, bukan yang sempurna.",
            ],
            [
                'title' => 'Dari Dapur Bu Tini ke Meja Ribuan Orang',
                'slug' => 'dari-dapur-bu-tini-ke-meja-ribuan-orang',
                'topic' => 'Cerita',
                'excerpt' => 'Enam tahun lalu, Bu Tini hanya menjual sambal kepada tetangga. Hari ini, botolnya dikirim ke hampir seluruh Indonesia.',
                'cover' => '/images/idea-story.svg',
                'author_name' => 'Tini Rahayu',
                'author_role' => 'Pemilik Sambal Bu Tini',
                'read_minutes' => 7,
                'likes' => 312,
                'is_featured' => false,
                'published_at' => '2026-11-14 08:15:00',
                'content' => "Semuanya dimulai dari satu permintaan tetangga. Waktu itu saya membuat sambal bawang untuk makan keluarga, dan tetangga yang kebetulan mampir mencicipinya. Ia minta dibuatkan satu botol. Lalu tetangga yang lain ikut memesan. Dalam sebulan, dapur rumah saya sudah tidak cukup.\n\nSaya tidak punya latar belakang bisnis. Yang saya tahu hanya resep ibu dan keinginan untuk membuat sambal yang jujur: cabai segar, bawang putih, dan minyak kelapa. Tidak ada pengawet. Saya menolak menambah bahan kimia meskipun ada yang menyarankan agar produk tahan lebih lama.\n\nTahun kedua, pesanan mulai datang dari luar kota. Saya belajar mengemas botol dengan bubble wrap, mengurus izin produksi, dan mencatat setiap pesanan di buku tulis. Banyak yang gagal. Pernah satu kiriman pecah di jalan, dan saya mengganti seluruh pesanan dengan uang tabungan.\n\nTitik baliknya terjadi ketika seorang pelanggan memposting sambal saya di media sosial. Unggahannya dibagikan ribuan kali. Dalam seminggu, pesanan melonjak dari 40 botol menjadi 600 botol. Saya merekrut enam ibu rumah tangga di kampung untuk membantu memasak dan mengemas.\n\nHari ini kami masih memasak dalam batch kecil, meskipun permintaan lebih besar. Kami percaya rasa tidak boleh dikorbankan untuk kecepatan. Setiap batch dicicipi sebelum dikirim, dan setiap botol diberi label tanggal produksi.\n\nBagi teman-teman yang baru mulai, pesan saya sederhana: jangan menunggu dapur besar atau modal besar. Mulailah dari produk yang benar-benar kamu percaya, dengarkan pelanggan, dan jangan takut mengganti cara kerja ketika ada yang tidak berhasil. Perjalanan ini bukan tentang menjadi besar dengan cepat, tapi tentang bertahan dengan jujur.",
            ],
            [
                'title' => 'Cara Menghitung Harga Jual Tanpa Takut Rugi',
                'slug' => 'cara-menghitung-harga-jual-tanpa-takut-rugi',
                'topic' => 'Bisnis',
                'excerpt' => 'Banyak UMKM menjual produk bagus dengan harga terlalu murah. Ini rumus sederhana untuk menghitung harga yang adil bagi kamu dan pembeli.',
                'cover' => '/images/idea-pricing.svg',
                'author_name' => 'Alya Kusuma',
                'author_role' => 'Konsultan UMKM',
                'read_minutes' => 8,
                'likes' => 196,
                'is_featured' => false,
                'published_at' => '2026-11-06 13:00:00',
                'content' => "Menentukan harga sering terasa seperti menebak-nebak. Takut kemahalan sehingga tidak ada yang membeli, tapi juga takut terlalu murah sehingga usaha tidak berkembang. Padahal, ada cara yang lebih tenang: hitung dulu, baru tentukan harga.\n\nLangkah pertama adalah menghitung biaya bahan baku per unit. Jangan hanya menghitung bahan utama. Sertakan kemasan, label, stiker, dan bahan pendukung seperti minyak atau bumbu. Jika kamu memproduksi 20 unit dari satu resep, bagi total biaya bahan dengan 20 untuk mendapatkan biaya bahan per unit.\n\nLangkah kedua adalah menghitung biaya tenaga kerja. Ini bagian yang paling sering dilupakan, terutama jika kamu mengerjakan semuanya sendiri. Beri nilai pada waktumu. Jika kamu bekerja empat jam untuk 20 unit dan menganggap upahmu Rp30.000 per jam, maka biaya tenaga kerja per unit adalah Rp6.000.\n\nLangkah ketiga, tambahkan biaya operasional. Listrik, gas, internet, penyusutan alat, dan biaya pengiriman sampel adalah bagian dari usaha. Cara mudahnya, hitung total biaya operasional sebulan, lalu bagi dengan perkiraan jumlah unit yang terjual.\n\nSetelah tiga komponen itu dijumlah, kamu mendapatkan harga pokok produksi. Dari sini, tentukan margin. Untuk produk makanan rumahan, margin 30 sampai 50 persen sudah umum. Untuk produk kriya yang membutuhkan keterampilan khusus, margin bisa lebih tinggi karena nilai karyanya berbeda.\n\nJangan lupa membandingkan dengan pasar. Lihat lima produk serupa, catat harganya, dan pahami apa yang membuat produkmu berbeda. Harga bukan hanya angka; ia bercerita tentang bahan, proses, dan nilai yang kamu tawarkan.\n\nTerakhir, evaluasi setiap tiga bulan. Harga bahan berubah, biaya kirim berubah, dan kapasitas produksimu juga berubah. Usaha yang sehat bukan yang harganya paling murah, tapi yang bisa terus berjalan dan memberi penghasilan layak bagi orang-orang di dalamnya.",
            ],
            [
                'title' => 'Strategi Konten Instagram untuk UMKM yang Baru Mulai',
                'slug' => 'strategi-konten-instagram-untuk-umkm-yang-baru-mulai',
                'topic' => 'Pemasaran',
                'excerpt' => 'Tidak perlu posting setiap hari. Yang penting, setiap konten punya tujuan dan konsisten dengan cerita brand-mu.',
                'cover' => '/images/idea-instagram.svg',
                'author_name' => 'Dimas Anggara',
                'author_role' => 'Content strategist',
                'read_minutes' => 6,
                'likes' => 271,
                'is_featured' => false,
                'published_at' => '2026-10-29 09:45:00',
                'content' => "Banyak pemilik UMKM merasa harus posting setiap hari agar media sosialnya ramai. Akibatnya, konten dibuat terburu-buru, kualitasnya turun, dan pemilik usaha kelelahan. Padahal, akun yang tumbuh biasanya bukan yang paling sering posting, melainkan yang paling jelas bercerita.\n\nMulailah dengan menentukan tiga pilar konten. Contohnya: produk, proses, dan orang di baliknya. Pilar produk memperlihatkan apa yang kamu jual. Pilar proses menunjukkan bagaimana produk dibuat. Pilar orang menampilkan siapa yang bekerja di dalamnya. Tiga pilar ini cukup untuk membuat akun terasa hidup tanpa harus bingung setiap hari.\n\nSelanjutnya, buat format yang bisa diulang. Misalnya setiap Senin membagikan tips singkat, setiap Rabu menampilkan proses produksi, dan setiap Jumat menjawab pertanyaan pelanggan. Format berulang membuatmu lebih cepat bekerja dan membuat audiens tahu apa yang bisa mereka harapkan.\n\nGunakan foto dan video yang jujur. Video pendek berdurasi 15 sampai 30 detik tentang proses menganyam, menuang lilin, atau memanggang kopi sering lebih menarik daripada foto produk yang terlalu rapi. Orang ingin melihat hal yang nyata.\n\nJangan lupa menulis caption yang mengajak interaksi. Ajukan pertanyaan sederhana, minta pendapat, atau bagikan pilihan. Contohnya: warna apa yang paling kamu suka? Atau, kamu tim pedas atau tidak? Interaksi kecil seperti ini membantu jangkauan dan membangun kedekatan.\n\nTerakhir, ukur dan ulangi. Lihat konten mana yang paling banyak disimpan dan dibagikan, bukan hanya yang paling banyak disukai. Simpan dan bagikan adalah sinyal bahwa kontenmu benar-benar bermanfaat. Ulangi format itu, lalu kembangkan perlahan.\n\nKonsistensi lebih penting daripada kesempurnaan. Lebih baik posting dua kali seminggu dengan cerita yang jelas selama enam bulan, daripada posting setiap hari selama dua pekan lalu berhenti. Bangun ritme yang bisa kamu pertahankan.",
            ],
            [
                'title' => 'Tenun yang Bercerita: Menjaga Warna dari Generasi ke Generasi',
                'slug' => 'tenun-yang-bercerita-menjaga-warna-dari-generasi-ke-generasi',
                'topic' => 'Kriya',
                'excerpt' => 'Di balik selembar tenun Sumba, ada perempuan-perempuan yang merawat pengetahuan tentang warna, motif, dan kesabaran.',
                'cover' => '/images/idea-weaving.svg',
                'author_name' => 'Maria Bunga',
                'author_role' => 'Penulis lepas',
                'read_minutes' => 9,
                'likes' => 158,
                'is_featured' => false,
                'published_at' => '2026-10-21 07:30:00',
                'content' => "Pagi di Waingapu dimulai dengan suara alat tenun yang berirama. Di halaman belakang rumah, Rambu Mariana duduk di depan benang-benang katun yang sudah dicelup indigo. Ia menenun selembar kain berukuran dua meter, dan pekerjaan itu akan memakan waktu hampir enam pekan.\n\nTenun bukan pekerjaan cepat. Benang harus dipintal, dicelup berulang kali, dikeringkan, lalu diikat sesuai motif sebelum ditenun. Setiap tahap punya pengetahuan sendiri yang diwariskan dari ibu ke anak, bukan dari buku panduan.\n\nWarna indigo berasal dari daun tarum yang difermentasi. Prosesnya tidak selalu berhasil. Cuaca, suhu air, dan usia daun memengaruhi hasil akhir. Rambu menyebutnya sebagai warna yang hidup: ia berubah perlahan seiring pemakaian, seperti kain yang ikut menua bersama pemiliknya.\n\nMotif pada tenun Sumba bukan sekadar hiasan. Ada motif yang berkaitan dengan keberanian, ada yang tentang kesuburan, dan ada yang menandai kedudukan dalam adat. Namun Rambu tidak ingin motifnya hanya dilihat sebagai simbol kuno. Ia senang ketika anak muda memakainya dengan cara baru: sebagai jaket, tas, atau selendang untuk kerja.\n\nTantangan terbesar bukan menenun, tapi memastikan penenun mendapat harga yang adil. Satu lembar kain bisa memakan waktu enam pekan, dan jika harganya terlalu murah, pengetahuan ini perlahan akan hilang karena generasi muda memilih pekerjaan lain.\n\nDi sinilah kolaborasi penting. Ketika konsumen tahu siapa yang menenun, berapa lama prosesnya, dan apa makna motifnya, mereka bersedia membayar lebih. Cerita bukan sekadar alat pemasaran; ia adalah bentuk penghargaan.\n\nMembeli tenun bukan hanya membawa pulang kain. Kamu membawa pulang waktu, kesabaran, dan pengetahuan yang dirawat oleh perempuan-perempuan di Sumba. Itu sebabnya setiap lembar tenun layak diperlakukan sebagai benda yang hidup.",
            ],
            [
                'title' => 'Panduan Sertifikat Halal untuk Produk Rumahan',
                'slug' => 'panduan-sertifikat-halal-untuk-produk-rumahan',
                'topic' => 'Legal',
                'excerpt' => 'Sertifikat halal membuka pintu ke pasar yang lebih luas. Prosesnya tidak seseram yang dibayangkan, asalkan disiapkan sejak awal.',
                'cover' => '/images/idea-pricing.svg',
                'author_name' => 'Fajar Hidayat',
                'author_role' => 'Pendamping UMKM',
                'read_minutes' => 7,
                'likes' => 142,
                'is_featured' => false,
                'published_at' => '2026-10-12 11:20:00',
                'content' => "Bagi UMKM makanan dan kosmetik, sertifikat halal sering dianggap urusan besar yang hanya bisa diurus perusahaan besar. Kenyataannya, sejak sistem sertifikasi halal terintegrasi, pelaku usaha rumahan bisa mengajukan sertifikat dengan biaya yang lebih terjangkau.\n\nLangkah pertama adalah memastikan seluruh bahan yang digunakan jelas asalnya. Simpan faktur pembelian bahan, catat nama pemasok, dan pastikan bahan yang dipakai memiliki sertifikat halal atau termasuk bahan yang tidak diragukan. Jika memakai bahan olahan dari pemasok kecil, tanyakan komposisinya secara tertulis.\n\nLangkah kedua adalah memisahkan alat dan area produksi dari bahan yang tidak halal. Untuk usaha rumahan, ini bisa dilakukan dengan jadwal produksi yang jelas, alat khusus, dan catatan pembersihan. Yang penting bukan kemewahan ruang, melainkan konsistensi dan bukti bahwa prosesnya terkendali.\n\nLangkah ketiga adalah menyiapkan dokumen usaha. Minimal ada identitas pemilik, daftar produk, daftar bahan, alur produksi, dan foto tempat produksi. Jika kamu belum punya izin usaha, urus izin dasar terlebih dahulu karena biasanya menjadi syarat pengajuan.\n\nLangkah keempat, ajukan permohonan melalui sistem resmi dan ikuti pendampingan. Proses audit biasanya berfokus pada bahan, proses, dan kebersihan. Jangan sungkan bertanya kepada pendamping jika ada dokumen yang belum jelas.\n\nSetelah sertifikat terbit, jangan lupa mencantumkan logo halal pada kemasan sesuai ketentuan. Perbarui dokumen secara berkala dan simpan catatan produksi dengan rapi. Sertifikat bukan tujuan akhir, melainkan pengakuan bahwa sistem mutu kamu berjalan.\n\nMulailah dari kerapian catatan hari ini. Bahan apa yang dipakai, dari mana asalnya, dan siapa yang memproduksi. Ketika catatan sudah rapi, mengurus sertifikat halal akan terasa jauh lebih ringan.",
            ],
            [
                'title' => 'Kado Lokal: Ide Kolaborasi Antar-UMKM yang Menarik',
                'slug' => 'kado-lokal-ide-kolaborasi-antar-umkm-yang-menarik',
                'topic' => 'Komunitas',
                'excerpt' => 'Menggabungkan produk dari beberapa UMKM dalam satu paket kado bisa membuka pasar baru tanpa harus menambah modal besar.',
                'cover' => '/images/idea-story.svg',
                'author_name' => 'Sekar Ayu',
                'author_role' => 'Kurator UMKM Kreatif',
                'read_minutes' => 5,
                'likes' => 205,
                'is_featured' => false,
                'published_at' => '2026-10-03 10:00:00',
                'content' => "Ide paket kado lokal muncul dari percakapan sederhana di sebuah bazar. Seorang pembeli ingin membeli kopi, lilin, dan camilan sekaligus untuk hadiah, tetapi harus berkeliling ke tiga stan berbeda. Kami berpikir: kenapa tidak digabung saja?\n\nKolaborasi tidak harus rumit. Mulailah dengan dua atau tiga UMKM yang produknya saling melengkapi dan segmen harganya tidak jauh berbeda. Contohnya kopi, cangkir keramik, dan gula aren. Ketiganya bisa menjadi paket sarapan pagi yang utuh.\n\nTentukan pembagian peran sejak awal. Siapa yang mengumpulkan produk, siapa yang mengemas, siapa yang mengurus pengiriman, dan bagaimana keuntungan dibagi. Tulis kesepakatan sederhana, termasuk risiko jika ada produk yang rusak atau terlambat. Kejelasan di awal mencegah salah paham di kemudian hari.\n\nKemasan adalah kesempatan untuk bercerita. Sertakan kartu kecil yang menjelaskan asal setiap produk, nama pembuatnya, dan alasan produk itu dipilih. Pembeli kado biasanya menghargai cerita, karena mereka ingin memberikan hadiah yang punya makna.\n\nHarga paket sebaiknya lebih menarik daripada membeli satuan, tetapi tetap adil bagi setiap UMKM. Jangan menekan harga produk mitra hanya agar paket terlihat murah. Kolaborasi yang sehat membuat semua pihak tumbuh.\n\nSetelah paket berjalan, dokumentasikan prosesnya. Foto saat produk dikemas, catat jumlah pesanan, dan kumpulkan masukan pembeli. Dokumentasi ini akan memudahkanmu mengulang kolaborasi, bahkan mengajak lebih banyak UMKM.\n\nKolaborasi bukan sekadar menambah isi paket. Ia membangun jaringan, berbagi audiens, dan mengingatkan bahwa UMKM tidak harus bersaing sendirian. Kadang, cara tercepat untuk tumbuh adalah bergandengan tangan.",
            ],
        ];

        foreach ($ideas as $idea) {
            Idea::query()->updateOrCreate(['slug' => $idea['slug']], $idea);
        }
    }
}
