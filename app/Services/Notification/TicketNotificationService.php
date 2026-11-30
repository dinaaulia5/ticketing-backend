<?php

namespace App\Services\Notification;

use App\Mail\TicketNotificationMail;
use App\Models\Ticket\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TicketNotificationService
{
    public function __construct(
        protected WhatsAppService $whatsappService
    ) {}

    /**
     * Notifikasi saat tiket baru dibuat (Email & WhatsApp ke Pemohon)
     */
    public function notifyCreated(Ticket $ticket): void
    {
        $creator = $ticket->creator ?? $ticket->user;

        if (!$creator) {
            return;
        }

        // 1. WhatsApp
        try {
            $this->whatsappService->notifyTicketCreated($ticket);
        } catch (Throwable $e) {
            Log::error("[NotificationService] Gagal kirim WA Tiket Dibuat: " . $e->getMessage());
        }

        // 2. Email
        if (!empty($creator->email)) {
            try {
                Mail::to($creator->email)->send(
                    new TicketNotificationMail(
                        ticket: $ticket,
                        subjectText: "Tiket Didaftarkan: {$ticket->ticket_number}",
                        headline: "Tiket Layanan IT Berhasil Dibuat",
                        messageText: "Tiket Anda telah berhasil didaftarkan di sistem Helpdesk IT dan akan segera ditinjau oleh tim kami sesuai target waktu SLA yang ditentukan.",
                        recipientName: $creator->name
                    )
                );
            } catch (Throwable $e) {
                Log::error("[NotificationService] Gagal kirim Email Tiket Dibuat: " . $e->getMessage());
            }
        }
    }

    /**
     * Notifikasi saat teknisi ditugaskan (Email & WhatsApp ke Teknisi dan Karyawan)
     */
    public function notifyAssigned(Ticket $ticket, User $technician, string $role = 'primary'): void
    {
        // 1. WhatsApp (Ke Teknisi & Pemohon)
        try {
            $this->whatsappService->notifyTicketAssigned($ticket, $technician, $role);
        } catch (Throwable $e) {
            Log::error("[NotificationService] Gagal kirim WA Penugasan: " . $e->getMessage());
        }

        // 2. Email ke Teknisi
        if (!empty($technician->email)) {
            try {
                $roleLabel = $role === 'primary' ? 'PIC Utama' : 'Teknisi Pendukung';
                Mail::to($technician->email)->send(
                    new TicketNotificationMail(
                        ticket: $ticket,
                        subjectText: "Tugas Baru: {$ticket->ticket_number}",
                        headline: "Anda Ditugaskan Menangani Tiket",
                        messageText: "Anda telah ditugaskan sebagai {$roleLabel} untuk menangani kendala/permohonan pada tiket berikut. Mohon segera melakukan pengecekan dan tindak lanjut.",
                        recipientName: $technician->name
                    )
                );
            } catch (Throwable $e) {
                Log::error("[NotificationService] Gagal kirim Email ke Teknisi: " . $e->getMessage());
            }
        }

        // 3. Email ke Pemohon (Karyawan)
        $creator = $ticket->creator ?? $ticket->user;
        if ($creator && !empty($creator->email)) {
            try {
                Mail::to($creator->email)->send(
                    new TicketNotificationMail(
                        ticket: $ticket,
                        subjectText: "Pembaruan Tiket: {$ticket->ticket_number}",
                        headline: "Teknisi Telah Ditugaskan",
                        messageText: "Tiket Anda saat ini telah dialokasikan kepada teknisi {$technician->name}. Teknisi kami sedang mempersiapkan penanganan kebutuhan Anda.",
                        recipientName: $creator->name
                    )
                );
            } catch (Throwable $e) {
                Log::error("[NotificationService] Gagal kirim Email ke Pemohon: " . $e->getMessage());
            }
        }
    }

    /**
     * Notifikasi saat status tiket diperbarui (Email & WhatsApp ke Pemohon)
     */
    public function notifyStatusUpdated(Ticket $ticket, string $newStatus, ?string $notes = null): void
    {
        $creator = $ticket->creator ?? $ticket->user;

        if (!$creator) {
            return;
        }

        // 1. WhatsApp
        try {
            $this->whatsappService->notifyTicketStatusUpdated($ticket, $newStatus, $notes);
        } catch (Throwable $e) {
            Log::error("[NotificationService] Gagal kirim WA Status Update: " . $e->getMessage());
        }

        // 2. Email ke Pemohon
        if (!empty($creator->email)) {
            try {
                $statusLabels = [
                    'open' => 'Open',
                    'in_progress' => 'In Progress (Sedang Dikerjakan)',
                    'pending' => 'Pending (Menunggu Informasi Tambahan)',
                    'resolved' => 'Resolved (Telah Diselesaikan)',
                    'closed' => 'Closed (Tiket Ditutup)',
                ];

                $statusName = $statusLabels[$newStatus] ?? ucfirst($newStatus);

                Mail::to($creator->email)->send(
                    new TicketNotificationMail(
                        ticket: $ticket,
                        subjectText: "Status Tiket: {$ticket->ticket_number} - {$statusName}",
                        headline: "Status Tiket Anda Telah Diperbarui",
                        messageText: "Status tiket Anda saat ini telah diperbarui menjadi \"{$statusName}\". Silakan periksa detail perkembangan penanganan pada sistem Helpdesk.",
                        notes: $notes,
                        recipientName: $creator->name
                    )
                );
            } catch (Throwable $e) {
                Log::error("[NotificationService] Gagal kirim Email Status Update: " . $e->getMessage());
            }
        }
    }
}
