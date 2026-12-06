<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

/**
 * Class LandingController
 *
 * Menangani tampilan halaman utama (landing page) publik Atara Glamping.
 */
class LandingController extends Controller
{
    /**
     * Menampilkan landing page publik Atara Glamping.
     *
     * Menyajikan katalog kamar dari database, fasilitas, panduan reservasi,
     * artikel edukasi, dan informasi kontak.
     */
    public function index(): View
    {
        $rooms = Schema::hasTable('rooms')
            ? Room::query()->orderBy('price_per_night')->get()
            : collect();

        if ($rooms->isEmpty()) {
            $rooms = collect([
                new Room([
                    'name' => 'Safari Luxury Suite',
                    'category' => 'Deluxe Safari Tent',
                    'description' => 'Tenda safari premium dengan deck kayu jati, kasur king-size, kamar mandi dalam berpemanas air, dan panorama lereng pinus langsung.',
                    'price_per_night' => 850000,
                    'total_stock' => 4,
                    'image_path' => 'images/Camp_with_chair.jpg',
                ]),
                new Room([
                    'name' => 'Forest Glamping Dome',
                    'category' => 'Family Glamping Dome',
                    'description' => 'Dome geodesic berinsulasi ganda dengan dinding kaca lengkung 180 derajat untuk menatap langit malam dan pegunungan.',
                    'price_per_night' => 1250000,
                    'total_stock' => 3,
                    'image_path' => 'images/Camp_premium.jpg',
                ]),
                new Room([
                    'name' => 'Alpine Wooden Cabin',
                    'category' => 'Romantic Cabin Forest',
                    'description' => 'Kabin kayu cedar dengan perapian bioetanol, balkon pribadi di atas kanopi pepohonan, serta bak rendam air hangat luar ruangan.',
                    'price_per_night' => 1650000,
                    'total_stock' => 2,
                    'image_path' => 'images/High_standart_camp.jpg',
                ]),
            ]);
        }

        $articles = Schema::hasTable('articles')
            ? Article::query()->latest()->limit(3)->get()
            : collect();

        if ($articles->isEmpty()) {
            $articles = collect([
                (object) [
                    'title' => 'Tips Memilih Tenda untuk Pemula di Cuaca Dingin Pegunungan',
                    'slug' => null,
                    'thumbnail_path' => 'images/Camp_premium.jpg',
                    'content' => 'Mengenal ketebalan kain kanvas, pengaturan ventilasi sirkulasi udara guna mencegah kondensasi kabut, serta trik mengunci pasak di lereng perbukitan berangin.',
                ],
                (object) [
                    'title' => 'Checklist Alat Camping Esensial untuk Glamping Nyaman Bersama Keluarga',
                    'slug' => null,
                    'thumbnail_path' => 'images/Camp_from_above.jpg',
                    'content' => 'Panduan barang bawaan krusial mulai dari pakaian hangat berlapis, lampu lentera portabel, perlengkapan seduh minuman hangat, hingga kotak pertolongan pertama.',
                ],
                (object) [
                    'title' => 'Glamping Minimalis: Mendekap Keheningan Alam Tanpa Mengorbankan Kenyamanan',
                    'slug' => null,
                    'thumbnail_path' => 'images/High_standart_camp.jpg',
                    'content' => 'Bagaimana perpaduan arsitektur ramah lingkungan dan pelayanan hangat memungkinkan manusia modern melepaskan lelah batin dan menyatu dengan semesta.',
                ],
            ]);
        }

        return view('landing', [
            'rooms' => $rooms,
            'articles' => $articles,
        ]);
    }
}
