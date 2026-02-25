<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BooksTableSeeder extends Seeder
{
    public function run()
    {
        // Use controller helper to get the demo data
        $controller = new \App\Http\Controllers\BookController();
        $items = $controller->getBookData();

        foreach ($items as $id => $b) {
            Book::updateOrCreate(
                ['kode_buku' => 'BK-' . str_pad($id, 3, '0', STR_PAD_LEFT)],
                [
                    'title' => $b['title'] ?? null,
                    'author' => $b['author'] ?? null,
                    'publisher' => $b['publisher'] ?? null,
                    'img' => $b['img'] ?? null,
                    'isbn' => $b['isbn'] ?? null,
                    'language' => $b['language'] ?? null,
                    'cat' => $b['cat'] ?? null,
                    'pages' => $b['pages'] ?? null,
                    'year' => $b['year'] ?? null,
                    'views' => $b['views'] ?? 0,
                    'date' => $b['date'] ?? null,
                    'stok' => ($id * 3) % 11,
                    'rak' => 'Rak A7',
                    'status' => ((($id * 3) % 11) > 0) ? 'Tersedia' : 'Tidak Tersedia'
                ]
            );
        }
    }
}
