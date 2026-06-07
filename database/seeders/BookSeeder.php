<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            // ── Buku Fisik ──
            [
                'title'          => 'Clean Code',
                'author'         => 'Robert C. Martin',
                'type'           => 'physical',
                'isbn'           => '978-0132350884',
                'description'    => 'Panduan menulis kode yang bersih, mudah dibaca, dan mudah dipelihara. Wajib baca untuk setiap programmer.',
                'stock'          => 12,
                'shelf_location' => 'A-03',
                'cover_url'      => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'       => 'Teknologi',
            ],
            [
                'title'          => 'Design Patterns',
                'author'         => 'Erich Gamma et al.',
                'type'           => 'physical',
                'isbn'           => '978-0201633610',
                'description'    => 'Kumpulan pola desain perangkat lunak klasik yang menjadi fondasi arsitektur software modern.',
                'stock'          => 5,
                'shelf_location' => 'A-05',
                'cover_url'      => 'https://images.unsplash.com/photo-1516259762381-22954d7d3ad2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'       => 'Teknologi',
            ],
            [
                'title'          => 'Laskar Pelangi',
                'author'         => 'Andrea Hirata',
                'type'           => 'physical',
                'isbn'           => '978-9793062792',
                'description'    => 'Kisah inspiratif tentang perjuangan anak-anak Belitung dalam mengejar pendidikan.',
                'stock'          => 8,
                'shelf_location' => 'B-01',
                'cover_url'      => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'       => 'Fiksi',
            ],
            [
                'title'          => 'Sapiens: A Brief History of Humankind',
                'author'         => 'Yuval Noah Harari',
                'type'           => 'physical',
                'isbn'           => '978-0062316097',
                'description'    => 'Perjalanan sejarah umat manusia dari Zaman Batu hingga era modern.',
                'stock'          => 3,
                'shelf_location' => 'C-02',
                'cover_url'      => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'       => 'Sains',
            ],
            [
                'title'          => 'Rich Dad Poor Dad',
                'author'         => 'Robert T. Kiyosaki',
                'type'           => 'physical',
                'isbn'           => '978-1612680194',
                'description'    => 'Pelajaran keuangan yang tidak diajarkan di sekolah — cara berpikir tentang uang dan investasi.',
                'stock'          => 7,
                'shelf_location' => 'D-01',
                'cover_url'      => 'https://images.unsplash.com/photo-1554774853-719586f82d77?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'       => 'Bisnis',
            ],

            // ── E-Book ──
            [
                'title'       => 'Laravel Up & Running',
                'author'      => 'Matt Stauffer',
                'type'        => 'ebook',
                'isbn'        => '978-1098153267',
                'description' => 'Panduan lengkap framework Laravel untuk developer PHP modern.',
                'file_url'    => 'https://drive.google.com/file/d/example-laravel/view',
                'cover_url'   => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'    => 'Teknologi',
            ],
            [
                'title'       => 'Vue.js 3 Handbook',
                'author'      => 'Flavio Copes',
                'type'        => 'ebook',
                'isbn'        => '978-0000000001',
                'description' => 'Buku pegangan Vue.js 3 dari dasar hingga mahir.',
                'file_url'    => 'https://drive.google.com/file/d/example-vuejs/view',
                'cover_url'   => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'    => 'Teknologi',
            ],
            [
                'title'       => 'Filosofi Teras',
                'author'      => 'Henry Manampiring',
                'type'        => 'ebook',
                'isbn'        => '978-6020633121',
                'description' => 'Pengantar filsafat Stoa untuk kehidupan sehari-hari yang lebih tenang dan bermakna.',
                'file_url'    => 'https://drive.google.com/file/d/example-filosofi/view',
                'cover_url'   => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'    => 'Pendidikan',
            ],
            [
                'title'       => 'Atomic Habits',
                'author'      => 'James Clear',
                'type'        => 'ebook',
                'isbn'        => '978-0735211292',
                'description' => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk secara bertahap.',
                'file_url'    => 'https://drive.google.com/file/d/example-habits/view',
                'cover_url'   => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'    => 'Bisnis',
            ],
            [
                'title'       => 'A Brief History of Time',
                'author'      => 'Stephen Hawking',
                'type'        => 'ebook',
                'isbn'        => '978-0553380163',
                'description' => 'Penjelasan kosmologi dan fisika untuk pembaca umum dari fisikawan legendaris.',
                'file_url'    => 'https://drive.google.com/file/d/example-time/view',
                'cover_url'   => 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category'    => 'Sains',
            ],
        ];

        foreach ($books as $bookData) {
            $categoryName = $bookData['category'];
            unset($bookData['category']);

            $category = Category::where('name', $categoryName)->first();

            if ($category) {
                $bookData['category_id'] = $category->id;
                Book::firstOrCreate(
                    ['isbn' => $bookData['isbn']],
                    $bookData
                );
            }
        }
    }
}
