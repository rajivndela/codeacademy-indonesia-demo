<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use RuntimeException;

class CurriculumFinalExamSeeder extends Seeder
{
    /**
     * Each concept produces a definition question and an applied scenario question.
     *
     * @var array<string, array<int, array{0: string, 1: string, 2: string}>>
     */
    private const BANKS = [
        'artificial-intelligence' => [
            ['Pembelajaran terawasi', 'Model belajar dari contoh yang memiliki label target.', 'Memiliki ribuan foto yang sudah diberi label kucing atau bukan kucing dan ingin melatih pengklasifikasi.'],
            ['Pembelajaran tak terawasi', 'Algoritma mencari struktur atau kelompok tanpa label target yang disediakan.', 'Ingin mengelompokkan pelanggan berdasarkan pola transaksi tanpa kategori pelanggan yang telah ditentukan.'],
            ['Pemisahan data', 'Data pelatihan, validasi, dan pengujian dipisahkan untuk mengukur generalisasi secara jujur.', 'Ingin menguji model pada contoh yang tidak digunakan untuk melatih parameter model.'],
            ['Overfitting', 'Model menghafal detail data pelatihan sehingga kinerjanya menurun pada data baru.', 'Model mendapat akurasi pelatihan sangat tinggi tetapi banyak salah pada data validasi.'],
            ['Fitur', 'Fitur adalah masukan terukur yang digunakan model untuk membuat prediksi.', 'Memprediksi harga rumah menggunakan luas bangunan, lokasi, dan jumlah kamar sebagai masukan.'],
            ['Label', 'Label adalah nilai target yang ingin diprediksi pada pembelajaran terawasi.', 'Melatih model untuk memperkirakan kategori risiko yang sudah dicatat pada setiap contoh historis.'],
            ['Evaluasi model', 'Metrik evaluasi mengukur kualitas prediksi pada data yang tidak dipakai untuk pelatihan.', 'Membandingkan precision dan recall karena positif palsu maupun negatif palsu sama-sama penting.'],
            ['Jaringan saraf', 'Jaringan saraf menggabungkan lapisan unit komputasi yang mempelajari representasi dari data.', 'Membangun model untuk mengenali pola visual kompleks dengan beberapa lapisan transformasi.'],
            ['Inferensi', 'Inferensi adalah penggunaan model yang sudah dilatih untuk menghasilkan prediksi dari masukan baru.', 'Aplikasi mengirim satu teks baru ke model terlatih lalu menampilkan skor klasifikasinya.'],
            ['AI generatif', 'Model generatif menghasilkan konten baru berdasarkan pola yang dipelajari dari data.', 'Membuat draf ringkasan teks dari dokumen yang diberikan pengguna.'],
        ],
        'bootstrap-5' => [
            ['Container', 'Container memberi lebar konten yang terpusat dan menyesuaikan batas maksimum pada breakpoint.', 'Konten dashboard perlu tetap berada di tengah dan tidak melebar tanpa batas pada layar besar.'],
            ['Grid responsif', 'Grid Bootstrap menyusun kolom di dalam baris dan dapat berubah menurut breakpoint.', 'Kartu harus tampil satu kolom di ponsel dan tiga kolom pada layar lebar.'],
            ['Breakpoint', 'Breakpoint menentukan lebar layar ketika aturan layout responsif mulai berlaku.', 'Tata letak perlu berpindah menjadi dua kolom mulai dari ukuran tablet tertentu.'],
            ['Utility spacing', 'Kelas spacing mengatur margin atau padding menggunakan skala jarak Bootstrap.', 'Memberi jarak konsisten antar kartu tanpa menulis aturan CSS khusus untuk setiap elemen.'],
            ['Form control', 'Kelas form Bootstrap menyelaraskan tampilan input, select, dan textarea.', 'Kolom email dan kata sandi perlu memiliki tinggi serta gaya visual yang seragam.'],
            ['Komponen modal', 'Modal menampilkan dialog di atas halaman dan memerlukan JavaScript Bootstrap untuk perilaku interaktif.', 'Form konfirmasi harus muncul sebagai dialog dan dapat ditutup dengan tombol atau Escape.'],
            ['Navbar collapse', 'Navbar collapse menyembunyikan atau menampilkan navigasi pada breakpoint dan memakai plugin JavaScript.', 'Menu navigasi harus dapat dibuka dan ditutup pada layar ponsel.'],
            ['Button variant', 'Kelas variant memberi gaya tombol semantik seperti primary, success, atau danger.', 'Aksi penghapusan perlu dibedakan secara visual dari aksi penyimpanan.'],
            ['Responsive image', 'Kelas img-fluid membuat gambar mengikuti lebar wadah sambil mempertahankan rasio aspek.', 'Thumbnail tidak boleh meluap dari kartu pada layar sempit.'],
            ['Sass customization', 'Variabel Sass dapat diubah sebelum stylesheet Bootstrap dikompilasi untuk menyesuaikan tema.', 'Warna utama merek perlu diterapkan konsisten pada komponen Bootstrap hasil build.'],
        ],
        'cloud-devops' => [
            ['DNS', 'DNS menerjemahkan nama domain menjadi alamat layanan jaringan seperti alamat IP.', 'Domain aplikasi perlu diarahkan ke alamat server yang diberikan penyedia hosting.'],
            ['Web server reverse proxy', 'Reverse proxy menerima permintaan klien lalu meneruskannya ke aplikasi di belakangnya.', 'Nginx melayani HTTPS dan meneruskan permintaan dinamis ke aplikasi Laravel.'],
            ['Environment variable', 'Environment variable menyimpan konfigurasi runtime di luar source code.', 'Kredensial database perlu tersedia saat deploy tanpa disimpan di repository.'],
            ['Container image', 'Container image mengemas aplikasi dan dependensi sebagai artefak yang dapat dijalankan konsisten.', 'Tim ingin menjalankan versi aplikasi yang sama pada laptop, CI, dan server produksi.'],
            ['CI/CD', 'Pipeline CI/CD mengotomatiskan pemeriksaan dan pengiriman perubahan melalui tahapan yang dapat diulang.', 'Setiap pull request harus menjalankan test sebelum perubahan dapat dirilis.'],
            ['TLS certificate', 'Sertifikat TLS memungkinkan koneksi HTTPS terenkripsi dan mengautentikasi nama domain.', 'Browser harus menampilkan koneksi aman ketika pengguna mengakses situs melalui HTTPS.'],
            ['Least privilege', 'Least privilege memberi akun atau proses hanya izin minimum yang dibutuhkan.', 'Proses aplikasi hanya memerlukan akses baca ke direktori tertentu dan tidak perlu hak administrator.'],
            ['Monitoring', 'Monitoring mengumpulkan metrik dan status layanan untuk mendeteksi gangguan atau tren.', 'Tim perlu mengetahui lonjakan error dan penggunaan memori sebelum layanan berhenti.'],
            ['Backup teruji', 'Backup adalah salinan data yang dapat dipulihkan; uji restore membuktikan salinan itu dapat digunakan.', 'Database penting dicadangkan dan tim perlu memastikan pemulihan benar-benar berhasil.'],
            ['Horizontal scaling', 'Horizontal scaling menambah instance layanan untuk membagi beban permintaan.', 'Lonjakan permintaan perlu ditangani dengan menambah beberapa instance aplikasi di belakang load balancer.'],
        ],
        'cybersecurity' => [
            ['CIA triad', 'Confidentiality, integrity, dan availability adalah tiga sasaran dasar keamanan informasi.', 'Tim menilai apakah data hanya diakses pihak berwenang, tetap akurat, dan tersedia saat dibutuhkan.'],
            ['Password hashing', 'Password disimpan sebagai hash adaptif satu arah, bukan teks asli atau enkripsi yang dapat dibalik.', 'Database akun bocor dan sistem perlu mencegah password pengguna langsung terbaca.'],
            ['Multi-factor authentication', 'MFA meminta bukti dari lebih dari satu kategori faktor autentikasi.', 'Akun administrator harus tetap terlindungi meskipun kata sandinya diketahui pihak lain.'],
            ['Least privilege', 'Hak akses minimum membatasi dampak jika akun atau komponen disalahgunakan.', 'Akun pelaporan hanya perlu membaca data dan tidak boleh menghapus catatan.'],
            ['Parameterized query', 'Parameterized query memisahkan nilai masukan dari struktur perintah SQL.', 'Form pencarian menerima teks pengguna dan hasilnya harus dicari tanpa menyusun SQL dari konkatenasi string.'],
            ['Output encoding', 'Output encoding menampilkan data tidak tepercaya sebagai teks, bukan sebagai markup atau skrip aktif.', 'Komentar pengguna ditampilkan pada halaman dan karakter markup harus diperlakukan sebagai data.'],
            ['CSRF protection', 'Token CSRF membantu memastikan permintaan perubahan berasal dari formulir aplikasi yang sah.', 'Aksi transfer atau perubahan profil harus menolak permintaan lintas situs tanpa token valid.'],
            ['Secure cookie', 'Cookie sesi sebaiknya memakai atribut Secure, HttpOnly, dan SameSite sesuai kebutuhan.', 'Token sesi tidak boleh dapat dibaca JavaScript dan hanya dikirim melalui HTTPS.'],
            ['Rate limiting', 'Rate limiting membatasi laju permintaan untuk mengurangi penyalahgunaan dan beban layanan.', 'Endpoint login menerima percobaan berulang dari alamat yang sama dalam waktu singkat.'],
            ['Audit log', 'Audit log mencatat tindakan penting beserta aktor dan waktu untuk membantu penelusuran.', 'Perubahan role administrator harus dapat diketahui siapa yang melakukan dan kapan.'],
        ],
        'data-science' => [
            ['DataFrame', 'DataFrame menyimpan data berbentuk tabel dengan baris observasi dan kolom variabel.', 'Dataset penjualan perlu difilter berdasarkan kolom tanggal dan total transaksi.'],
            ['Data cleaning', 'Data cleaning memperbaiki atau menandai nilai hilang, duplikat, dan format yang tidak konsisten.', 'Kolom tanggal memiliki beberapa format dan sebagian baris berulang.'],
            ['Median', 'Median adalah nilai tengah setelah data diurutkan dan lebih tahan terhadap pencilan daripada rata-rata.', 'Nilai pendapatan memiliki beberapa pencilan ekstrem dan ringkasan pusat yang robust dibutuhkan.'],
            ['Exploratory data analysis', 'EDA menggunakan ringkasan dan visualisasi untuk memahami distribusi serta kualitas data sebelum pemodelan.', 'Analis ingin memeriksa pola musiman dan nilai tidak wajar sebelum memilih model.'],
            ['Korelasi', 'Korelasi mengukur keterkaitan statistik dan tidak dengan sendirinya membuktikan sebab-akibat.', 'Dua metrik naik bersama, tetapi belum ada rancangan eksperimen yang menunjukkan hubungan kausal.'],
            ['Train-test split', 'Train-test split memisahkan data untuk pelatihan dan evaluasi akhir yang tidak bocor.', 'Model prediksi harus dinilai pada rekaman yang tidak dipakai untuk memilih parameter.'],
            ['Data leakage', 'Data leakage terjadi ketika informasi yang tidak tersedia saat prediksi masuk ke proses pelatihan atau evaluasi.', 'Fitur berisi hasil kejadian masa depan yang ikut digunakan untuk memprediksi kejadian tersebut.'],
            ['Visualisasi distribusi', 'Histogram memperlihatkan frekuensi nilai numerik dalam rentang atau bin.', 'Analis perlu melihat bentuk sebaran umur dan kemungkinan kemencengan distribusinya.'],
            ['Confusion matrix', 'Confusion matrix merangkum prediksi benar dan salah untuk setiap kelas.', 'Tim perlu melihat jumlah false positive dan false negative dari model klasifikasi.'],
            ['Reproducibility', 'Reproducibility membutuhkan data, kode, dan konfigurasi yang tercatat agar analisis dapat diulang.', 'Rekan kerja harus dapat menjalankan ulang notebook dan memperoleh hasil yang dapat dibandingkan.'],
        ],
        'git-dan-github' => [
            ['Working tree', 'Working tree adalah berkas proyek saat ini, termasuk perubahan yang belum dikomit.', 'Developer ingin melihat file yang berubah sebelum memasukkannya ke staging area.'],
            ['Staging area', 'Staging area memilih perubahan yang akan dimasukkan ke commit berikutnya.', 'Hanya perbaikan validasi yang perlu dikomit sementara perubahan dokumentasi belum siap.'],
            ['Commit', 'Commit menyimpan snapshot perubahan beserta pesan dan metadata pada riwayat repository.', 'Developer ingin membuat titik riwayat lokal yang menjelaskan perubahan kecil dan teruji.'],
            ['Branch', 'Branch adalah referensi bergerak ke commit yang memungkinkan pekerjaan terisolasi dari jalur utama.', 'Fitur baru perlu dikembangkan tanpa mengubah branch rilis yang sedang stabil.'],
            ['Merge conflict', 'Merge conflict muncul ketika Git tidak dapat menggabungkan perubahan yang bertumpang tindih secara otomatis.', 'Dua branch mengubah baris yang sama dan developer harus memilih hasil gabungan yang benar.'],
            ['Remote tracking', 'Remote tracking branch merekam keadaan branch pada remote terakhir kali disinkronkan.', 'Developer ingin memeriksa commit baru pada origin sebelum memperbarui branch lokal.'],
            ['Fetch', 'Fetch mengambil objek dan referensi terbaru dari remote tanpa menggabungkannya ke branch kerja.', 'Developer ingin memeriksa perubahan kolega sebelum memutuskan kapan mengintegrasikannya.'],
            ['Pull request', 'Pull request mengajukan perubahan untuk ditinjau dan digabungkan ke branch tujuan.', 'Tim memerlukan diskusi, review, dan pemeriksaan otomatis sebelum perubahan masuk ke main.'],
            ['.gitignore', '.gitignore memberi tahu Git pola berkas yang tidak perlu dilacak pada repository.', 'Berkas cache dan konfigurasi rahasia lokal tidak boleh masuk ke commit.'],
            ['Revert', 'Revert membuat commit baru yang membalik perubahan commit sebelumnya tanpa menghapus sejarah.', 'Perubahan yang sudah dibagikan perlu dibatalkan dengan tetap menjaga jejak audit.'],
        ],
        'mobile-development' => [
            ['Widget tree', 'Widget tree menyusun antarmuka Flutter sebagai hierarki widget yang dapat dikomposisi.', 'Halaman Flutter berisi scaffold, bar navigasi, daftar item, dan kartu yang saling bertingkat.'],
            ['StatelessWidget', 'StatelessWidget menggambarkan UI yang tidak menyimpan state lokal yang berubah selama siklus hidupnya.', 'Komponen judul hanya menerima teks melalui constructor dan tidak mengelola perubahan sendiri.'],
            ['StatefulWidget', 'StatefulWidget digunakan ketika tampilan bergantung pada state yang dapat berubah.', 'Tombol penghitung perlu memperbarui angka yang tampak setelah ditekan.'],
            ['setState', 'setState memberi tahu Flutter bahwa state lokal berubah dan widget perlu dibangun ulang.', 'Nilai checkbox berubah dan komponen harus menggambar ulang keadaan terbaru.'],
            ['Navigator', 'Navigator mengelola tumpukan route untuk berpindah dan kembali antarhalaman.', 'Aplikasi membuka halaman detail dari daftar dan tombol kembali harus kembali ke daftar.'],
            ['Future', 'Future merepresentasikan hasil operasi asynchronous yang tersedia kemudian.', 'Aplikasi menunggu respons jaringan sebelum menampilkan detail profil.'],
            ['JSON serialization', 'Serialisasi JSON mengubah objek data ke/dari struktur JSON untuk pertukaran data.', 'Respons API perlu dipetakan menjadi objek Dart yang dapat dipakai pada UI.'],
            ['Local persistence', 'Penyimpanan lokal menyimpan data pada perangkat agar dapat dibaca kembali antar sesi.', 'Preferensi tema pengguna perlu tetap tersimpan setelah aplikasi ditutup.'],
            ['Responsive layout', 'Layout responsif menyesuaikan susunan komponen terhadap ukuran dan orientasi layar.', 'Halaman harus dapat dipakai pada ponsel kecil maupun tablet dalam orientasi lanskap.'],
            ['Widget test', 'Widget test menguji perilaku dan tampilan widget dalam lingkungan test Flutter.', 'Tim ingin memastikan menekan tombol mengubah label tanpa menjalankan aplikasi pada perangkat fisik.'],
        ],
        'nodejs' => [
            ['Event loop', 'Event loop mengatur callback dan operasi asynchronous agar proses Node.js dapat menangani banyak I/O.', 'Server perlu menunggu operasi file tanpa menghentikan pemrosesan permintaan lain.'],
            ['CommonJS module', 'CommonJS memakai require dan module.exports untuk memuat serta mengekspor modul.', 'Proyek Node lama menggunakan require untuk memakai fungsi dari berkas lain.'],
            ['ES module', 'ES module memakai sintaks import dan export untuk menyusun modul JavaScript.', 'Aplikasi ingin berbagi fungsi dengan deklarasi import/export pada runtime yang dikonfigurasi untuk ESM.'],
            ['npm package', 'npm mengelola paket proyek dan mencatat dependensi serta skrip pada package.json.', 'Tim perlu memasang pustaka Express dengan versi yang dapat direproduksi.'],
            ['HTTP server', 'HTTP server menerima permintaan dan mengirim respons melalui protokol HTTP.', 'Aplikasi Node perlu merespons permintaan GET dengan payload JSON.'],
            ['Express middleware', 'Middleware Express memproses request/response berurutan sebelum handler akhir atau error handler.', 'Semua permintaan API perlu melewati pemeriksaan autentikasi sebelum mencapai route.'],
            ['Route parameter', 'Route parameter menangkap bagian dinamis dari path URL.', 'Endpoint /users/42 perlu mengambil 42 sebagai identitas pengguna yang diminta.'],
            ['Environment configuration', 'Konfigurasi environment memisahkan nilai runtime seperti port dan kredensial dari kode.', 'Port dan URL layanan berbeda antara pengembangan lokal dan produksi.'],
            ['Error middleware', 'Error middleware Express menerima error dan mengubahnya menjadi respons kegagalan yang konsisten.', 'Kesalahan route perlu dicatat di server dan dikirim sebagai respons HTTP yang aman.'],
            ['Non-blocking I/O', 'Non-blocking I/O membiarkan event loop melanjutkan pekerjaan saat operasi I/O menunggu.', 'Aplikasi membaca beberapa berkas secara asynchronous tanpa menahan thread utama.'],
        ],
        'python-programming' => [
            ['Tipe data mutable', 'Objek mutable seperti list dapat diubah setelah dibuat, sedangkan tuple bersifat immutable.', 'Koleksi nilai perlu diperbarui dengan menambah item selama program berjalan.'],
            ['Dictionary', 'Dictionary memetakan kunci hashable ke nilai untuk akses berdasarkan kunci.', 'Data pengguna perlu dicari berdasarkan nama field seperti email atau status.'],
            ['Fungsi', 'Fungsi membungkus operasi bernama yang dapat menerima parameter dan mengembalikan hasil.', 'Validasi alamat perlu dipakai kembali dari beberapa bagian program.'],
            ['Parameter default', 'Nilai default parameter dievaluasi saat fungsi didefinisikan, sehingga objek mutable tidak aman dipakai sebagai default bersama.', 'Fungsi menerima daftar opsional dan setiap pemanggilan harus mulai dengan daftar baru.'],
            ['List comprehension', 'List comprehension membentuk list baru dari iterable dengan ekspresi dan filter ringkas.', 'Dari daftar angka, program hanya perlu membuat kuadrat untuk nilai positif.'],
            ['Exception handling', 'try/except menangani jenis exception yang diketahui tanpa menyembunyikan semua kegagalan.', 'Konversi input angka perlu memberi pesan yang jelas jika pengguna memasukkan teks tidak valid.'],
            ['Context manager', 'Context manager mengelola setup dan cleanup sumber daya secara terjamin melalui blok with.', 'Berkas harus ditutup otomatis meskipun pemrosesan berhenti karena exception.'],
            ['Class', 'Class mendefinisikan struktur dan perilaku objek melalui atribut serta method.', 'Aplikasi perlu merepresentasikan akun dengan data dan operasi yang terkait.'],
            ['Virtual environment', 'Virtual environment mengisolasi paket Python untuk proyek agar dependensi tidak bercampur.', 'Dua proyek membutuhkan versi pustaka berbeda pada komputer pengembang yang sama.'],
            ['Encoding berkas', 'Encoding seperti UTF-8 menentukan cara karakter teks disimpan dan dibaca dari berkas.', 'Berkas teks berisi karakter Indonesia harus dibaca konsisten pada sistem operasi berbeda.'],
        ],
        'react-fundamentals' => [
            ['Komponen', 'Komponen React adalah unit UI yang dapat digunakan kembali dan menghasilkan elemen berdasarkan props serta state.', 'Kartu produk yang sama perlu ditampilkan untuk setiap produk pada katalog.'],
            ['Props', 'Props adalah masukan yang diberikan parent ke child dan diperlakukan sebagai data baca pada child.', 'Komponen tombol harus menampilkan label yang ditentukan oleh komponen pemanggil.'],
            ['State', 'State menyimpan data komponen yang berubah dari waktu ke waktu dan memicu render ulang.', 'Nilai pencarian harus berubah saat pengguna mengetik dan memperbarui daftar hasil.'],
            ['Key pada list', 'Key stabil membantu React mencocokkan elemen daftar antar-render.', 'Daftar tugas dapat ditambah atau dihapus sehingga setiap item memerlukan identitas konsisten.'],
            ['Conditional rendering', 'Conditional rendering memilih elemen yang ditampilkan berdasarkan kondisi data atau state.', 'Pesan kosong hanya muncul ketika daftar hasil pencarian tidak memiliki item.'],
            ['Controlled input', 'Controlled input mengambil nilai dari state React dan memperbaruinya melalui event handler.', 'Form login perlu menyimpan dan memvalidasi nilai email setiap kali pengguna mengetik.'],
            ['useEffect', 'useEffect menyinkronkan komponen dengan sistem eksternal dan memakai dependency untuk mengatur kapan efek berjalan.', 'Komponen mengambil data dari API saat identitas halaman berubah dan perlu membatalkan request lama.'],
            ['Lifting state', 'Lifting state memindahkan state ke parent terdekat yang perlu membagikannya ke beberapa child.', 'Filter dan daftar hasil yang terpisah harus memakai nilai kategori terpilih yang sama.'],
            ['Context', 'Context menyediakan nilai untuk komponen keturunan tanpa meneruskan props melalui setiap tingkat.', 'Tema aplikasi perlu diakses oleh banyak komponen pada cabang UI berbeda.'],
            ['React Router', 'React Router memetakan URL ke tampilan aplikasi sisi klien tanpa memuat ulang seluruh dokumen.', 'Klik tautan detail produk harus mengubah route aplikasi dan mendukung tombol kembali browser.'],
        ],
        'rest-api-development' => [
            ['Resource URI', 'URI API REST umumnya menamai resource dengan kata benda dan hierarki yang jelas.', 'API perlu menyediakan kumpulan pesanan pengguna pada path yang dapat dipahami klien.'],
            ['GET', 'GET meminta representasi resource dan tidak dimaksudkan mengubah state server.', 'Klien ingin membaca detail pesanan tanpa membuat transaksi baru.'],
            ['POST', 'POST biasanya mengirim data untuk membuat resource atau menjalankan pemrosesan yang ditentukan server.', 'Klien mengirim data formulir valid untuk membuat pesanan baru.'],
            ['PUT dan PATCH', 'PUT mengganti representasi resource secara penuh, sedangkan PATCH menerapkan perubahan sebagian.', 'Klien hanya ingin memperbarui alamat pengiriman tanpa mengirim ulang semua field pesanan.'],
            ['Status 201', 'HTTP 201 Created menyatakan resource baru berhasil dibuat.', 'Endpoint pembuatan akun berhasil menyimpan akun dan mengembalikan lokasi resource baru.'],
            ['Status 401 dan 403', '401 menunjukkan autentikasi belum valid, sedangkan 403 menunjukkan identitas tidak memiliki izin.', 'Pengguna sudah masuk tetapi mencoba membaca laporan admin yang bukan kewenangannya.'],
            ['Stateless request', 'Permintaan REST membawa informasi yang dibutuhkan untuk diproses dan server tidak bergantung pada state sesi klien tersembunyi.', 'Beberapa instance API harus dapat menangani request pengguna yang sama di belakang load balancer.'],
            ['Validasi input', 'Validasi memeriksa bentuk dan batas data sebelum data diproses atau disimpan.', 'API harus menolak nilai jumlah negatif dan email dengan format tidak valid.'],
            ['Bearer token', 'Bearer token dikirim pada header Authorization untuk membuktikan akses pemegang token.', 'Klien API mengirim kredensial akses melalui header HTTPS, bukan query string URL.'],
            ['Pagination', 'Pagination membagi koleksi besar menjadi halaman atau jendela hasil yang lebih kecil.', 'Endpoint katalog perlu mengembalikan subset data serta metadata halaman berikutnya.'],
        ],
        'tailwind-css' => [
            ['Utility class', 'Utility class menerapkan satu atau beberapa aturan presentasi kecil langsung pada elemen.', 'Jarak, warna, dan alignment kartu perlu disusun cepat dari kelas yang konsisten.'],
            ['Mobile-first breakpoint', 'Prefix breakpoint Tailwind menerapkan utility mulai dari lebar minimum breakpoint tersebut.', 'Layout dasar satu kolom perlu berubah menjadi dua kolom pada layar lebih lebar.'],
            ['Flexbox utility', 'Utility flex mengaktifkan layout fleksibel untuk mengatur arah, alignment, dan distribusi item.', 'Tombol aksi perlu ditempatkan berjajar dan rata kanan dalam header kartu.'],
            ['Grid utility', 'Utility grid mengatur baris dan kolom dua dimensi untuk susunan konten.', 'Galeri perlu menampilkan tiga kolom dengan jarak seragam pada desktop.'],
            ['Spacing scale', 'Kelas spacing menggunakan skala konfigurasi untuk margin, padding, dan gap yang konsisten.', 'Tiap kartu dalam halaman harus memakai jarak vertikal yang sama tanpa nilai acak.'],
            ['Typography utility', 'Utility typography mengatur ukuran, ketebalan, line height, dan alignment teks.', 'Judul halaman perlu memiliki hierarki yang jelas dibanding keterangan pendukung.'],
            ['Hover dan focus state', 'Variant seperti hover: dan focus: menerapkan gaya pada kondisi interaksi yang sesuai.', 'Tautan perlu menunjukkan fokus keyboard yang terlihat serta perubahan tampilan saat pointer berada di atasnya.'],
            ['Dark mode variant', 'Variant dark: menerapkan utility ketika strategi dark mode aktif.', 'Komponen harus berganti warna teks dan latar berdasarkan tema gelap.'],
            ['Theme configuration', 'Konfigurasi tema menambah atau menyesuaikan token desain yang dipakai utility.', 'Warna merek perlu tersedia sebagai utility yang digunakan berulang pada banyak halaman.'],
            ['Component extraction', 'Komponen mengurangi pengulangan utility ketika pola UI yang sama digunakan di banyak tempat.', 'Tombol dengan gaya dan ukuran konsisten muncul pada puluhan halaman aplikasi.'],
        ],
        'typescript' => [
            ['Type inference', 'TypeScript menyimpulkan tipe dari nilai dan konteks tanpa anotasi eksplisit pada setiap variabel.', 'Variabel langsung diberi nilai string dan editor harus mengenali pemanggilan method yang valid.'],
            ['Union type', 'Union type menyatakan nilai dapat berupa salah satu dari beberapa tipe yang ditentukan.', 'Status permintaan hanya boleh bernilai idle, loading, success, atau error.'],
            ['Narrowing', 'Type narrowing menggunakan pemeriksaan runtime untuk mempersempit tipe sebelum operasi khusus dilakukan.', 'Nilai string atau number harus dibedakan sebelum memanggil method string.'],
            ['Interface', 'Interface mendeskripsikan bentuk kontrak objek yang harus dipenuhi oleh suatu nilai.', 'Objek respons pengguna perlu memiliki id dan name dengan tipe yang jelas.'],
            ['Type alias', 'Type alias memberi nama pada tipe, termasuk union, primitive, tuple, atau bentuk kompleks.', 'Beberapa fungsi memakai tipe Result yang terdiri dari status sukses atau kegagalan.'],
            ['Generics', 'Generic mempertahankan hubungan tipe antara masukan dan keluaran tanpa mengunci satu tipe konkret.', 'Fungsi identitas harus menerima nilai tipe apa pun dan mengembalikan tipe yang sama.'],
            ['Optional property', 'Properti opsional ditandai ? dan harus diperiksa sebelum diasumsikan tersedia.', 'Profil pengguna mungkin tidak memiliki foto sehingga tampilan perlu menyediakan fallback.'],
            ['strictNullChecks', 'strictNullChecks memaksa kode menangani null dan undefined secara eksplisit.', 'Pencarian pengguna dapat tidak menemukan hasil dan kode tidak boleh langsung membaca properti hasil kosong.'],
            ['unknown', 'unknown menerima nilai sembarang tetapi memerlukan pemeriksaan tipe sebelum operasi spesifik.', 'Data JSON eksternal belum dipercaya dan harus divalidasi sebelum diperlakukan sebagai objek tertentu.'],
            ['Readonly', 'Readonly mencegah properti atau array diubah melalui referensi bertipe tersebut.', 'Konfigurasi aplikasi perlu diteruskan ke modul tanpa memungkinkan perubahan tak sengaja.'],
        ],
        'ui-ux-design' => [
            ['Hierarki visual', 'Hierarki visual memakai ukuran, kontras, posisi, dan ruang untuk menunjukkan prioritas informasi.', 'Pengguna harus segera melihat judul halaman dan aksi utama sebelum membaca detail sekunder.'],
            ['Kontras warna', 'Kontras yang cukup menjaga teks dan kontrol tetap terbaca terhadap latar belakangnya.', 'Label abu-abu muda pada latar terang sulit dibaca dan perlu memenuhi aksesibilitas.'],
            ['Wireframe', 'Wireframe menggambarkan susunan dan prioritas elemen sebelum detail visual diselesaikan.', 'Tim perlu menyepakati letak navigasi dan form sebelum memilih warna dan ilustrasi.'],
            ['User flow', 'User flow memetakan langkah dan keputusan yang dilalui pengguna untuk mencapai tujuan.', 'Tim ingin melihat jalur pengguna dari memilih kursus sampai memulai pelajaran.'],
            ['Prototipe', 'Prototipe mensimulasikan interaksi atau alur untuk diuji sebelum implementasi final.', 'Tim ingin menguji apakah peserta memahami proses checkout sebelum membuat sistem produksi.'],
            ['Usability testing', 'Usability testing mengamati pengguna representatif menyelesaikan tugas untuk menemukan hambatan.', 'Perancang ingin mengetahui bagian pendaftaran yang membingungkan tanpa memberi petunjuk langkah demi langkah.'],
            ['Design system', 'Design system menyatukan token, komponen, dan pedoman agar pengalaman konsisten.', 'Beberapa tim perlu memakai warna, tombol, dan pola formulir yang sama pada produk berbeda.'],
            ['Affordance', 'Affordance memberi petunjuk visual tentang cara suatu kontrol dapat digunakan.', 'Elemen yang tampak seperti tombol harus memberi indikasi bahwa ia dapat ditekan.'],
            ['Information architecture', 'Information architecture mengorganisasi konten dan navigasi agar pengguna menemukan informasi.', 'Katalog belajar yang besar perlu dikelompokkan sehingga kategori mudah ditemukan.'],
            ['Aksesibilitas keyboard', 'Aksesibilitas keyboard memastikan kontrol dapat dijangkau dan digunakan tanpa pointer.', 'Pengguna harus dapat menavigasi formulir memakai Tab dan melihat fokus aktif.'],
        ],
    ];

    public function run(): void
    {
        foreach (self::BANKS as $slug => $concepts) {
            $category = Category::query()->where('slug', $slug)->first();
            if (! $category) {
                throw new RuntimeException("Kategori {$slug} belum tersedia. Jalankan CurriculumCategoriesSeeder terlebih dahulu.");
            }

            $course = Course::query()
                ->where('category_id', $category->id)
                ->where('level', 'pemula')
                ->where('status', 'published')
                ->orderBy('id')
                ->first();
            if (! $course) {
                throw new RuntimeException("Kursus pemula untuk kategori {$slug} belum tersedia.");
            }

            $quiz = Quiz::query()
                ->where('type', 'exam')
                ->whereHas('course', fn ($query) => $query->where('category_id', $category->id))
                ->first();

            if (! $quiz) {
                $quiz = Quiz::withTrashed()
                    ->where('course_id', $course->id)
                    ->where('title', 'Ujian Akhir '.$category->name)
                    ->first();
                if ($quiz?->trashed()) {
                    continue;
                }

                $quiz ??= Quiz::create([
                    'course_id' => $course->id,
                    'title' => 'Ujian Akhir '.$category->name,
                    'description' => 'Ujian akhir untuk mengukur pemahaman konsep dan penerapannya pada '.$category->name.'.',
                    'type' => 'exam',
                    'duration_minutes' => 45,
                    'passing_grade' => 70,
                    'attempt_limit' => 2,
                    'shuffle_questions' => true,
                ]);
            }

            $questionCount = $quiz->questions()->count();
            if ($questionCount >= 20) {
                continue;
            }

            foreach ($concepts as $index => [$term, $definition, $scenario]) {
                $distractors = array_slice(array_merge($concepts, $concepts), $index + 1, 3);
                $questionCount += (int) $this->createQuestion(
                    $quiz,
                    "Pernyataan mana yang paling tepat menjelaskan {$term} pada {$category->name}?",
                    "{$term} adalah {$definition}",
                    array_map(fn (array $concept): string => "{$concept[0]} adalah {$concept[1]}", $distractors),
                    "Jawaban benar: {$term}. {$definition}",
                );
                if ($questionCount >= 20) {
                    break;
                }

                $questionCount += (int) $this->createQuestion(
                    $quiz,
                    "{$scenario} Konsep apa yang paling tepat?",
                    $term,
                    array_column($distractors, 0),
                    "Situasi tersebut sesuai dengan {$term}. {$definition}",
                );
                if ($questionCount >= 20) {
                    break;
                }
            }
        }
    }

    /**
     * @param array<int, string> $distractors
     */
    private function createQuestion(
        Quiz $quiz,
        string $questionText,
        string $correctAnswer,
        array $distractors,
        string $explanation,
    ): bool {
        $question = Question::firstOrCreate(
            ['quiz_id' => $quiz->id, 'question_text' => $questionText],
            [
                'type' => 'multiple_choice',
                'points' => 1,
                'explanation' => $explanation,
            ],
        );

        foreach (array_values(array_unique(array_merge([$correctAnswer], $distractors))) as $index => $answer) {
            $question->options()->firstOrCreate(
                ['option_text' => $answer],
                ['is_correct' => $index === 0],
            );
        }

        return $question->wasRecentlyCreated;
    }
}
