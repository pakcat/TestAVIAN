<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerTth;
use App\Models\CustomerTthDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TthSampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            CustomerTthDetail::query()->delete();
            CustomerTth::query()->delete();
            Customer::query()->delete();

            Customer::insert([
                [
                    'cust_id' => '00A01090002',
                    'name' => 'Mirza',
                    'address' => 'Tengku Iskandar 5',
                    'branch_code' => '00A',
                    'phone_no' => '+6285277163045',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'cust_id' => '00A01090018',
                    'name' => 'Bintang Mandiri',
                    'address' => 'Tengku Iskandari (Blang Bintang Lama)',
                    'branch_code' => '00A',
                    'phone_no' => '+6281360084071',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'cust_id' => '00A01090021',
                    'name' => 'Varia Muge Profil',
                    'address' => 'T. Iskandar, Lam Glumpang',
                    'branch_code' => '00A',
                    'phone_no' => '+628126982982',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'cust_id' => '00A01090026',
                    'name' => 'Puga Jaya',
                    'address' => 'Kebun Raya Sp.4 Pineung Lamgugop',
                    'branch_code' => '00A',
                    'phone_no' => '+6285277273340',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'cust_id' => '00A01090033',
                    'name' => 'Mandiri Baru',
                    'address' => 'T Iskandar 4 Lamglumpang',
                    'branch_code' => '00A',
                    'phone_no' => '+6282367767579',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);

            $tth = CustomerTth::create([
                'tth_no' => 'TTH-00A-2306-50137',
                'sales_id' => '00AC1A0103',
                'ttottp_no' => 'TTOL-00A-2306-90079',
                'cust_id' => '00A01090002',
                'doc_date' => '2023-06-20 00:00:00',
                'received' => false,
            ]);

            $tth->details()->createMany([
                [
                    'tth_no' => $tth->tth_no,
                    'ttottp_no' => 'TTOL-00A-2306-90079',
                    'jenis' => 'Emas 0.5 Gr',
                    'qty' => 2,
                    'unit' => CustomerTthDetail::unitForJenis('Emas 0.5 Gr'),
                ],
                [
                    'tth_no' => $tth->tth_no,
                    'ttottp_no' => 'TTOL-00A-2306-90081',
                    'jenis' => 'Voucher 100rb',
                    'qty' => 1,
                    'unit' => CustomerTthDetail::unitForJenis('Voucher 100rb'),
                ],
            ]);
        });
    }
}
