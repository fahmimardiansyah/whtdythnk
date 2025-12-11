<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            // Lifestyle
            [
                'category_id' => 1,
                'title' => '5 Kebiasaan Pagi yang Bisa Mengubah Hidupmu',
                'slug' => Str::slug('5 Kebiasaan Pagi yang Bisa Mengubah Hidupmu'),
                'cover' => 'img/1.png',
                'excerpt' => 'Rutinitas pagi yang sederhana bisa membentuk produktivitas sepanjang hari...',
                'content' => 'Bangun lebih awal, journaling, minum air putih, dan olahraga ringan terbukti meningkatkan fokus serta mood.',
                'author_name' => 'Admin',
                'views' => 32,
                'likes' => 10,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'title' => 'Cara Menata Kamar untuk Mood yang Lebih Baik',
                'slug' => Str::slug('Cara Menata Kamar untuk Mood yang Lebih Baik'),
                'cover' => 'img/2.png',
                'excerpt' => 'Kamar adalah tempat beristirahat, suasananya mempengaruhi kesehatan mental...',
                'content' => 'Decluttering, pencahayaan hangat, dan sentuhan dekorasi minimalis bisa membuat kamar terasa lebih nyaman.',
                'author_name' => 'Admin',
                'views' => 17,
                'likes' => 6,
                'is_featured' => false,
            ],

            // Movie
            [
                'category_id' => 2,
                'title' => 'Rekomendasi Film Terbaik Tahun 2024 yang Wajib Kamu Tonton',
                'slug' => Str::slug('Rekomendasi Film Terbaik Tahun 2024 yang Wajib Kamu Tonton'),
                'cover' => 'img/4.png',
                'excerpt' => 'Tahun 2024 menghadirkan banyak film berkualitas dari berbagai genre...',
                'content' => 'Mulai dari sci-fi, drama, hingga thriller, daftar ini merangkum film dengan rating tertinggi dan antusiasme besar dari penonton.',
                'author_name' => 'Admin',
                'views' => 54,
                'likes' => 15,
                'is_featured' => true,
            ],
            [
                'category_id' => 2,
                'title' => 'Kenapa Film Horror Modern Terasa Lebih Menegangkan?',
                'slug' => Str::slug('Kenapa Film Horror Modern Terasa Lebih Menegangkan'),
                'cover' => 'img/4.png',
                'excerpt' => 'Film horror sekarang lebih fokus pada psychological fear daripada jump scare...',
                'content' => 'Pendekatan baru membuat penonton merasa lebih dekat dengan karakter, sehingga ketegangan terasa lebih nyata.',
                'author_name' => 'Admin',
                'views' => 28,
                'likes' => 8,
                'is_featured' => false,
            ],

            // Music
            [
                'category_id' => 3,
                'title' => 'Genre Musik yang Paling Banyak Didengarkan Tahun Ini',
                'slug' => Str::slug('Genre Musik yang Paling Banyak Didengarkan Tahun Ini'),
                'cover' => 'img/5.png',
                'excerpt' => 'Tren musik terus berubah setiap tahun, dan tahun ini penuh kejutan...',
                'content' => 'Pop masih mendominasi, namun genre seperti R&B alternatif dan indie naik pesat berkat platform streaming.',
                'author_name' => 'Admin',
                'views' => 40,
                'likes' => 12,
                'is_featured' => true,
            ],
            [
                'category_id' => 3,
                'title' => 'Mengapa Musik Bisa Meningkatkan Produktivitas?',
                'slug' => Str::slug('Mengapa Musik Bisa Meningkatkan Produktivitas'),
                'cover' => 'img/6.png',
                'excerpt' => 'Beberapa jenis musik terbukti mampu meningkatkan fokus dan konsentrasi...',
                'content' => 'Musik instrumental, lo-fi, dan classical membantu menstimulasi otak tanpa mengganggu proses berpikir.',
                'author_name' => 'Admin',
                'views' => 21,
                'likes' => 7,
                'is_featured' => true,
            ],

            // Self Improvement
            [
                'category_id' => 4,
                'title' => 'Cara Mengatur Waktu Agar Lebih Produktif',
                'slug' => Str::slug('Cara Mengatur Waktu Agar Lebih Produktif'),
                'cover' => 'img/7.png',
                'excerpt' => 'Time management adalah keterampilan penting yang sering diabaikan...',
                'content' => 'Menggunakan teknik Pomodoro, batching tasks, dan membuat to-do list bisa membantu kamu jauh lebih produktif.',
                'author_name' => 'Admin',
                'views' => 60,
                'likes' => 20,
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'title' => 'Cara Menghindari Burnout di Era Digital',
                'slug' => Str::slug('Cara Menghindari Burnout di Era Digital'),
                'cover' => 'img/8.png',
                'excerpt' => 'Burnout makin sering terjadi karena tekanan pekerjaan dan distraksi online...',
                'content' => 'Meditasi, perencanaan kerja yang jelas, dan digital detox terbukti efektif mengurangi stres.',
                'author_name' => 'Admin',
                'views' => 14,
                'likes' => 5,
                'is_featured' => false,
            ],
        ];

        DB::table('articles')->insert($articles);
    }
}
