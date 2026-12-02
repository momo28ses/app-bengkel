<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\ServiceOrder;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Oli & Pelumas', 'deskripsi' => 'Oli mesin, oli gardan, dan cairan pelumas rantai'],
            ['nama_kategori' => 'Sistem Pengereman', 'deskripsi' => 'Kampas rem cakram, tromol, dan minyak rem'],
            ['nama_kategori' => 'Kelistrikan & Pengapian', 'deskripsi' => 'Busi, aki kering, bohlam LED, dan sekring'],
            ['nama_kategori' => 'Transmisi & CVT', 'deskripsi' => 'V-belt, roller, rantai, dan gir paket'],
            ['nama_kategori' => 'Filter & Mesin', 'deskripsi' => 'Filter udara, filter oli, dan gasket'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['nama_kategori' => $cat['nama_kategori']], $cat);
        }

        if (Sparepart::count() < 10) {
            Sparepart::factory(10)->create();
        }

        if (Customer::count() < 8) {
            Customer::factory(8)->create();
        }

        $kasir = User::where('role', 'kasir')->first() ?? User::first();
        $customers = Customer::all();
        $spareparts = Sparepart::all();

        if ($kasir && $customers->isNotEmpty() && $spareparts->isNotEmpty() && ServiceOrder::count() === 0) {
            $statuses = ['dibayar', 'selesai', 'dikerjakan', 'dibayar'];
            $keluhans = [
                'Ganti oli mesin rutin dan cek tekanan ban',
                'Rem depan bunyi berdecit, ganti kampas rem',
                'Tarikan awal berat / gredek pada CVT',
                'Motor susah distarter pagi hari, cek aki dan busi',
            ];

            foreach ($statuses as $i => $status) {
                $part = $spareparts->random();
                $qty = 1;
                $biayaJasa = 40000;
                $subtotal = $part->harga * $qty;

                $order = ServiceOrder::create([
                    'no_invoice' => 'INV-' . now()->subDays(3 - $i)->format('Ymd') . '-' . (101 + $i),
                    'customer_id' => $customers->random()->id,
                    'user_id' => $kasir->id,
                    'keluhan' => $keluhans[$i],
                    'biaya_jasa' => $biayaJasa,
                    'total_harga' => $biayaJasa + $subtotal,
                    'tanggal_masuk' => now()->subDays(3 - $i)->toDateString(),
                    'tanggal_selesai' => $status !== 'dikerjakan' ? now()->subDays(3 - $i)->toDateString() : null,
                    'status' => $status,
                ]);

                $order->serviceItems()->create([
                    'sparepart_id' => $part->id,
                    'jumlah' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }
        }
    }
}