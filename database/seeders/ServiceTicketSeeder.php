<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\ServiceDetail;
use App\Models\ServiceStatusHistory;
use App\Models\ServiceTicket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceTicketSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user admin/owner sebagai penerima (user_id) & daftar teknisi aktif
        $creator = User::whereIn('role', ['admin', 'owner'])->first() ?? User::first();
        $technicians = User::where('role', 'teknisi')->where('is_active', true)->get();

        // Fallback jika belum ada akun dengan role teknisi
        if ($technicians->isEmpty()) {
            $technicians = collect([$creator]);
        }

        $tech1 = $technicians->get(0);
        $tech2 = $technicians->get(1, $tech1);

        $tickets = [
            // --- 1. RECEIVED (2 Tiket: Baru masuk hari ini) ---
            [
                'ticket_number' => 'TK-DEMO0001A',
                'customer' => ['name' => 'Rizky Pratama', 'phone' => '081288990011', 'address' => 'Babelan, Bekasi'],
                'device_name' => 'Asus VivoBook A416',
                'serial_number' => 'SN-ASV-88412',
                'complaint' => 'Layar berkedip saat membuka aplikasi berat dan engsel terasa agak keras.',
                'conditions' => 'Body mulus, charger ori disertakan.',
                'technician_id' => null,
                'status' => 'received',
                'service_fee' => 0,
                'sparepart_fee' => 0,
                'total_amount' => 0,
                'payment_status' => 'unpaid',
                'created_at' => now()->subHours(2),
            ],
            [
                'ticket_number' => 'TK-DEMO0002B',
                'customer' => ['name' => 'Dina Marlina', 'phone' => '085712340022', 'address' => 'Muara Gembong, Bekasi'],
                'device_name' => 'HP 14s Ryzen 3',
                'serial_number' => 'SN-HP14-55210',
                'complaint' => 'Tidak mau masuk Windows, muncul pesan Boot Device Not Found.',
                'conditions' => 'Unit saja tanpa tas.',
                'technician_id' => $tech1?->id,
                'status' => 'received',
                'service_fee' => 0,
                'sparepart_fee' => 0,
                'total_amount' => 0,
                'payment_status' => 'unpaid',
                'created_at' => now()->subHour(),
            ],

            // --- 2. DIAGNOSING & IN PROGRESS (2 Tiket: Sedang diproses) ---
            [
                'ticket_number' => 'TK-DEMO0003C',
                'customer' => ['name' => 'Fajar Nugroho', 'phone' => '081344550033', 'address' => 'Tambun Utara, Bekasi'],
                'device_name' => 'Lenovo IdeaPad Slim 3',
                'serial_number' => 'SN-LNV-99301',
                'complaint' => 'Laptop cepat panas (overheat) dan mati mendadak saat dipakai meeting Zoom.',
                'conditions' => 'Lecet halus pemakaian, charger disertakan.',
                'technician_id' => $tech1?->id,
                'status' => 'diagnosing',
                'service_fee' => 100000,
                'sparepart_fee' => 85000,
                'total_amount' => 185000,
                'payment_status' => 'unpaid',
                'created_at' => now()->subDay(),
            ],
            [
                'ticket_number' => 'TK-DEMO0004D',
                'customer' => ['name' => 'Siti Rahmawati', 'phone' => '082166770044', 'address' => 'Sukawangi, Bekasi'],
                'device_name' => 'Acer Aspire 5 A514',
                'serial_number' => 'SN-ACR-77419',
                'complaint' => 'Upgrade SSD NVMe 256GB + instal ulang Windows 11 dan Microsoft Office.',
                'conditions' => 'Lengkap tas dan charger.',
                'technician_id' => $tech2?->id,
                'status' => 'in_progress',
                'service_fee' => 150000,
                'sparepart_fee' => 450000,
                'total_amount' => 600000,
                'payment_status' => 'unpaid',
                'created_at' => now()->subDays(2),
            ],

            // --- 3. WAITING PARTS & WAITING APPROVAL (2 Tiket) ---
            [
                'ticket_number' => 'TK-DEMO0005E',
                'customer' => ['name' => 'Agus Santoso', 'phone' => '081900110055', 'address' => 'Bekasi Utara'],
                'device_name' => 'Dell Latitude 7490',
                'serial_number' => 'SN-DLL-33108',
                'complaint' => 'Beberapa tombol keyboard (A, S, D, Spasi) tidak berfungsi.',
                'conditions' => 'Unit mulus, baterai normal.',
                'technician_id' => $tech1?->id,
                'status' => 'waiting_parts',
                'service_fee' => 120000,
                'sparepart_fee' => 250000,
                'total_amount' => 370000,
                'payment_status' => 'unpaid',
                'created_at' => now()->subDays(3),
            ],
            [
                'ticket_number' => 'TK-DEMO0006F',
                'customer' => ['name' => 'Nadia Kusuma', 'phone' => '085677880066', 'address' => 'Kaliabang, Bekasi'],
                'device_name' => 'MacBook Air M1 2020',
                'serial_number' => 'SN-MBA-66201',
                'complaint' => 'Baterai cepat drop dan muncul indikator Service Recommended.',
                'conditions' => 'Fullset charger Type-C ori.',
                'technician_id' => $tech2?->id,
                'status' => 'waiting_approval',
                'service_fee' => 250000,
                'sparepart_fee' => 750000,
                'total_amount' => 1000000,
                'payment_status' => 'unpaid',
                'created_at' => now()->subDays(2),
            ],

            // --- 4. COMPLETED / READY FOR PICKUP (2 Tiket: Belum bayar / Piutang) ---
            [
                'ticket_number' => 'TK-DEMO0007G',
                'customer' => ['name' => 'Budi Hermawan', 'phone' => '081233440077', 'address' => 'Tarumajaya, Bekasi'],
                'device_name' => 'Asus TUF Gaming F15',
                'serial_number' => 'SN-TUF-44120',
                'complaint' => 'Cleaning fan, ganti thermal paste Arctic MX-4, dan upgrade RAM 8GB DDR4.',
                'conditions' => 'Adaptor 150W disertakan.',
                'technician_id' => $tech1?->id,
                'status' => 'ready_for_pickup',
                'service_fee' => 150000,
                'sparepart_fee' => 515000,
                'total_amount' => 665000,
                'payment_status' => 'unpaid',
                'completion_date' => now()->subHours(5),
                'created_at' => now()->subDays(3),
            ],
            [
                'ticket_number' => 'TK-DEMO0008H',
                'customer' => ['name' => 'Rina Oktaviani', 'phone' => '087855660088', 'address' => 'Muara Gembong, Bekasi'],
                'device_name' => 'Lenovo ThinkPad T480',
                'serial_number' => 'SN-TPD-11290',
                'complaint' => 'Ganti LCD 14.0 Inch Full HD 30 Pin karena layar bergaris vertikal.',
                'conditions' => 'Baterai double, tanpa tas.',
                'technician_id' => $tech2?->id,
                'status' => 'completed',
                'service_fee' => 150000,
                'sparepart_fee' => 850000,
                'total_amount' => 1000000,
                'payment_status' => 'unpaid',
                'completion_date' => now()->subDay(),
                'created_at' => now()->subDays(4),
            ],

            // --- 5. PICKED UP & PAID (3 Tiket: Lunas untuk Omset & Produktivitas Teknisi) ---
            [
                'ticket_number' => 'TK-DEMO0009J',
                'customer' => ['name' => 'Hendra Wijaya', 'phone' => '081299000099', 'address' => 'Babelan, Bekasi'],
                'device_name' => 'Acer Aspire 3 A314',
                'serial_number' => 'SN-AC3-20411',
                'complaint' => 'Instal ulang Windows 10 Pro, driver lengkap, dan backup data.',
                'conditions' => 'Unit + charger.',
                'technician_id' => $tech1?->id,
                'status' => 'picked_up',
                'service_fee' => 100000,
                'sparepart_fee' => 0,
                'total_amount' => 100000,
                'payment_status' => 'paid',
                'completion_date' => now()->subHours(3),
                'pickup_date' => now()->subHour(),
                'created_at' => now(),
            ],
            [
                'ticket_number' => 'TK-DEMO0010K',
                'customer' => ['name' => 'Putri Amelia', 'phone' => '085211220100', 'address' => 'Bekasi Timur'],
                'device_name' => 'HP Pavilion 14',
                'serial_number' => 'SN-HPP-51902',
                'complaint' => 'Ganti SSD SATA 512GB karena harddisk lama sudah bad sector.',
                'conditions' => 'Unit mulus lengkap.',
                'technician_id' => $tech2?->id,
                'status' => 'picked_up',
                'service_fee' => 150000,
                'sparepart_fee' => 620000,
                'total_amount' => 770000,
                'payment_status' => 'paid',
                'completion_date' => now()->subHours(4),
                'pickup_date' => now()->subMinutes(30),
                'created_at' => now(),
            ],
            [
                'ticket_number' => 'TK-DEMO0011L',
                'customer' => ['name' => 'Eko Saputra', 'phone' => '081566770111', 'address' => 'Muara Gembong, Bekasi'],
                'device_name' => 'Asus X441U',
                'serial_number' => 'SN-AX4-80344',
                'complaint' => 'Ganti keyboard internal tanam yang beberapa tombolnya korslet.',
                'conditions' => 'Unit saja.',
                'technician_id' => $tech1?->id,
                'status' => 'picked_up',
                'service_fee' => 100000,
                'sparepart_fee' => 185000,
                'total_amount' => 285000,
                'payment_status' => 'paid',
                'completion_date' => now()->subDays(4),
                'pickup_date' => now()->subDays(3),
                'created_at' => now()->subDays(5),
            ],

            // --- 6. CANCELLED (1 Tiket: Batal) ---
            [
                'ticket_number' => 'TK-DEMO0012M',
                'customer' => ['name' => 'Doni Setiawan', 'phone' => '083844330122', 'address' => 'Cabangbungin, Bekasi'],
                'device_name' => 'Axioo MyBook 14',
                'serial_number' => 'SN-AXO-19002',
                'complaint' => 'Mati total terkena tumpahan air, pemilik membatalkan perbaikan karena biaya.',
                'conditions' => 'Bekas cairan di area keyboard.',
                'technician_id' => $tech2?->id,
                'status' => 'cancelled',
                'service_fee' => 0,
                'sparepart_fee' => 0,
                'total_amount' => 0,
                'payment_status' => 'unpaid',
                'created_at' => now()->subDays(6),
            ],
        ];

        foreach ($tickets as $item) {
            $customer = Customer::firstOrCreate(
                ['phone' => $item['customer']['phone']],
                [
                    'name' => $item['customer']['name'],
                    'address' => $item['customer']['address'],
                ]
            );

            $ticket = ServiceTicket::updateOrCreate(
                ['ticket_number' => $item['ticket_number']],
                [
                    'tracking_token'  => Str::random(32),
                    'customer_id'     => $customer->id,
                    'user_id'         => $creator?->getKey(),
                    'technician_id'   => $item['technician_id'],
                    'device_name'     => $item['device_name'],
                    'serial_number'   => $item['serial_number'],
                    'complaint'       => $item['complaint'],
                    'conditions'      => $item['conditions'] ?? null,
                    'status'          => $item['status'],
                    'service_fee'     => $item['service_fee'],
                    'sparepart_fee'   => $item['sparepart_fee'],
                    'total_amount'    => $item['total_amount'],
                    'paid_amount'     => $item['payment_status'] === 'paid' ? $item['total_amount'] : 0,
                    'payment_status'  => $item['payment_status'],
                    'completion_date' => $item['completion_date'] ?? null,
                    'pickup_date'     => $item['pickup_date'] ?? null,
                    'created_at'      => $item['created_at'],
                    'updated_at'      => $item['created_at'],
                ]
            );

            // Buat ServiceDetail awal agar relasi detail tidak kosong
            ServiceDetail::firstOrCreate(
                ['service_ticket_id' => $ticket->id],
                ['technician_id' => $item['technician_id']]
            );

            // Buat log riwayat status pertama jika belum ada
            if ($ticket->statusHistories()->doesntExist()) {
                ServiceStatusHistory::create([
                    'service_ticket_id' => $ticket->id,
                    'user_id'           => $creator?->getKey(),
                    'new_status'        => $item['status'],
                    'notes'             => $item['payment_status'] === 'paid'
                        ? 'Pelunasan transaksi berhasil (Metode: CASH) dan unit resmi diserahkan ke pelanggan.'
                        : 'Unit berhasil diterima di konter servis.',
                ]);
            }
        }
    }
}