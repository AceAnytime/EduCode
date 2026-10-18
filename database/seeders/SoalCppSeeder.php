<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoalCppSeeder extends Seeder
{
    public function run(): void
    {
        // Buat record Tes & Latihan untuk tiap materi
        for ($i = 1; $i <= 6; $i++) {
            DB::table('tes')->updateOrInsert(
                ['materi_urutan' => $i, 'tipe' => 'tes'],
                [
                    'nilai_lulus' => 70,
                    'soal_count' => 30,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
            DB::table('tes')->updateOrInsert(
                ['materi_urutan' => $i, 'tipe' => 'latihan'],
                [
                    'nilai_lulus' => 0,
                    'soal_count' => 30,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }

        $getId = fn($urutan, $tipe) => DB::table('tes')
            ->where('materi_urutan', $urutan)
            ->where('tipe', $tipe)
            ->value('id');

        // Insert soal per materi
        $this->insertSoal($getId(1, 'tes'), $this->soalMateri1Tes());
        $this->insertSoal($getId(1, 'latihan'), $this->soalMateri1Latihan());
        $this->insertSoal($getId(2, 'tes'), $this->soalMateri2Tes());
        $this->insertSoal($getId(2, 'latihan'), $this->soalMateri2Latihan());
        $this->insertSoal($getId(3, 'tes'), $this->soalMateri3Tes());
        $this->insertSoal($getId(3, 'latihan'), $this->soalMateri3Latihan());
        $this->insertSoal($getId(4, 'tes'), $this->soalMateri4Tes());
        $this->insertSoal($getId(4, 'latihan'), $this->soalMateri4Latihan());
        $this->insertSoal($getId(5, 'tes'), $this->soalMateri5Tes());
        $this->insertSoal($getId(5, 'latihan'), $this->soalMateri5Latihan());
        $this->insertSoal($getId(6, 'tes'), $this->soalMateri6Tes());
        $this->insertSoal($getId(6, 'latihan'), $this->soalMateri6Latihan());

        $this->command->info('✅ Semua soal telah dibuat ulang (30 PG per tes & latihan)');
    }

    private function insertSoal(int $tesId, array $soalList): void
    {
        foreach ($soalList as $soal) {
            $exists = DB::table('soal')
                ->where('tes_id', $tesId)
                ->where('pertanyaan', $soal['pertanyaan'])
                ->exists();

            if (!$exists) {
                DB::table('soal')->insert(array_merge(
                    ['tes_id' => $tesId],
                    $soal,
                    [
                        'is_default' => true,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                ));
            }
        }
    }

    private function pg(string $pertanyaan, string $a, string $b, string $c, string $d, string $jawaban): array
    {
        return [
            'tipe'         => 'pg',
            'pertanyaan'   => $pertanyaan,
            'gambar'       => null,
            'opsi_a'       => $a,
            'opsi_b'       => $b,
            'opsi_c'       => $c,
            'opsi_d'       => $d,
            'jawaban_pg'   => $jawaban,
            'jawaban_esai' => null,
        ];
    }

    // ─── MATERI 1: PENJELASAN C++ ────────────────────────────────
    // Latihan (dasar)
    private function soalMateri1Latihan(): array
    {
        return [
            $this->pg("Siapa pencipta bahasa C++?", "Dennis Ritchie", "Bjarne Stroustrup", "James Gosling", "Guido van Rossum", "B"),
            $this->pg("Pada tahun berapa C++ pertama kali dirilis?", "1978", "1983", "1985", "1990", "B"),
            $this->pg("C++ adalah pengembangan dari bahasa apa?", "Java", "Python", "C", "Pascal", "C"),
            $this->pg("Apa singkatan dari C++?", "C Plus Plus", "C Increment", "C Advanced", "C Improved", "A"),
            $this->pg("Salah satu keunggulan C++ adalah?", "Mudah dipelajari", "Performa tinggi", "Hanya untuk web", "Tidak perlu kompilasi", "B"),
            $this->pg("Contoh aplikasi yang dibuat dengan C++?", "Google Chrome", "WordPress", "Instagram", "Spotify (web)", "A"),
            $this->pg("C++ termasuk bahasa pemrograman?", "Tingkat rendah", "Tingkat menengah-tinggi", "Scripting", "Markup", "B"),
            $this->pg("OOP singkatan dari?", "Object Oriented Programming", "Open Output Processing", "Ordered Object Parsing", "Output Oriented Program", "A"),
            $this->pg("C++ mendukung paradigma pemrograman?", "Prosedural saja", "OOP saja", "Prosedural, OOP, dan Generic", "Fungsional saja", "C"),
            $this->pg("Compiler C++ yang populer adalah?", "GCC", "Python", "Java", "JavaScript", "A"),
            $this->pg("C++ biasa digunakan untuk membuat?", "Sistem operasi dan game", "Website statis", "Aplikasi mobile Android", "Desain grafis", "A"),
            $this->pg("Kelebihan C++ dibanding C adalah?", "Lebih cepat", "Mendukung OOP", "Lebih aman", "Tidak perlu pointer", "B"),
            $this->pg("C++ dikembangkan di laboratorium?", "Bell Labs", "Google Labs", "MIT Labs", "Microsoft Research", "A"),
            $this->pg("Game engine yang menggunakan C++?", "Unreal Engine", "Unity (C#)", "Godot (GDScript)", "Cocos2D (C++)", "A"),
            $this->pg("Bidang yang paling sering menggunakan C++?", "Game development", "Web frontend", "Desain UI", "Animasi", "A"),
            $this->pg("C++ adalah bahasa yang dikompilasi, artinya?", "Dijalankan langsung", "Diterjemahkan ke kode mesin", "Diinterpretasi", "Dieksekusi di browser", "B"),
            $this->pg("Fitur C++ yang mendukung generic programming adalah?", "Class", "Template", "Function", "Pointer", "B"),
            $this->pg("RAII adalah singkatan dari?", "Resource Acquisition Is Initialization", "Random Access Input", "Runtime Analysis", "Return Address", "A"),
            $this->pg("C++ dapat digunakan untuk pemrograman?", "Sistem, game, desktop, embedded", "Hanya web", "Hanya mobile", "Hanya desktop", "A"),
            $this->pg("Perbedaan utama C dan C++?", "C++ lebih lambat", "C++ mendukung OOP", "C lebih modern", "Tidak ada beda", "B"),
            $this->pg("Contoh IDE untuk C++?", "Visual Studio", "PyCharm", "Eclipse Java", "PHPStorm", "A"),
            $this->pg("Library standar C++ disebut?", "STL", "Django", "React", "Vue", "A"),
            $this->pg("C++ adalah bahasa pemrograman?", "Statis", "Dinamis", "Duck-typed", "Untyped", "A"),
            $this->pg("C++ mendukung multiple inheritance?", "Ya", "Tidak", "Hanya di C++11", "Tidak diketahui", "A"),
            $this->pg("Salah satu kelemahan C++ adalah?", "Performa rendah", "Kurva belajar curam", "Tidak fleksibel", "Kurang populer", "B"),
            $this->pg("C++11 adalah?", "Versi C++ tahun 2011", "Jumlah library", "Nama compiler", "Fitur baru", "A"),
            $this->pg("C++ digunakan di sistem operasi?", "Windows, Linux, macOS", "Windows saja", "Linux saja", "macOS saja", "A"),
            $this->pg("Keyword auto pada C++ digunakan untuk?", "Inferensi tipe otomatis", "Membuat variabel global", "Deklarasi fungsi", "Loop otomatis", "A"),
            $this->pg("C++ untuk kecerdasan buatan?", "Ya, dengan library AI", "Tidak", "Hanya untuk web", "Tidak ada hubungan", "A"),
            $this->pg("Nama C++ berasal dari operator ++ yang berarti?", "Menambah satu", "Menurunkan satu", "Mengalikan", "Membagi", "A"),
        ];
    }

    // ─── MATERI 1: TES (SESUAI MODUL 1) ──────────────────────────
    private function soalMateri1Tes(): array
    {
        return [
            $this->pg("Siapa pencipta bahasa C++?", "Dennis Ritchie", "Bjarne Stroustrup", "James Gosling", "Guido van Rossum", "B"),
            $this->pg("Pada tahun berapa C++ pertama kali diperkenalkan?", "1972", "1979", "1983", "1985", "C"),
            $this->pg("C++ awalnya bernama?", "C with Objects", "C with Classes", "New C", "C Plus", "B"),
            $this->pg("C++ dikembangkan di laboratorium?", "Bell Labs", "Google Labs", "MIT Labs", "Microsoft Research", "A"),
            $this->pg("C++ adalah pengembangan dari bahasa?", "Java", "Python", "C", "Pascal", "C"),
            $this->pg("Salah satu keunggulan utama C++ adalah?", "Mudah dipelajari", "Performa tinggi", "Banyak library bawaan", "Tidak perlu compile", "B"),
            $this->pg("Kelebihan C++ dibanding C adalah?", "Lebih cepat", "Mendukung OOP", "Lebih aman", "Tidak perlu pointer", "B"),
            $this->pg("C++ termasuk bahasa pemrograman?", "Tingkat rendah", "Tingkat menengah-tinggi", "Scripting", "Markup", "B"),
            $this->pg("Apa kepanjangan OOP?", "Object Oriented Programming", "Open Output Processing", "Ordered Object Parsing", "Output Oriented Program", "A"),
            $this->pg("C++ mendukung paradigma pemrograman?", "Prosedural saja", "OOP saja", "Prosedural, OOP, Generic", "Fungsional saja", "C"),
            $this->pg("C++ biasa digunakan untuk membuat?", "Sistem operasi & game", "Website statis", "Aplikasi Android", "Desain grafis", "A"),
            $this->pg("Contoh aplikasi yang dibuat dengan C++?", "Google Chrome", "WordPress", "Instagram", "Twitter", "A"),
            $this->pg("Game engine yang menggunakan C++?", "Unreal Engine", "Unity (C#)", "Godot (GDScript)", "Cocos2D (C++)", "A"),
            $this->pg("Bidang yang paling sering menggunakan C++?", "Game development", "Web frontend", "Desain UI", "Animasi", "A"),
            $this->pg("C++ digunakan di sistem operasi?", "Windows, Linux, macOS", "Windows saja", "Linux saja", "macOS saja", "A"),
            $this->pg("C++ adalah bahasa yang dikompilasi, artinya?", "Dijalankan langsung", "Diterjemahkan ke kode mesin", "Diinterpretasi", "Dieksekusi di browser", "B"),
            $this->pg("Compiler C++ yang populer di Linux?", "GCC", "Python", "Java", "JavaScript", "A"),
            $this->pg("Contoh IDE untuk C++?", "Visual Studio", "PyCharm", "Eclipse Java", "PHPStorm", "A"),
            $this->pg("Library standar C++ disebut?", "STL", "Django", "React", "Vue", "A"),
            $this->pg("C++ adalah bahasa pemrograman?", "Statis", "Dinamis", "Duck-typed", "Untyped", "A"),
            $this->pg("Nama C++ berasal dari operator ++ yang berarti?", "Menambah satu", "Menurunkan satu", "Mengalikan", "Membagi", "A"),
            $this->pg("C++ dapat digunakan untuk pemrograman?", "Sistem, game, desktop, embedded", "Hanya web", "Hanya mobile", "Hanya desktop", "A"),
            $this->pg("Perbedaan utama C dan C++?", "C++ lebih lambat", "C++ mendukung OOP", "C lebih modern", "Tidak ada beda", "B"),
            $this->pg("C++ untuk kecerdasan buatan?", "Ya, dengan library AI", "Tidak", "Hanya untuk web", "Tidak ada hubungan", "A"),
            $this->pg("C++11 adalah?", "Versi C++ tahun 2011", "Jumlah library", "Nama compiler", "Fitur baru", "A"),
            $this->pg("Keyword auto pada C++ digunakan untuk?", "Inferensi tipe otomatis", "Membuat variabel global", "Deklarasi fungsi", "Loop otomatis", "A"),
            $this->pg("Salah satu kelemahan C++ adalah?", "Performa rendah", "Kurva belajar curam", "Tidak fleksibel", "Kurang populer", "B"),
            $this->pg("C++ mendukung multiple inheritance? (pewarisan ganda)", "Ya", "Tidak", "Hanya di C++11", "Tidak diketahui", "A"),
            $this->pg("C++ pertama kali dibuat oleh Bjarne Stroustrup di?", "Bell Labs", "Google", "Microsoft", "IBM", "A"),
            $this->pg("Dibanding Python, C++ memiliki keunggulan di?", "Kecepatan eksekusi", "Kemudahan belajar", "Jumlah library", "Komunitas", "A"),
        ];
    }

    // ─── MATERI 2: STRUKTUR PROGRAM C++ ──────────────────────────
    // Latihan
    private function soalMateri2Latihan(): array
    {
        return [
            $this->pg("Apa fungsi #include <iostream>?", "Menampilkan output", "Mengimpor library I/O", "Mendeklarasikan variabel", "Mengakhiri program", "B"),
            $this->pg("Setiap statement di C++ diakhiri dengan?", "Titik", "Koma", "Titik koma", "Tanda tanya", "C"),
            $this->pg("Fungsi utama dalam program C++ adalah?", "start()", "begin()", "main()", "run()", "C"),
            $this->pg("Apa arti `return 0;` di main?", "Menampilkan angka 0", "Program sukses", "Mengulang program", "Hentikan loop", "B"),
            $this->pg("Komentar satu baris menggunakan?", "/* */", "#", "//", "--", "C"),
            $this->pg("Untuk pindah baris di cout, gunakan?", "endl atau \\n", "break", "next", "newline", "A"),
            $this->pg("Apa fungsi `using namespace std;`?", "Mengimpor semua fungsi standar", "Menghapus library", "Mengakhiri program", "Deklarasi variabel", "A"),
            $this->pg("std::cout adalah?", "Input stream", "Output stream", "File stream", "Error stream", "B"),
            $this->pg("Output dari `cout << \"Hello\";` adalah?", "\"Hello\"", "Hello", "Hello\n", "Hello World", "B"),
            $this->pg("Yang BUKAN include standar C++?", "<iostream>", "<string>", "<vector>", "<html>", "D"),
            $this->pg("Preprocessor directive diproses oleh?", "Compiler", "Preprocessor", "Linker", "Assembler", "B"),
            $this->pg("#include adalah contoh?", "Preprocessor directive", "Function declaration", "Variable declaration", "Loop statement", "A"),
            $this->pg("Penulisan main yang benar adalah?", "int main() { }", "void main() { }", "main() { }", "int main { }", "A"),
            $this->pg("Apa yang terjadi jika lupa titik koma?", "Tetap jalan", "Compile error", "Warning", "Lebih cepat", "B"),
            $this->pg("`endl` adalah singkatan dari?", "End line", "End loop", "End program", "End file", "A"),
            $this->pg("Header untuk tipe string adalah?", "<iostream>", "<string>", "<cstring>", "<stdstring>", "B"),
            $this->pg("Namespace digunakan untuk?", "Mengorganisir kode", "Tempat file", "Tipe data", "Fungsi", "A"),
            $this->pg("Fungsi main harus mengembalikan?", "int", "void", "bisa tanpa return", "main bisa di mana saja", "A"),
            $this->pg("Output kode `cout << \"C++\";` adalah?", "C++", "\"C++\"", "C++\n", "Error", "A"),
            $this->pg("Komentar multi-baris menggunakan?", "//", "/* */", "#", "--", "B"),
            $this->pg("Preprocessor mengolah?", "#include, #define", "Fungsi", "Variabel", "Loop", "A"),
            $this->pg("Linking adalah proses?", "Menggabungkan object files", "Compile kode", "Jalankan program", "Baca input", "A"),
            $this->pg("Yang BUKAN keyword C++?", "int", "class", "function", "return", "C"),
            $this->pg("Object code adalah?", "Kode sumber", "Kode mesin hasil compile", "Kode binary", "Kode assembly", "B"),
            $this->pg("STL adalah singkatan?", "Standard Template Library", "Standard Time Library", "Static Type Library", "System Template Library", "A"),
            $this->pg("Output dari `cout << \"A\" << \"B\";` adalah?", "A B", "AB", "A\nB", "Error", "B"),
            $this->pg("`int main()` tanpa parameter diperbolehkan?", "Ya", "Tidak", "Hanya di C", "Hanya C++ modern", "A"),
            $this->pg("#include bisa menggunakan `<>` atau `\"\"`?", "Ya", "Tidak", "Hanya <>", "Hanya \"\"", "A"),
            $this->pg("Compiler menerjemahkan kode menjadi?", "Machine code", "Bytecode", "Assembly", "Binary", "A"),
            $this->pg("Ekstensi file C++ yang umum adalah?", ".c", ".cpp", ".java", ".py", "B"),
        ];
    }

    // Tes (modul 2)
    private function soalMateri2Tes(): array
    {
        return [
            $this->pg("Apa perbedaan utama antara `endl` dan `\\n`?", "endl juga flush buffer", "\\n lebih cepat", "endl lebih cepat", "Tidak ada beda", "A"),
            $this->pg("Preprocessor directive `#define` digunakan untuk?", "Membuat makro", "Include file", "Mendeklarasikan fungsi", "Membuat variabel", "A"),
            $this->pg("`#ifndef` digunakan untuk?", "Header guard", "Kondisi kompilasi", "Makro", "Include", "A"),
            $this->pg("Linker error terjadi ketika?", "Ada fungsi yang tidak ditemukan", "Sintaks salah", "Tipe data tidak cocok", "Loop tak berakhir", "A"),
            $this->pg("Compiler error terjadi karena?", "Sintaks salah", "Link error", "Runtime error", "Logic error", "A"),
            $this->pg("Perbedaan `int main()` dan `void main()` di C++?", "int main() standar, void main() tidak standar", "Sama saja", "void main() untuk console", "int main() untuk GUI", "A"),
            $this->pg("Fungsi `return` di non-void function harus?", "Mengembalikan nilai", "Tidak boleh", "Boleh kosong", "Kembalikan void", "A"),
            $this->pg("`#pragma once` digunakan untuk?", "Header guard alternatif", "Makro", "Include", "Debug", "A"),
            $this->pg("Perbedaan library statis dan dinamis?", "Statis di-link saat build, dinamis saat runtime", "Sama", "Statis lebih lambat", "Dinamis lebih aman", "A"),
            $this->pg("`cerr` adalah?", "Output error unbuffered", "Output error buffered", "Input error", "File error", "A"),
            $this->pg("`clog` adalah?", "Output error buffered", "Output error unbuffered", "Input error", "File error", "B"),
            $this->pg("Build process terdiri dari?", "Preprocessing, Compiling, Linking", "Compile saja", "Link saja", "Jalankan", "A"),
            $this->pg("Debugger yang umum digunakan untuk C++?", "GDB", "GCC", "Clang", "MSVC", "A"),
            $this->pg("Makefile digunakan untuk?", "Automasi build", "Menulis kode", "Debug", "Menjalankan program", "A"),
            $this->pg("Perbedaan `<>` dan `\"\"` pada #include?", "<> untuk library standar, \"\" untuk file lokal", "Sama", "Hanya <>", "Hanya \"\"", "A"),
            $this->pg("`using namespace std;` bisa menyebabkan?", "Nama bentrok (namespace pollution)", "Error kompilasi", "Lebih cepat", "Tidak ada efek", "A"),
            $this->pg("`std::cout` dan `cout` setelah `using namespace std` sama?", "Ya", "Tidak", "cout lebih cepat", "std::cout lebih aman", "A"),
            $this->pg("Static library di Windows berekstensi?", ".lib", ".dll", ".so", ".a", "A"),
            $this->pg("Dynamic library di Linux berekstensi?", ".so", ".lib", ".dll", ".a", "A"),
            $this->pg("`#undef` digunakan untuk?", "Menghapus makro", "Mendefinisikan makro", "Include", "Kondisi", "A"),
            $this->pg("`#if defined` digunakan untuk?", "Kondisi kompilasi makro", "Include", "Header guard", "Define", "A"),
            $this->pg("Proses kompilasi menghasilkan?", "Object file (.o atau .obj)", "Executable", "Library", "Source code", "A"),
            $this->pg("Linking menggabungkan?", "Object files menjadi executable", "Source files", "Header files", "Libraries", "A"),
            $this->pg("`#error` directive digunakan untuk?", "Menampilkan error kompilasi", "Makro", "Include", "Debug", "A"),
            $this->pg("`#line` directive digunakan untuk?", "Mengubah nomor baris", "Include", "Makro", "Kondisi", "A"),
            $this->pg("Perbedaan `argv` dan `argc` di `main(int argc, char* argv[])`?", "argc jumlah argumen, argv argumen", "argc argumen, argv jumlah", "Sama", "Tidak ada", "A"),
            $this->pg("`main` bisa dipanggil berulang kali?", "Tidak, hanya sekali", "Ya", "Hanya di C++11", "Tergantung compiler", "A"),
            $this->pg("`exit(0)` berbeda dengan `return 0`?", "exit langsung keluar, return dari main", "Sama", "exit lebih cepat", "return lebih aman", "A"),
            $this->pg("`atexit` digunakan untuk?", "Mendaftar fungsi yang dipanggil saat exit", "Mengakhiri program", "Menampilkan error", "Debug", "A"),
            $this->pg("`system(\"pause\")` biasanya digunakan di?", "Windows untuk menahan console", "Linux", "macOS", "Semua OS", "A"),
        ];
    }

    // ─── MATERI 3: VARIABEL & TIPE DATA ──────────────────────────
    // Latihan
    private function soalMateri3Latihan(): array
    {
        return [
            $this->pg("Tipe data untuk bilangan bulat adalah?", "float", "double", "int", "char", "C"),
            $this->pg("Tipe data untuk karakter tunggal adalah?", "string", "char", "int", "bool", "B"),
            $this->pg("Deklarasi variabel yang benar adalah?", "int angka = 10;", "int = 10 angka;", "angka int = 10;", "int angka : 10;", "A"),
            $this->pg("Tipe data bool menyimpan nilai?", "0 dan 1", "true/false", "karakter", "desimal", "B"),
            $this->pg("Nama variabel yang TIDAK valid?", "nilaiUjian", "_nilai", "2nilai", "nilai2", "C"),
            $this->pg("Tipe data float berukuran?", "2 byte", "4 byte", "8 byte", "16 byte", "B"),
            $this->pg("Tipe data double berukuran?", "4 byte", "6 byte", "8 byte", "10 byte", "C"),
            $this->pg("Inisialisasi string yang benar?", "string nama = \"Budi\";", "string nama; nama = Budi;", "string = \"Budi\" nama;", "nama string = \"Budi\";", "A"),
            $this->pg("Konvensi penamaan variabel di C++ umumnya?", "PascalCase", "snake_case", "camelCase", "UPPER_CASE", "C"),
            $this->pg("Tipe data tanpa tanda negatif adalah?", "int", "unsigned int", "float", "double", "B"),
            $this->pg("Keyword const artinya?", "Bisa diubah", "Tidak bisa diubah", "Hanya angka", "Hanya string", "B"),
            $this->pg("Literal adalah?", "Nilai tetap dalam kode", "Variabel", "Fungsi", "Tipe data", "A"),
            $this->pg("Type casting adalah?", "Mengubah tipe data", "Mengubah nilai", "Mengubah nama variabel", "Mengubah fungsi", "A"),
            $this->pg("Tipe data yang tepat untuk -5 adalah?", "unsigned int", "int", "bool", "string", "B"),
            $this->pg("Identifier yang valid adalah?", "my_variable", "2variable", "my-var", "class", "A"),
            $this->pg("sizeof() digunakan untuk?", "Mengetahui ukuran tipe data", "Mengubah ukuran", "Menghitung angka", "Membaca input", "A"),
            $this->pg("Ukuran int umumnya?", "2 byte", "4 byte", "8 byte", "16 byte", "B"),
            $this->pg("Escape sequence untuk newline?", "\\n", "/n", "&n", "#n", "A"),
            $this->pg("Deklarasi array yang benar?", "int arr[5];", "int arr = 5;", "arr int[5];", "array arr[5];", "A"),
            $this->pg("Typedef digunakan untuk?", "Alias tipe data", "Ubah tipe data", "Buat variabel", "Buat fungsi", "A"),
            $this->pg("Enum dideklarasikan dengan?", "enum Color {Red, Green, Blue};", "enum Color = {Red};", "color enum {Red};", "enum {Red} Color;", "A"),
            $this->pg("Header untuk string adalah?", "<iostream>", "<string>", "<cstring>", "<strings>", "B"),
            $this->pg("Konstanta adalah?", "Nilai tetap", "Nilai berubah", "Variabel", "Fungsi", "A"),
            $this->pg("Makro didefinisikan dengan?", "#define PI 3.14", "const PI = 3.14", "int PI = 3.14", "PI = 3.14", "A"),
            $this->pg("Keyword auto digunakan untuk?", "Inferensi tipe", "Variabel global", "Fungsi otomatis", "Loop otomatis", "A"),
            $this->pg("decltype digunakan untuk?", "Mengetahui tipe ekspresi", "Mendeklarasikan tipe", "Mengubah tipe", "Menghapus tipe", "A"),
            $this->pg("Apa itu pointer?", "Variabel yang menyimpan alamat memori", "Variabel biasa", "Tipe data", "Fungsi", "A"),
            $this->pg("Operator & pada variabel berarti?", "Alamat variabel", "Nilai variabel", "Pointer", "Reference", "A"),
            $this->pg("Reference di C++ ditandai dengan?", "& di tipe (int &x)", "* di tipe", "Tidak ada tanda", "&&", "A"),
            $this->pg("Apa perbedaan pointer dan reference?", "Pointer bisa null, reference tidak", "Sama", "Reference lebih cepat", "Pointer lebih aman", "A"),
        ];
    }

    // Tes (modul 3)
    private function soalMateri3Tes(): array
    {
        return [
            $this->pg("Apa output `int x = 5; int &y = x; y = 10; cout << x;`?", "5", "10", "15", "Error", "B"),
            $this->pg("`int *p = nullptr;` artinya?", "Pointer kosong", "Pointer ke alamat 0", "Pointer ke variabel", "Error", "A"),
            $this->pg("Perbedaan `const int *` dan `int * const`?", "Yang pertama pointer ke konstanta, yang kedua konstanta pointer", "Sama", "Pointer ke konstanta", "Konstanta pointer", "A"),
            $this->pg("Apa output `int arr[3] = {1,2,3}; cout << arr[1];`?", "1", "2", "3", "Error", "B"),
            $this->pg("`auto` dengan `decltype` digunakan untuk?", "Inferensi tipe kompleks", "Deklarasi fungsi", "Loop", "Makro", "A"),
            $this->pg("Apa itu lvalue?", "Ekspresi yang memiliki alamat memori", "Nilai sementara", "Konstanta", "Rvalue", "A"),
            $this->pg("Apa itu rvalue?", "Nilai sementara (tidak punya alamat)", "Ekspresi dengan alamat", "Variabel", "Konstanta", "A"),
            $this->pg("`int x = 5; int &r = x;` maka r adalah?", "Reference ke x", "Pointer ke x", "Salinan x", "Error", "A"),
            $this->pg("`int *p = new int(10); delete p;` untuk?", "Alokasi dan dealokasi heap", "Alokasi stack", "Alokasi array", "Error", "A"),
            $this->pg("Apa output `char c = 65; cout << c;`?", "65", "A", "a", "Error", "B"),
            $this->pg("`bool` di C++ berukuran?", "1 byte", "2 byte", "4 byte", "8 byte", "A"),
            $this->pg("Apa output `int x = 5 % 2; cout << x;`?", "2", "1", "0", "Error", "B"),
            $this->pg("`float f = 3.14f;` vs `double d = 3.14;` perbedaan?", "float 4 byte, double 8 byte", "Sama", "double lebih cepat", "float lebih presisi", "A"),
            $this->pg("`string s = \"Hello\" + \"World\";` akan?", "Error (tidak bisa + untuk string literal)", "HelloWorld", "Hello World", "Compile", "A"),
            $this->pg("`constexpr` berbeda dengan `const` karena?", "Konstanta waktu kompilasi", "Konstanta runtime", "Sama", "constexpr untuk fungsi", "A"),
            $this->pg("`std::array<int,3> arr = {1,2,3};` adalah?", "Array dengan size tetap", "Vector", "List", "Map", "A"),
            $this->pg("`vector<int> v = {1,2,3};` membutuhkan header?", "<vector>", "<list>", "<array>", "<map>", "A"),
            $this->pg("Apa output `int x = 0; cout << (x ? \"A\" : \"B\");`?", "A", "B", "0", "Error", "B"),
            $this->pg("`unsigned int` range-nya?", "0 sampai positif", "-2^31 sampai 2^31-1", "0 sampai 2^32-1", "Tidak ada batas", "C"),
            $this->pg("`long long` berukuran?", "4 byte", "8 byte", "16 byte", "2 byte", "B"),
            $this->pg("`wchar_t` digunakan untuk?", "Karakter lebar (Unicode)", "Karakter biasa", "Integer", "Float", "A"),
            $this->pg("`nullptr` adalah?", "Pointer null bertipe", "NULL", "0", "null", "A"),
            $this->pg("Apa output `int a[2][2] = {{1,2},{3,4}}; cout << a[1][0];`?", "1", "2", "3", "4", "C"),
            $this->pg("`int *arr = new int[5];` alokasi?", "Array di heap", "Array di stack", "Array statis", "Error", "A"),
            $this->pg("`delete[] arr;` untuk?", "Dealokasi array di heap", "Dealokasi pointer", "Dealokasi variabel", "Error", "A"),
            $this->pg("`std::string` dan `char*` perbedaan?", "string adalah class, char* adalah C-style string", "Sama", "string lebih lambat", "char* lebih aman", "A"),
            $this->pg("`c_str()` pada string mengembalikan?", "const char*", "string", "char", "int", "A"),
            $this->pg("`to_string(123)` mengubah?", "int ke string", "string ke int", "float ke string", "char ke int", "A"),
            $this->pg("`stoi(\"123\")` mengubah?", "string ke int", "int ke string", "float ke int", "char ke int", "A"),
            $this->pg("Apa output `int x = 5; int y = x++; cout << x << y;`?", "55", "65", "56", "Error", "C"),
        ];
    }

    // ─── MATERI 4: INPUT/OUTPUT ──────────────────────────────────
    // Latihan
    private function soalMateri4Latihan(): array
    {
        return [
            $this->pg("Perintah output di C++ adalah?", "print()", "scanf()", "cout <<", "cin >>", "C"),
            $this->pg("Perintah input di C++ adalah?", "cout <<", "cin >>", "read()", "input()", "B"),
            $this->pg("`cout << \"Nama: \" << nama;` menghasilkan?", "Nama: Budi", "Nama: Budi", "Nama: Budi", "Error", "A"),
            $this->pg("`endl` berfungsi untuk?", "Mengakhiri program", "Pindah baris baru", "Bersihkan variabel", "Hapus output", "B"),
            $this->pg("Membaca integer dengan `cin >> angka;`", "Benar", "Salah", "Hanya untuk float", "Hanya untuk string", "A"),
            $this->pg("Output `cout << \"Hasil: \" << a + b << endl;`", "Hasil: 8", "Hasil: a+b", "Hasil: 8", "Error", "A"),
            $this->pg("`using namespace std;` menghindari?", "Menulis std::", "Menulis endl", "Menulis cout", "Menulis return", "A"),
            $this->pg("Output `cout << \"5\" + 3;` akan?", "8", "53", "Error", "5", "C"),
            $this->pg("Membaca string dengan spasi menggunakan?", "cin >> s", "getline(cin, s)", "cin.getline(s)", "input(s)", "B"),
            $this->pg("`cin` adalah?", "Input stream", "Output stream", "File stream", "Error stream", "A"),
            $this->pg("`cout` adalah?", "Output stream", "Input stream", "File stream", "Error stream", "A"),
            $this->pg("`cerr` adalah?", "Output error", "Input error", "File error", "Output biasa", "A"),
            $this->pg("`clog` adalah?", "Output log", "Output error", "Input", "File", "A"),
            $this->pg("`getline` membaca?", "Satu baris string", "Satu karakter", "Angka", "File", "A"),
            $this->pg("`cin.get()` membaca?", "Satu karakter", "Satu baris", "Angka", "File", "A"),
            $this->pg("`cout << \"A\\tB\";` output?", "A B", "A\tB", "A    B", "AB", "B"),
            $this->pg("`cout << \"Hi\\n\";` output?", "Hi", "Hi\n", "Hi", "Error", "A"),
            $this->pg("`cin.ignore()` digunakan?", "Mengabaikan karakter di buffer", "Membaca karakter", "Menghapus input", "Menghentikan input", "A"),
            $this->pg("`cin.fail()` digunakan?", "Cek kegagalan input", "Cek sukses input", "Cek file", "Cek output", "A"),
            $this->pg("`cout << setw(5) << 123;` output?", "123", "  123", "123  ", "Error", "B"),
            $this->pg("`cout << fixed << setprecision(2) << 3.14159;` output?", "3.14", "3.141", "3.14159", "3", "A"),
            $this->pg("`showpoint` dengan 3.0 output?", "3", "3.0", "3.00", "3.000", "B"),
            $this->pg("`boolalpha` dengan true output?", "1", "true", "True", "TRUE", "B"),
            $this->pg("`hex` dengan 255 output?", "ff", "FF", "255", "0xFF", "A"),
            $this->pg("`oct` dengan 8 output?", "8", "10", "12", "1000", "B"),
            $this->pg("`uppercase` dengan hex 255 output?", "ff", "FF", "255", "0xFF", "B"),
            $this->pg("`left` manipulator untuk?", "Rata kiri", "Rata kanan", "Tengah", "Justify", "A"),
            $this->pg("`right` manipulator untuk?", "Rata kanan", "Rata kiri", "Tengah", "Justify", "A"),
            $this->pg("`setfill('*')` digunakan?", "Mengisi karakter kosong", "Mengubah warna", "Menambah spasi", "Menghapus output", "A"),
            $this->pg("`cout << setprecision(3) << 3.14159;` output?", "3.14", "3.141", "3.1416", "3.142", "B"),
        ];
    }

    // Tes (modul 4)
    private function soalMateri4Tes(): array
    {
        return [
            $this->pg("Perbedaan `cin >>` dan `getline`?", "cin >> sampai spasi, getline satu baris", "Sama", "getline lebih cepat", "cin >> satu baris", "A"),
            $this->pg("Apa output `cout << setw(5) << setfill('0') << 42;`?", "00042", "42   ", "   42", "42", "A"),
            $this->pg("`getline(cin, s, ',')` delimiter?", "Koma", "Spasi", "Newline", "Tab", "A"),
            $this->pg("`cin.ignore(100, '\\n')` artinya?", "Abaikan 100 karakter atau sampai newline", "Baca 100 karakter", "Abaikan newline", "Baca sampai newline", "A"),
            $this->pg("`cout << boolalpha << false;` output?", "false", "0", "False", "FALSE", "A"),
            $this->pg("`cout << hex << showbase << 255;` output?", "0xff", "ff", "255", "0xFF", "A"),
            $this->pg("`cin` dan `cout` adalah?", "Stream object", "Fungsi", "Tipe data", "Library", "A"),
            $this->pg("`rdbuf()` digunakan?", "Mengakses stream buffer", "Membaca buffer", "Menulis buffer", "Menghapus buffer", "A"),
            $this->pg("`streambuf` adalah?", "Base class untuk stream buffer", "Stream object", "Tipe data", "Fungsi", "A"),
            $this->pg("`ifstream` dan `ofstream` ada di header?", "<fstream>", "<iostream>", "<string>", "<cstdio>", "A"),
            $this->pg("Membuka file untuk membaca: `ifstream file(\"data.txt\");`", "Benar", "Salah", "Hanya untuk menulis", "Error", "A"),
            $this->pg("Menulis ke file: `file << data;`", "Benar", "Salah", "Hanya untuk membaca", "Error", "A"),
            $this->pg("`file.close()` digunakan?", "Menutup file", "Membuka file", "Membaca file", "Menulis file", "A"),
            $this->pg("`file.is_open()` untuk?", "Cek apakah file terbuka", "Cek file ada", "Cek file kosong", "Cek error", "A"),
            $this->pg("`file.eof()` untuk?", "Cek akhir file", "Cek error", "Cek file terbuka", "Cek posisi", "A"),
            $this->pg("`file.seekg(0, ios::beg)` artinya?", "Pindah ke awal file", "Pindah ke akhir file", "Baca 0 byte", "Error", "A"),
            $this->pg("`file.tellg()` mengembalikan?", "Posisi pointer saat ini", "Ukuran file", "Nama file", "Error", "A"),
            $this->pg("`ios::in` dan `ios::out` adalah?", "Mode file (input/output)", "Mode buffer", "Mode encoding", "Error", "A"),
            $this->pg("`fstream` mendukung?", "Baca dan tulis file", "Hanya baca", "Hanya tulis", "Tidak untuk file", "A"),
            $this->pg("Perbedaan `endl` dan `\\n` pada file?", "endl flush, \\n tidak", "Sama", "\\n lebih cepat", "endl lebih cepat", "A"),
            $this->pg("`stringstream` digunakan?", "Stream untuk string", "Stream untuk file", "Stream untuk input", "Stream untuk output", "A"),
            $this->pg("`ostringstream` dan `istringstream` ada di header?", "<sstream>", "<iostream>", "<string>", "<fstream>", "A"),
            $this->pg("`cout << setprecision(2) << 3.14159;` output?", "3.14", "3.141", "3.1416", "3.142", "A"),
            $this->pg("`cout << scientific << 3.14159;` output?", "3.14e+00", "3.14159", "3.14", "314.159e-2", "A"),
            $this->pg("`cout << fixed << 3.14;` output?", "3.140000", "3.14", "3.1", "3.0", "A"),
            $this->pg("`cin >> ws;` digunakan?", "Melewati whitespace", "Membaca whitespace", "Mengabaikan input", "Error", "A"),
            $this->pg("`getline` dengan delimiter default?", "\\n", "Spasi", "Tab", "Koma", "A"),
            $this->pg("`cout << setprecision(0) << 3.9;` output?", "4", "3", "3.9", "Error", "A"),
            $this->pg("`ios::app` pada file berarti?", "Append (tambah di akhir)", "Overwrite", "Read", "Write", "A"),
            $this->pg("`file.flush()` untuk?", "Menyimpan buffer ke file", "Menutup file", "Membaca file", "Menghapus file", "A"),
        ];
    }

    // ─── MATERI 5: PERCABANGAN ────────────────────────────────────
    // Latihan
    private function soalMateri5Latihan(): array
    {
        return [
            $this->pg("Output `int x = 5; if (x == 5) cout << \"Ya\";`?", "Ya", "Tidak", "Error", "5", "A"),
            $this->pg("Operator kesamaan adalah?", "=", ":=", "==", "===", "C"),
            $this->pg("Penulisan if yang benar?", "if (x > 5) { }", "if x > 5 { }", "if [x > 5] { }", "if x > 5 then { }", "A"),
            $this->pg("`&&` berarti?", "DAN", "ATAU", "BUKAN", "SAMA", "A"),
            $this->pg("`||` berarti?", "ATAU", "DAN", "BUKAN", "SAMA", "A"),
            $this->pg("`!` berarti?", "BUKAN", "DAN", "ATAU", "SAMA", "A"),
            $this->pg("Output `if (5 > 3) cout << \"A\"; else cout << \"B\";`?", "A", "B", "Error", "5", "A"),
            $this->pg("`!=` berarti?", "Tidak sama", "Sama", "Lebih besar", "Lebih kecil", "A"),
            $this->pg("Operator ternary?", "? :", "&&", "||", "!", "A"),
            $this->pg("Output `int x = 5; if (x) cout << \"Ya\";`?", "Ya", "Tidak", "Error", "5", "A"),
            $this->pg("`else if` penulisan benar?", "else if (x > 5) { }", "else if x > 5 { }", "elseif (x > 5) { }", "else if [x > 5] { }", "A"),
            $this->pg("Output `int x = 0; if (x) cout << \"A\"; else cout << \"B\";`?", "A", "B", "Error", "0", "B"),
            $this->pg("`switch` digunakan untuk?", "Multiple pilihan", "Loop", "Fungsi", "Array", "A"),
            $this->pg("`switch` penulisan benar?", "switch (x) { case 1: ... }", "switch x { case 1: ... }", "switch [x] { case 1: ... }", "switch (x) { case 1; ... }", "A"),
            $this->pg("`default` di switch artinya?", "Case jika tidak ada yang cocok", "Case pertama", "Case terakhir", "Tidak ada", "A"),
            $this->pg("`break` di switch?", "Keluar switch", "Lanjut case", "Ulang switch", "Error", "A"),
            $this->pg("Output `int x = 2; switch(x) { case 1: cout<<\"A\"; break; case 2: cout<<\"B\"; break; }`?", "A", "B", "AB", "Error", "B"),
            $this->pg("`if (x = 5)` vs `if (x == 5)`?", "Assignment vs comparison", "Sama", "Error", "Tidak ada beda", "A"),
            $this->pg("Output `int x = 10; if (x > 5 && x < 20) cout << \"A\";`?", "A", "Tidak", "Error", "10", "A"),
            $this->pg("Output `int x = 20; if (x > 5 || x < 10) cout << \"A\"; else cout << \"B\";`?", "A", "B", "Error", "20", "A"),
            $this->pg("Short-circuit evaluation artinya?", "Tidak mengevaluasi jika hasil sudah diketahui", "Evaluasi semua", "Error", "Tidak ada", "A"),
            $this->pg("`switch` hanya bisa untuk tipe?", "int dan char", "Semua tipe", "String", "Boolean", "A"),
            $this->pg("Fall through di switch terjadi?", "Jika tidak ada break, eksekusi case berikutnya", "Error", "Case kosong", "Default", "A"),
            $this->pg("Output `int x = -1; if (x) cout << \"A\"; else cout << \"B\";`?", "A", "B", "Error", "-1", "A"),
            $this->pg("Manakah yang dievaluasi lebih dulu && atau ||?", "&&", "||", "Sama", "Tergantung", "A"),
            $this->pg("Dangling else?", "else terikat dengan if terdekat", "Error", "Tidak ada", "Sama", "A"),
            $this->pg("Output `int x = 3; if (x > 5) cout<<\"A\"; else if (x > 2) cout<<\"B\"; else cout<<\"C\";`?", "A", "B", "C", "Error", "B"),
            $this->pg("Ternary `x > 5 ? \"A\" : \"B\"` output untuk x=7?", "A", "B", "7", "Error", "A"),
            $this->pg("`switch` lebih efisien dari if-else?", "Ya untuk banyak case", "Tidak", "Sama", "Tergantung", "A"),
            $this->pg("Logical NOT `!true`?", "false", "true", "error", "1", "A"),
        ];
    }

    // Tes (modul 5)
    private function soalMateri5Tes(): array
    {
        return [
            $this->pg("Apa output `int x = 5; if (x = 10) cout << \"A\"; else cout << \"B\";`?", "A (karena assignment menghasilkan 10, true)", "B", "Error", "10", "A"),
            $this->pg("Perbedaan `if (x == 5)` dan `if (x = 5)`?", "Yang pertama comparison, yang kedua assignment", "Sama", "Error", "Tidak ada", "A"),
            $this->pg("Output `int x = 3, y = 4; if (x > 2 || y > 5) cout << \"A\";`?", "A", "Tidak", "Error", "3", "A"),
            $this->pg("`switch` dengan case menggunakan break untuk?", "Mencegah fall through", "Mengakhiri program", "Lanjut ke case berikutnya", "Error", "A"),
            $this->pg("Output `int x = 1; switch(x) { case 1: cout<<\"A\"; case 2: cout<<\"B\"; }`?", "AB", "A", "B", "Error", "A"),
            $this->pg("Ternary bersarang: `x > 0 ? (x > 5 ? \"A\" : \"B\") : \"C\"` untuk x=3?", "B", "A", "C", "Error", "A"),
            $this->pg("`if (x > 5 && y > 5)` dievaluasi?", "Keduanya true", "Salah satu true", "Tidak ada", "Error", "A"),
            $this->pg("`if (x > 5 || y > 5)` dievaluasi?", "Salah satu true", "Keduanya true", "Tidak ada", "Error", "A"),
            $this->pg("`! (x > 5)` ekivalen dengan?", "x <= 5", "x < 5", "x >= 5", "x == 5", "A"),
            $this->pg("`if (x)` dan `if (x != 0)`?", "Sama", "Berbeda", "Error", "Tidak ada", "A"),
            $this->pg("Output `int x = 0; if (x > 0) cout << \"A\"; else if (x < 0) cout << \"B\"; else cout << \"C\";`?", "C", "A", "B", "Error", "A"),
            $this->pg("`switch` tidak bisa menggunakan tipe?", "float", "int", "char", "enum", "A"),
            $this->pg("`case` di switch harus berupa?", "Konstanta integer", "Variabel", "String", "Boolean", "A"),
            $this->pg("`default` di switch bisa diletakkan?", "Di mana saja", "Hanya di akhir", "Hanya di awal", "Tidak boleh", "A"),
            $this->pg("Output `int x = 5; if (x > 3 && x < 8) cout << \"A\";`?", "A", "Tidak", "Error", "5", "A"),
            $this->pg("Operator logika `&&` memiliki prioritas lebih tinggi dari `||`?", "Ya", "Tidak", "Sama", "Tergantung", "A"),
            $this->pg("`if (x > 5) { } else if (x > 3) { }` jika x=4?", "Eksekusi else if", "Eksekusi if", "Tidak ada", "Error", "A"),
            $this->pg("Dangling else: `if (a) if (b) x++; else y++;` else milik?", "if (b)", "if (a)", "Error", "Tidak", "A"),
            $this->pg("Ternary bisa digunakan untuk?", "Menghasilkan nilai", "Loop", "Deklarasi", "Fungsi", "A"),
            $this->pg("Output `int x = 10; int y = (x > 5) ? 100 : 200; cout << y;`?", "100", "200", "10", "Error", "A"),
            $this->pg("`if (x > 5) { }` jika x=5?", "Tidak masuk", "Masuk", "Error", "5", "A"),
            $this->pg("`if (x >= 5)` dan `if (x > 4)`?", "Sama untuk integer", "Berbeda", "Error", "Tidak ada", "A"),
            $this->pg("Output `int x = 7; if (x > 5 && x < 6) cout << \"A\"; else if (x > 6) cout << \"B\";`?", "B", "A", "Error", "7", "A"),
            $this->pg("`switch` dengan `case 'A':`?", "Bisa", "Tidak bisa", "Hanya int", "Error", "A"),
            $this->pg("`break` di switch berbeda dengan `continue`?", "break keluar, continue lanjut", "Sama", "break lanjut", "continue keluar", "A"),
            $this->pg("`if (x = 5)` akan menghasilkan?", "True (nilai 5)", "False", "Error", "5", "A"),
            $this->pg("`if (x == 5)` akan menghasilkan?", "True jika x==5", "True selalu", "False selalu", "Error", "A"),
            $this->pg("`else` tanpa `if` sebelumnya?", "Error", "Boleh", "Tidak ada", "Warning", "A"),
            $this->pg("Output `int x = 2; if (x > 5) cout << \"A\"; else if (x > 1) cout << \"B\"; else cout << \"C\";`?", "B", "A", "C", "Error", "A"),
            $this->pg("`switch` case bisa menggunakan `default` tanpa case?", "Bisa", "Tidak", "Hanya jika ada case", "Error", "A"),
        ];
    }

    // ─── MATERI 6: PERULANGAN ─────────────────────────────────────
    // Latihan
    private function soalMateri6Latihan(): array
    {
        return [
            $this->pg("Loop `for (int i = 0; i < 5; i++)` berapa kali?", "4", "5", "6", "0", "B"),
            $this->pg("`i++` artinya?", "Menambah i", "Mengurangi i", "Mengulang loop", "Menghentikan loop", "A"),
            $this->pg("Loop yang PASTI dijalankan minimal sekali?", "do...while", "for", "while", "foreach", "A"),
            $this->pg("Output `for (int i = 1; i <= 3; i++) cout << i;`?", "123", "012", "1234", "Error", "A"),
            $this->pg("Kapan pakai while?", "Jumlah iterasi tidak pasti", "Jumlah pasti", "Selalu", "Tidak ada beda", "A"),
            $this->pg("Penyebab infinite loop?", "int i=0; while(i<5) { cout<<i; }", "for(int i=0; i<5; i++)", "while(true){ break; }", "do{}while(false);", "A"),
            $this->pg("`break` dalam loop?", "Hentikan loop", "Lanjut iterasi berikutnya", "Ulang loop", "Hapus variabel", "A"),
            $this->pg("`continue` dalam loop?", "Lanjut iterasi berikutnya", "Hentikan loop", "Ulang loop", "Sama break", "A"),
            $this->pg("Output `int i=0; while(i<3) { cout<<i; i++; }`?", "012", "123", "0123", "Error", "A"),
            $this->pg("Output `int i=0; do { cout<<i; i++; } while(i<3);`?", "012", "123", "0123", "Error", "A"),
            $this->pg("`for (int i = 5; i > 0; i--)` berapa kali?", "5", "4", "6", "0", "A"),
            $this->pg("Nested loop adalah?", "Loop dalam loop", "Loop berurutan", "Loop bersamaan", "Loop paralel", "A"),
            $this->pg("Range-based for: `for (int x : arr)`", "Iterasi tiap elemen", "Iterasi indeks", "Iterasi pointer", "Error", "A"),
            $this->pg("Output `int arr[] = {1,2,3}; for(int x: arr) cout<<x;`?", "123", "1 2 3", "1,2,3", "Error", "A"),
            $this->pg("`while (true)` berjalan?", "Selamanya (tanpa break)", "Sekali", "Tidak pernah", "Error", "A"),
            $this->pg("Keluar dari infinite loop dengan?", "break", "continue", "exit", "return", "A"),
            $this->pg("BUKAN loop di C++?", "foreach", "for", "while", "do", "A"),
            $this->pg("`for(int i=0, j=5; i<5; i++, j--)` valid?", "Ya", "Tidak", "Error", "Hanya di C++11", "A"),
            $this->pg("Output `for(int i=0; i<5; i+=2) cout<<i;`?", "024", "01234", "0246", "Error", "A"),
            $this->pg("`for(;;)` adalah?", "Infinite loop", "Loop tak berakhir", "Error", "Sama dengan for", "A"),
            $this->pg("`while (i < 5 && j < 5)` valid?", "Ya", "Tidak", "Error", "Hanya di C", "A"),
            $this->pg("Output `while(i<3) { if(i==2) break; cout<<i; i++; }`?", "01", "012", "0 1 2", "Error", "A"),
            $this->pg("`continue` dalam for i=0..2, jika i==1 continue, output?", "0 2", "0 1 2", "0 2 3", "Error", "A"),
            $this->pg("Output nested `for(i=0;i<2;i++) for(j=0;j<2;j++) cout<<i<<j;`?", "00 01 10 11", "01 23", "00 11", "Error", "A"),
            $this->pg("Iterasi adalah?", "Satu kali eksekusi loop", "Akhir loop", "Awal loop", "Error loop", "A"),
            $this->pg("`do { } while (condition);` penulisan benar?", "Benar", "Salah (harus tanpa titik koma)", "Error", "Tidak ada", "A"),
            $this->pg("Output `do { cout<<0; } while(false);`?", "0", "Tidak", "Error", "0 0", "A"),
            $this->pg("`while (i < 5) { i++; }` jika i=0, iterasi?", "5", "4", "6", "0", "A"),
            $this->pg("Range-based for bisa untuk?", "Array dan container", "Hanya array", "Hanya vector", "Hanya string", "A"),
            $this->pg("`break` dan `continue` hanya berlaku untuk?", "Loop dan switch", "Semua blok", "Fungsi", "Class", "A"),
        ];
    }

    // Tes (modul 6)
    private function soalMateri6Tes(): array
    {
        return [
            $this->pg("Output `for(int i=0; i<10; i++) { if(i==5) break; cout<<i; }`?", "01234", "012345", "0123456", "Error", "A"),
            $this->pg("Output `for(int i=0; i<10; i++) { if(i%2==0) continue; cout<<i; }`?", "13579", "02468", "12345", "Error", "A"),
            $this->pg("Perbedaan `for` dan `while`?", "for inisialisasi di dalam, while di luar", "Sama", "while lebih cepat", "for hanya angka", "A"),
            $this->pg("`do-while` dieksekusi?", "Minimal sekali", "Nol kali", "Tergantung kondisi", "Error", "A"),
            $this->pg("Output nested `for(i=1;i<=3;i++){ for(j=1;j<=i;j++) cout<<j; cout<<endl; }`?", "1\n12\n123", "123\n123\n123", "1\n22\n333", "Error", "A"),
            $this->pg("`for (auto x : container)` membutuhkan?", "Container dengan begin/end", "Array statis", "Pointer", "Tidak ada", "A"),
            $this->pg("`for (int i = 0; i < n; ++i)` vs `i++`?", "++i lebih efisien untuk tipe kompleks", "Sama", "i++ lebih cepat", "Tidak ada beda", "A"),
            $this->pg("Output `int i=0; while(i<3) { i++; } cout<<i;`?", "3", "2", "4", "Error", "A"),
            $this->pg("`while (true) { if (condition) break; }` digunakan?", "Loop sampai kondisi terpenuhi", "Infinite loop", "Error", "Tidak ada", "A"),
            $this->pg("`continue` dalam nested loop mempengaruhi?", "Loop dalam (inner) saja", "Loop luar", "Semua loop", "Error", "A"),
            $this->pg("`break` dalam nested loop mempengaruhi?", "Loop dalam (inner) saja", "Loop luar", "Semua loop", "Error", "A"),
            $this->pg("Output `for(int i=0; i<3; i++) { for(int j=0; j<3; j++) { if(j==1) break; cout<<i<<j; } }`?", "00 10 20", "00 01 10 11", "00 01 02", "Error", "A"),
            $this->pg("`while (i < 5) { i += 2; }` jika i=0, iterasi?", "3 (i=0,2,4)", "2", "5", "Error", "A"),
            $this->pg("`for (int i = 10; i > 0; i -= 2)` output?", "10 8 6 4 2", "10 9 8 7 6", "10 8 6 4 2 0", "Error", "A"),
            $this->pg("Range-based for dengan referensi: `for (auto &x : arr) { x *= 2; }`", "Mengubah elemen asli", "Mengubah salinan", "Error", "Tidak ada efek", "A"),
            $this->pg("`for (int i = 0; i < 5; i++) { if (i == 2) continue; cout << i; }` output?", "0134", "01234", "0124", "Error", "A"),
            $this->pg("`do { } while (0);` berjalan?", "Sekali", "Tidak pernah", "Error", "Tak hingga", "A"),
            $this->pg("Loop tak terbatas yang benar?", "while(true){}", "for(;true;){}", "do{}while(1);", "Semua benar", "D"),
            $this->pg("`while (i < 5) { if (i == 2) { i++; continue; } cout<<i; i++; }` output?", "0 1 3 4", "0 1 2 3", "0 1 3 4 5", "Error", "A"),
            $this->pg("Nested loop untuk matriks: `for(i=0;i<2;i++) for(j=0;j<2;j++) cout<<a[i][j];`", "Iterasi elemen matriks", "Iterasi baris", "Iterasi kolom", "Error", "A"),
            $this->pg("`for (int i = 0; i < 10; ++i) { if (i % 3 == 0) continue; cout << i; }` output?", "124578", "123456789", "0123456789", "Error", "A"),
            $this->pg("`for` tanpa inisialisasi: `for (; i < 5; i++)` valid?", "Ya, jika i dideklarasi sebelumnya", "Tidak", "Error", "Hanya di C", "A"),
            $this->pg("`while (--i)` dan `while (i--)` perbedaan?", "--i decrement dulu, i-- setelah", "Sama", "Error", "Tidak ada", "A"),
            $this->pg("Output `int i=0; do { cout<<i; } while(++i<3);`?", "012", "123", "0123", "Error", "A"),
            $this->pg("`for (int &x : arr)` artinya?", "x adalah referensi ke elemen", "x adalah salinan", "x adalah pointer", "Error", "A"),
            $this->pg("`for (const auto &x : arr)` digunakan untuk?", "Iterasi tanpa modifikasi, efisien", "Modifikasi elemen", "Error", "Tidak ada", "A"),
            $this->pg("Output `int i=0; while(i<3) { i++; if(i==2) continue; cout<<i; }`?", "13", "123", "12", "Error", "A"),
            $this->pg("`break` bisa digunakan di?", "Loop dan switch", "Hanya loop", "Hanya switch", "Semua blok", "A"),
            $this->pg("`continue` bisa digunakan di?", "Loop", "Switch", "Loop dan switch", "Semua blok", "A"),
            $this->pg("`for (int i = 0; i < 5; i++) { for (int j = 0; j < 5; j++) { if (j == 2) break; } }` total iterasi i?", "5 (loop luar tetap)", "10", "15", "Error", "A"),
        ];
    }
}
