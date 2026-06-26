<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Daftar produk beserta kategorinya.
     */
    protected array $produkByKategori = [
        'Makanan' => [
            'Mie Instan Goreng', 'Beras Pandan Wangi 5kg', 'Minyak Goreng Bimoli 2L',
            'Gula Pasir Gulaku 1kg', 'Kopi Bubuk Kapal Api', 'Teh Celup Sariwangi',
            'Kecap Manis ABC', 'Saus Sambal ABC', 'Rokok Sampoerna Mild',
            'Susu Formula SGM 1', 'Biskuit Marie Regal', 'Roti Tawar Sari Roti',
            'Air Mineral Aqua 600ml', 'Minuman Isotonik Pocari', 'Kacang Garuda Panggang',
            'Keripik Kentang Chitato', 'Cokelat SilverQueen', 'Permen Kopiko',
        ],
        'Pakaian' => [
            'Jaket Parka Pria', 'Celana Jeans Levi\'s', 'Kaos Oblong Dewasa',
            'Kemeja Flanel Pria', 'Celana Chino Wanita', 'Sepatu Sneakers Ventela',
            'Sendal Swallow', 'Tas Ransel Eiger', 'Jam Tangan Casio',
        ],
        'Elektronik' => [
            'Bola Lampu Philips 12W', 'Baterai Alkaline ABC', 'Kabel USB Type-C',
            'Headphone Bluetooth Advance', 'Mouse Wireless Logitech',
            'Keyboard Mechanical Rexus', 'Flashdisk SanDisk 32GB', 'Tinta Printer Epson',
        ],
        'Alat Tulis' => [
            'Kertas A4 Sinar Dunia', 'Pulpen Faster', 'Buku Tulis Campus 38 lembar',
            'Stapler Kenko', 'Gunting Kantor Joyko', 'Penghapus Karet Faber-Castell',
            'Penggaris Butterfly 30cm',
        ],
        'Olahraga' => [
            'Sepatu Lari Nike', 'Bola Basket Molten', 'Raket Badminton Yonex',
            'Matras Yoga', 'Dumbbell 5kg', 'Treadmill Elektrik',
        ],
    ];

    public function definition(): array
    {
        // Pilih kategori secara acak
        $kategori = fake()->randomElement(array_keys($this->produkByKategori));
        // Pilih produk dari kategori tersebut
        $namaProduk = fake()->randomElement($this->produkByKategori[$kategori]);

        // Dapatkan ID kategori, buat jika belum ada
        $category = Category::firstOrCreate(['name' => $kategori]);

        return [
            'category_id' => $category->id,
            'name' => $namaProduk . ' (' . fake()->unique()->randomNumber(4) . ')',
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 1000, 100000),
        ];
    }
}