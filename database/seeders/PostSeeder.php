<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\Writer;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataScience = Category::where('slug', 'data-science')->first();
        $networkSecurity = Category::where('slug', 'network-security')->first();

        $bia = Writer::where('name', 'Bia Mecca Annisa')->first();
        $abi = Writer::where('name', 'Abi Firmansyah')->first();


        Post::create([
            'category_id' => $dataScience->id,
            'writer_id' => $bia->id,
            'title' => 'Machine Learning',
            'slug' => 'machine-learning',
            'image_path' => 'images/ml.jpg',
            'excerpt' => 'Di tengah pesatnya perkembangan teknologi kecerdasan buatan atau artificial intelligence (AI)....',
            'body' => 'Teknologi machine learning (ML) adalah mesin yang dikembangkan untuk bisa belajar dengan sendirinya tanpa arahan dari penggunanya. Pembelajaran mesin dikembangkan berdasarkan disiplin ilmu lainnya seperti statistika, matematika dan data mining sehingga mesin dapat belajar dengan menganalisa data tanpa perlu di program ulang atau diperintah.Dalam hal ini machine learning memiliki kemampuan untuk memperoleh data yang ada dengan perintah ia sendiri. ML juga dapat mempelajari data yang ada dan data yang ia peroleh sehingga bisa melakukan tugas tertentu. Tugas yang dapat dilakukan oleh ML pun sangat beragam, tergantung dari apa yang ia pelajari. ',
            'published_at' => now()->subDays(1),
        ]);

        Post::create([
            'category_id' => $dataScience->id,
            'writer_id' => $bia->id,
            'title' => 'Deep Learning',
            'slug' => 'deep-learning',
            'image_path' => 'images/dl.jpg',
            'excerpt' => 'Deep learning merupakan subbidang machine learning yang algoritmanya terinspirasi dari struktur otak.... ',
            'body' => 'Deep learning merupakan subbidang machine learning yang algoritmanya terinspirasi dari struktur otak.... ',
            'published_at' => now()->subDays(2),
        ]);

        Post::create([
            'category_id' => $dataScience->id,
            'writer_id' => $bia->id,
            'title' => 'Natural Language Processing',
            'slug' => 'natural-language-processing',
            'image_path' => 'images/nlp.jpg',
            'excerpt' => 'Natural Language Processing (NLP) merupakan salah satu cabang ilmu AI yang berfokus pada pengolahan.... ',
            'body' => 'Natural Language Processing (NLP) merupakan salah satu cabang ilmu AI yang berfokus pada pengolahan.... ',
            'published_at' => now()->subDays(3),
        ]);


        Post::create([
            'category_id' => $networkSecurity->id,
            'writer_id' => $abi->id,
            'title' => 'Software Security',
            'slug' => 'software-security',
            'image_path' => 'images/soft-sec.jpg',
            'excerpt' => 'Software Security adalah praktik penting untuk melindungi aplikasi dari ancaman dan kerentanan...',
            'body' => 'Software Security adalah praktik penting untuk melindungi aplikasi dari ancaman dan kerentanan... (Ini adalah isi body lengkap untuk Software Security)',
            'published_at' => now()->subDays(4),
        ]);

        Post::create([
            'category_id' => $networkSecurity->id,
            'writer_id' => $abi->id,
            'title' => 'Network Administration',
            'slug' => 'network-administration',
            'image_path' => 'images/net-admin.jpg',
            'excerpt' => 'Network Administration mencakup tugas pengelolaan, pemeliharaan, dan pengamanan jaringan komputer...',
            'body' => 'Network Administration mencakup tugas pengelolaan, pemeliharaan, dan pengamanan jaringan komputer...',
            'published_at' => now()->subDays(5),
        ]);

        Post::create([
            'category_id' => $networkSecurity->id,
            'writer_id' => $abi->id,
            'title' => 'Popular Network Technology',
            'slug' => 'popular-network-technology',
            'image_path' => 'images/net-tech.jpg',
            'excerpt' => 'Membahas teknologi jaringan populer seperti 5G, IoT, dan Software-Defined Networking ',
            'body' => 'Membahas teknologi jaringan populer seperti 5G, IoT, dan Software-Defined Networking (SDN)... ',
            'published_at' => now()->subDays(6),
        ]);
    }
}
