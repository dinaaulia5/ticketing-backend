<?php

namespace Database\Seeders;

use App\Models\Procurement\Approval;
use App\Models\Procurement\ProcurementRequest;
use App\Models\Ticket\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProcurementSampleSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        $ticket = Ticket::first();

        // 1. Approved procurement linked to ticket
        $pr1 = ProcurementRequest::create([
            'request_number' => 'PRQ-202611-0001',
            'title' => 'Penggantian Laptop Staf Akuntansi (Kerusakan Motherboard)',
            'description' => 'Laptop inventaris staf mengalami korsleting motherboard dan mati total pada tiket penanganan IT. Membutuhkan unit pengganti Core i5 16GB.',
            'ticket_id' => $ticket ? $ticket->id : null,
            'status' => 'approved',
            'requested_by' => $user->id,
        ]);

        Approval::create([
            'procurement_request_id' => $pr1->id,
            'approver_id' => $user->id,
            'status' => 'approved',
            'note' => 'Disetujui sesuai rekomendasi teknis tim IT. Diteruskan ke bagian pengadaan kantor.',
            'approved_at' => now(),
            'created_at' => now(),
        ]);

        // 2. Pending procurement
        ProcurementRequest::create([
            'request_number' => 'PRQ-202611-0002',
            'title' => 'Pengadaan 10 Unit Monitor 24 Inch Divisi Development',
            'description' => 'Penambahan monitor eksternal IPS 24 inch untuk mendukung produktivitas tim programmer divisi IT & dev.',
            'ticket_id' => null,
            'status' => 'pending',
            'requested_by' => $user->id,
        ]);

        // 3. Rejected procurement
        $pr3 = ProcurementRequest::create([
            'request_number' => 'PRQ-202611-0003',
            'title' => 'Pengadaan Keyboard Gaming Custom Staf Desain',
            'description' => 'Pengajuan keyboard mechanical untuk kebutuhan tim multimedia.',
            'ticket_id' => null,
            'status' => 'rejected',
            'requested_by' => $user->id,
        ]);

        Approval::create([
            'procurement_request_id' => $pr3->id,
            'approver_id' => $user->id,
            'status' => 'rejected',
            'note' => 'Ditolak. Standar fasilitas kantor menggunakan keyboard operasional IT yang tersedia di stok gudang.',
            'approved_at' => now(),
            'created_at' => now(),
        ]);
    }
}
