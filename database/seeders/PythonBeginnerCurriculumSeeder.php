<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use RuntimeException;

class PythonBeginnerCurriculumSeeder extends Seeder
{
    /**
     * @var array<int, array{title: string, objective: string, content: string, starter: string, solution: string, hint: string, question: string, answer: string, distractors: array<int, string>, explanation: string}>
     */
    private const LESSONS = [
        [
            'title' => 'List, tuple, dan urutan data',
            'objective' => 'Memilih list atau tuple dan mengolah urutan nilai dengan aman.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
List dan tuple menyimpan beberapa nilai dalam satu urutan. Setelah belajar, Anda dapat memilih struktur yang tepat, membaca indeksnya, melakukan iterasi, dan menghitung hasil dari data berurutan.

## Konsep inti
- `list` bersifat mutable: elemen dapat ditambah, diubah, atau dihapus.
- `tuple` bersifat immutable: cocok untuk pasangan atau rekaman kecil yang tidak perlu diubah.
- Indeks dimulai dari `0`; indeks negatif menghitung dari belakang.
- `len`, `sum`, `min`, dan `max` bekerja pada banyak koleksi numerik.

## Contoh yang dapat dijalankan
```python
prices = [12000, 8000, 5000]
prices.append(7000)
subtotal = sum(prices)
summary = (len(prices), subtotal)
print(f"{summary[0]} item, total Rp{summary[1]}")
```

`append` mengubah list, `sum` menghitung subtotal, dan tuple `summary` menyimpan jumlah item serta total sebagai satu pasangan yang tidak berubah.

## Praktik
Hitung rata-rata dari daftar nilai, lalu tampilkan nilai pertama dan terakhir. Pastikan program menangani daftar kosong sebelum membagi.

## Kuis dan pembahasan
Mengapa `prices.append(7000)` dapat dilakukan? Karena `prices` adalah list yang mutable. Tuple tidak menyediakan operasi append.

## Tugas mandiri
Buat ringkasan belanja yang memuat minimal empat harga. Cetak jumlah barang, subtotal, dan harga tertinggi.

## Ringkasan dan referensi
Gunakan list untuk urutan yang akan diubah dan tuple untuk kelompok nilai tetap. Referensi: [Python Tutorial - Lists](https://docs.python.org/3/tutorial/introduction.html#lists).
MARKDOWN,
            'starter' => "prices = [12000, 8000, 5000]\n\n# Tambahkan satu harga, lalu hitung ringkasannya.\n",
            'solution' => "prices = [12000, 8000, 5000]\nprices.append(7000)\nprint(len(prices), sum(prices), max(prices))",
            'hint' => 'Gunakan append untuk menambah harga dan sum untuk menghitung subtotal.',
            'question' => 'Operasi mana yang mengubah list prices dengan menambahkan satu nilai di akhir?',
            'answer' => 'prices.append(7000)',
            'distractors' => ['prices.count(7000)', 'len(prices, 7000)', 'prices + 7000'],
            'explanation' => 'append menambahkan satu elemen ke akhir list yang mutable.',
        ],
        [
            'title' => 'Dictionary dan set untuk pencarian',
            'objective' => 'Menggunakan dictionary untuk pasangan kunci-nilai dan set untuk nilai unik.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
Dictionary dan set membantu menyimpan data berdasarkan kebutuhan pencarian. Setelah materi ini, Anda dapat mengambil nilai melalui kunci, menangani kunci yang tidak ada, dan menghilangkan duplikasi.

## Konsep inti
- Dictionary memetakan kunci unik ke nilai; akses rata-rata berdasarkan kunci efisien.
- Gunakan `get` ketika kunci mungkin belum tersedia, atau `in` untuk memeriksa keberadaannya.
- Set berisi elemen unik dan mendukung operasi gabungan serta irisan.
- Kunci dictionary harus hashable; string dan tuple berisi nilai hashable dapat digunakan.

## Contoh yang dapat dijalankan
```python
stock = {"buku": 4, "pena": 12}
requested = ["buku", "pena", "buku"]
unique_items = set(requested)
print(stock.get("buku", 0))
print(sorted(unique_items))
```

`stock` menghubungkan nama barang dengan jumlah. `get` menyediakan nilai cadangan, sedangkan `set` membuang nama yang berulang.

## Praktik
Buat dictionary jumlah stok dan set nama barang yang diminta. Tampilkan barang yang tidak tersedia tanpa memunculkan `KeyError`.

## Kuis dan pembahasan
Struktur yang menghilangkan item duplikat adalah set. Dictionary juga memakai kunci unik, tetapi tetap menyimpan pasangan kunci dan nilai.

## Tugas mandiri
Buat katalog harga barang; hitung total dari daftar belanja yang mungkin berisi nama barang berulang.

## Ringkasan dan referensi
Dictionary cocok untuk lookup berlabel; set cocok untuk keanggotaan dan keunikan. Referensi: [Python Tutorial - Data Structures](https://docs.python.org/3/tutorial/datastructures.html).
MARKDOWN,
            'starter' => "stock = {\"buku\": 4, \"pena\": 12}\nrequested = [\"buku\", \"penghapus\", \"pena\"]\n\n# Tampilkan stok setiap barang dengan nilai cadangan nol.\n",
            'solution' => "stock = {\"buku\": 4, \"pena\": 12}\nrequested = [\"buku\", \"penghapus\", \"pena\"]\nfor item in set(requested):\n    print(item, stock.get(item, 0))",
            'hint' => 'Pakai stock.get(item, 0) agar pencarian barang yang tidak tercatat tetap aman.',
            'question' => 'Struktur data mana yang menyimpan nilai unik dan mendukung pemeriksaan keanggotaan?',
            'answer' => 'set',
            'distractors' => ['list', 'tuple', 'float'],
            'explanation' => 'Set menyimpan elemen unik dan mendukung operasi keanggotaan seperti `item in collection`.',
        ],
        [
            'title' => 'Fungsi, parameter, dan nilai kembali',
            'objective' => 'Memecah program menjadi fungsi kecil dengan masukan dan hasil yang jelas.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
Fungsi memberi nama pada satu pekerjaan, menerima parameter, dan dapat mengembalikan hasil. Fungsi yang terfokus lebih mudah diuji dan digunakan kembali.

## Subbab
1. `def` memulai definisi fungsi.
2. Parameter menerima nilai dari pemanggil.
3. `return` mengirim hasil; `print` hanya menampilkan ke terminal.
4. Nilai default sebaiknya immutable agar tidak terbagi antar-pemanggilan.

## Contoh yang dapat dijalankan
```python
def subtotal(prices, discount=0):
    total = sum(prices)
    return total - discount

print(subtotal([10000, 5000], discount=1000))
```

`prices` dan `discount` adalah masukan; `return` menghasilkan angka yang dapat dipakai pemanggil. Fungsi tidak mengubah list.

## Praktik
Tulis fungsi `average(values)` yang mengembalikan rata-rata dan menolak input kosong dengan pesan yang jelas.

## Kuis dan pembahasan
Gunakan `return` ketika hasil perlu dipakai kembali oleh kode lain; `print` tidak menggantikan nilai kembali.

## Tugas mandiri
Buat fungsi untuk menghitung total pesanan dari daftar harga dan potongan, lalu uji dengan beberapa input.

## Ringkasan dan referensi
Pisahkan penghitungan dari input/output dan buat fungsi dengan tanggung jawab tunggal. Referensi: [Python Tutorial - Defining Functions](https://docs.python.org/3/tutorial/controlflow.html#defining-functions).
MARKDOWN,
            'starter' => "def subtotal(prices, discount=0):\n    # Kembalikan total setelah potongan.\n    pass\n\nprint(subtotal([10000, 5000], 1000))\n",
            'solution' => "def subtotal(prices, discount=0):\n    return sum(prices) - discount\n\nprint(subtotal([10000, 5000], 1000))",
            'hint' => 'Hitung sum(prices), kurangi discount, dan kembalikan nilai dengan return.',
            'question' => 'Kata kunci apa yang mengirimkan hasil fungsi kembali ke pemanggil?',
            'answer' => 'return',
            'distractors' => ['print', 'yield from', 'import'],
            'explanation' => 'return mengakhiri pemanggilan fungsi dan mengirimkan nilai hasil ke pemanggil.',
        ],
        [
            'title' => 'Penanganan exception yang terarah',
            'objective' => 'Menangani kesalahan input yang diperkirakan tanpa menyembunyikan bug.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
Exception menandakan operasi gagal. Penanganan yang baik memilih jenis error yang diperkirakan, memberi umpan balik, dan tetap membiarkan bug yang tidak dikenal terlihat.

## Subbab
- `try` membatasi kode yang mungkin gagal.
- `except ValueError` menangani nilai yang tidak dapat dikonversi.
- `else` berjalan bila tidak terjadi exception.
- Hindari `except:` kosong karena dapat menyembunyikan kesalahan pemrograman.

## Contoh yang dapat dijalankan
```python
raw = "42"
try:
    quantity = int(raw)
except ValueError:
    print("Jumlah harus berupa bilangan bulat.")
else:
    print(quantity * 2)
```

Konversi `int` dapat memunculkan `ValueError`. Blok `except` menangani kasus tersebut secara spesifik; hasil normal diproses di `else`.

## Praktik
Minta teks harga, konversikan menjadi angka desimal, dan tampilkan pesan validasi jika format tidak sesuai.

## Kuis dan pembahasan
`ValueError` tepat untuk konversi yang menerima tipe data tetapi nilainya tidak valid, seperti `int("abc")`.

## Tugas mandiri
Buat parser nilai ujian yang menolak teks nonangka dan nilai di luar rentang 0–100.

## Ringkasan dan referensi
Tangani exception yang dapat diperkirakan dan jangan mengabaikan error lain. Referensi: [Python Tutorial - Errors and Exceptions](https://docs.python.org/3/tutorial/errors.html).
MARKDOWN,
            'starter' => "raw = \"42\"\ntry:\n    quantity = int(raw)\nexcept ValueError:\n    # Tampilkan pesan yang mudah dipahami.\n    pass\nelse:\n    print(quantity * 2)\n",
            'solution' => "raw = \"42\"\ntry:\n    quantity = int(raw)\nexcept ValueError:\n    print(\"Jumlah harus berupa bilangan bulat.\")\nelse:\n    print(quantity * 2)",
            'hint' => 'Tangkap ValueError di sekitar konversi int, bukan semua jenis exception.',
            'question' => 'Exception apa yang biasanya muncul ketika int menerima teks seperti "abc"?',
            'answer' => 'ValueError',
            'distractors' => ['KeyError', 'IndexError', 'ZeroDivisionError'],
            'explanation' => 'Nilai teks tidak dapat diubah menjadi integer, sehingga Python memunculkan ValueError.',
        ],
        [
            'title' => 'Berkas teks dan JSON',
            'objective' => 'Membaca dan menulis data teks dengan encoding eksplisit serta memproses JSON.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
Berkas membuat data bertahan setelah program selesai. JSON menyediakan format teks terstruktur yang umum digunakan untuk pertukaran data.

## Subbab
- Gunakan `with open(...)` agar berkas ditutup otomatis.
- Nyatakan encoding, umumnya `utf-8`, untuk teks lintas platform.
- `json.loads` membaca string JSON; `json.dumps` menghasilkan string JSON.
- Validasi bentuk data sebelum mengandalkan field tertentu.

## Contoh yang dapat dijalankan
```python
import json

payload = '{"name": "Ayu", "score": 88}'
student = json.loads(payload)
print(f"{student['name']}: {student['score']}")
```

`json.loads` mengubah teks menjadi dictionary Python. Kunci JSON diakses sebagai string; masukan produksi tetap perlu divalidasi.

## Praktik
Ubah dictionary transaksi menjadi JSON dan baca kembali hasilnya. Pastikan nilai numerik tetap berupa angka.

## Kuis dan pembahasan
Untuk membaca teks JSON yang sudah berada dalam string, gunakan `json.loads`; `json.load` dipakai untuk objek file.

## Tugas mandiri
Buat program yang menyimpan daftar pengeluaran ke file UTF-8 dan memuatnya kembali pada proses berikutnya.

## Ringkasan dan referensi
Kelola resource dengan `with` dan bedakan operasi JSON untuk string dan file. Referensi: [Python json module](https://docs.python.org/3/library/json.html).
MARKDOWN,
            'starter' => "import json\n\npayload = '{\"name\": \"Ayu\", \"score\": 88}'\nstudent = json.loads(payload)\nprint(student[\"name\"])\n",
            'solution' => "import json\n\npayload = {\"name\": \"Ayu\", \"score\": 88}\nencoded = json.dumps(payload, ensure_ascii=False)\nrestored = json.loads(encoded)\nprint(restored[\"name\"], restored[\"score\"])",
            'hint' => 'Pasangkan json.dumps untuk mengubah data Python menjadi JSON dan json.loads untuk membacanya.',
            'question' => 'Fungsi mana yang membaca JSON dari sebuah string?',
            'answer' => 'json.loads',
            'distractors' => ['json.load', 'json.dump', 'json.encode'],
            'explanation' => 'json.loads menerima string JSON; json.load menerima objek file.',
        ],
        [
            'title' => 'Modul dan lingkungan virtual',
            'objective' => 'Memisahkan kode ke modul dan mengisolasi dependency setiap proyek.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
Modul mengelompokkan kode yang berkaitan agar dapat digunakan kembali. Virtual environment menjaga paket satu proyek agar tidak mencemari proyek lain.

## Subbab
1. `import` memuat modul standar atau modul proyek.
2. Gunakan `if __name__ == "__main__":` untuk memisahkan pemakaian modul dan eksekusi langsung.
3. Buat lingkungan dengan `python -m venv .venv`.
4. Catat dependency proyek dan jangan memasukkan folder lingkungan virtual ke version control.

## Contoh yang dapat dijalankan
```python
from pathlib import Path

def project_name(folder):
    return Path(folder).name

if __name__ == "__main__":
    print(project_name("."))
```

Fungsi dapat diimpor tanpa menjalankan blok utama. `Path` dari pustaka standar menyediakan operasi path yang lintas platform.

## Praktik
Pindahkan fungsi perhitungan ke modul terpisah dan impor dari berkas program utama.

## Kuis dan pembahasan
`python -m venv .venv` membuat lingkungan paket terisolasi pada folder proyek.

## Tugas mandiri
Buat dua modul kecil: satu untuk perhitungan dan satu untuk menjalankan aplikasi. Dokumentasikan cara membuat environment serta memasang dependency.

## Ringkasan dan referensi
Modularisasi memisahkan tanggung jawab, sedangkan virtual environment mengisolasi paket. Referensi: [Python Modules](https://docs.python.org/3/tutorial/modules.html) dan [venv](https://docs.python.org/3/library/venv.html).
MARKDOWN,
            'starter' => "from pathlib import Path\n\ndef project_name(folder):\n    return Path(folder).name\n\nif __name__ == \"__main__\":\n    print(project_name(\".\"))\n",
            'solution' => "from pathlib import Path\n\ndef project_name(folder):\n    return Path(folder).resolve().name\n\nprint(project_name(\".\"))",
            'hint' => 'Pustaka pathlib menyediakan Path dan operasi path lintas platform.',
            'question' => 'Perintah standar apa yang membuat virtual environment Python bernama .venv?',
            'answer' => 'python -m venv .venv',
            'distractors' => ['python install venv', 'pip create .venv', 'python --virtual .venv'],
            'explanation' => 'Modul venv dipanggil melalui python -m venv diikuti direktori target.',
        ],
        [
            'title' => 'Class, objek, dan enkapsulasi sederhana',
            'objective' => 'Membuat class kecil yang menjaga data dan operasi terkait tetap bersama.',
            'content' => <<<'MARKDOWN'
## Pengantar dan hasil belajar
Class mendeskripsikan jenis objek; instance menyimpan keadaan dan menyediakan perilaku. Gunakan class ketika beberapa nilai dan operasi memang membentuk satu konsep domain.

## Subbab
- `__init__` menginisialisasi atribut instance.
- `self` merujuk pada instance yang sedang digunakan.
- Method menyimpan operasi yang terkait langsung dengan objek.
- Hindari membuat class jika fungsi sederhana lebih jelas.

## Contoh yang dapat dijalankan
```python
class Expense:
    def __init__(self, label, amount):
        self.label = label
        self.amount = amount

    def formatted(self):
        return f"{self.label}: Rp{self.amount:,}"

expense = Expense("Buku", 25000)
print(expense.formatted())
```

Setiap `Expense` memiliki label dan amount sendiri. `formatted` membaca state instance dan mengembalikan teks, bukan mencetak dari dalam method.

## Praktik
Buat class `Transaction` yang menyimpan deskripsi dan jumlah, lalu sediakan method untuk mengembalikan jumlah setelah biaya tetap.

## Kuis dan pembahasan
`self` mengacu pada objek instance; karena itu dua instance dapat menyimpan nilai atribut yang berbeda.

## Tugas mandiri
Buat daftar objek pengeluaran, jumlahkan nilai totalnya, dan tampilkan ringkasan yang mudah dibaca.

## Ringkasan dan referensi
Gunakan class untuk mengelompokkan state dan perilaku domain yang berkaitan. Referensi: [Python Tutorial - Classes](https://docs.python.org/3/tutorial/classes.html).
MARKDOWN,
            'starter' => "class Expense:\n    def __init__(self, label, amount):\n        self.label = label\n        self.amount = amount\n\n    def formatted(self):\n        # Kembalikan teks ringkasan pengeluaran.\n        pass\n\nprint(Expense(\"Buku\", 25000).formatted())\n",
            'solution' => "class Expense:\n    def __init__(self, label, amount):\n        self.label = label\n        self.amount = amount\n\n    def formatted(self):\n        return f\"{self.label}: Rp{self.amount:,}\"\n\nprint(Expense(\"Buku\", 25000).formatted())",
            'hint' => 'Gunakan self.label dan self.amount saat membentuk nilai yang dikembalikan.',
            'question' => 'Parameter konvensional apa yang merujuk pada instance di dalam method Python?',
            'answer' => 'self',
            'distractors' => ['this', 'instance', 'class'],
            'explanation' => 'Python memakai self sebagai konvensi untuk merujuk instance yang menjalankan method.',
        ],
    ];

    public function run(): void
    {
        $category = Category::query()->where('slug', 'python-programming')->first();
        $course = $category
            ? Course::query()->where('category_id', $category->id)->where('slug', 'python-programming-pemula')->first()
            : null;

        if (! $course) {
            throw new RuntimeException('Kursus Python pemula belum tersedia. Jalankan ExpandedCurriculaSeeder terlebih dahulu.');
        }

        $order = 4;
        foreach (self::LESSONS as $item) {
            $moduleTitle = sprintf('Bab %02d - %s', $order, $item['title']);
            $module = Module::query()->firstOrCreate(
                ['course_id' => $course->id, 'title' => $moduleTitle],
                [
                    'description' => $item['objective'],
                    'sort_order' => $order,
                ],
            );
            $lesson = Lesson::query()->firstOrCreate(
                ['slug' => $course->slug.'-bab-'.$order],
                [
                    'course_module_id' => $module->id,
                    'title' => $item['title'],
                    'content' => $item['content'],
                    'duration_minutes' => 40,
                    'sort_order' => 1,
                    'is_free' => true,
                ],
            );

            Exercise::query()->firstOrCreate(
                ['lesson_id' => $lesson->id, 'title' => 'Praktik: '.$item['title']],
                [
                    'created_by' => $course->instructor_id,
                    'description' => $item['objective'],
                    'instructions' => $item['content'],
                    'difficulty' => 'beginner',
                    'language' => 'python',
                    'starter_code' => $item['starter'],
                    'hint' => $item['hint'],
                    'solution' => $item['solution'],
                    'sort_order' => 1,
                ],
            );

            $order++;
        }

        $quiz = Quiz::query()
            ->where('course_id', $course->id)
            ->where('type', 'quiz')
            ->where('title', 'Kuis praktik Python Programming - pemula')
            ->first();
        if (! $quiz) {
            throw new RuntimeException('Kuis praktik Python pemula belum tersedia. Jalankan ExpandedCurriculaSeeder terlebih dahulu.');
        }

        foreach (self::LESSONS as $item) {
            $question = Question::query()->firstOrCreate(
                ['quiz_id' => $quiz->id, 'question_text' => $item['question']],
                [
                    'type' => 'multiple_choice',
                    'points' => 1,
                    'explanation' => $item['explanation'],
                ],
            );
            foreach (array_values(array_unique(array_merge([$item['answer']], $item['distractors']))) as $index => $option) {
                $question->options()->firstOrCreate(
                    ['option_text' => $option],
                    ['is_correct' => $index === 0],
                );
            }
        }

        if (str_contains($course->description, 'berisi tiga materi praktik')) {
            $course->update([
                'description' => str_replace(
                    'berisi tiga materi praktik, latihan editor, kuis pemahaman, dan proyek akhir.',
                    'berisi 10 bab, latihan editor, kuis pemahaman, dan proyek akhir.',
                    $course->description,
                ),
            ]);
        }
    }
}
