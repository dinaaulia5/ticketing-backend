<?php

namespace App\Services\Notification;

use App\Mail\TicketNotificationMail;
use App\Models\Ticket\Ticket;
use App\Models\User;
use App\Notifications\HelpdeskActivityNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TicketNotificationService
{
    public function __construct(
        protected WhatsAppService $whatsappService
    ) {}

    /**
     * Notifikasi saat tiket baru dibuat (In-App, Email & WhatsApp ke Pemohon + Admin)
     */
    public function notifyCreated(Ticket $ticket): void
    {
        $creator = $ticket->creator ?? $ticket->user;

        if (!$creator) {
            return;
        }

        $ticketUrl = route('tickets.show', $ticket->id, false);

        // 0. In-App Database Notification ke Pemohon & Super Admin
        $this->sendInApp(
            $creator,
            'ticket',
            'Tiket Terdaftar',
            "Tiket #{$ticket->ticket_number} Berhasil Dibuat",
            $ticket->title,
            $ticketUrl
        );

        User::query()
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['Super Admin', 'super-admin']))
            ->where('id', '!=', $creator->id)
            ->get()
            ->each(function (User $admin) use ($ticket, $creator, $ticketUrl) {
                $this->sendInApp(
                    $admin,
                    'ticket',
                    'Tiket Baru',
                    "Tiket Baru #{$ticket->ticket_number}",
                    "{$ticket->title} · oleh {$creator->name}",
                    $ticketUrl
                );
            });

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
     * Notifikasi saat teknisi ditugaskan (In-App, Email & WhatsApp ke Teknisi dan Karyawan)
     */
    public function notifyAssigned(Ticket $ticket, User $technician, string $role = 'primary'): void
    {
        $ticketUrl = route('tickets.show', $ticket->id, false);
        $roleLabel = $role === 'primary' ? 'PIC Utama' : 'Teknisi Pendukung';

        // 0. In-App Database Notification ke Teknisi & Pemohon
        $this->sendInApp(
            $technician,
            'info',
            'Penugasan',
            "Tugas Baru #{$ticket->ticket_number} ({$roleLabel})",
            $ticket->title,
            $ticketUrl
        );

        $creator = $ticket->creator ?? $ticket->user;
        if ($creator && $creator->id !== $technician->id) {
            $this->sendInApp(
                $creator,
                'info',
                'PIC Ditugaskan',
                "Teknisi Menangani #{$ticket->ticket_number}",
                "{$technician->name} ditugaskan sebagai {$roleLabel}",
                $ticketUrl
            );
        }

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
     * Notifikasi saat status tiket diperbarui (In-App, Email & WhatsApp ke Pemohon)
     */
    public function notifyStatusUpdated(Ticket $ticket, string $newStatus, ?string $notes = null): void
    {
        $creator = $ticket->creator ?? $ticket->user;

        if (!$creator) {
            return;
        }

        $ticketUrl = route('tickets.show', $ticket->id, false);
        $statusLabels = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'pending' => 'Pending (SLA Dijeda)',
            'resolved' => 'Resolved (Selesai)',
            'closed' => 'Closed (Ditutup)',
        ];
        $statusShort = $statusLabels[$newStatus] ?? ucfirst($newStatus);
        $notifType = match ($newStatus) {
            'resolved', 'closed' => 'success',
            'pending' => 'warning',
            default => 'info',
        };

        $this->sendInApp(
            $creator,
            $notifType,
            $statusShort,
            "Status #{$ticket->ticket_number} Diperbarui",
            $notes ? "{$ticket->title} · \"{$notes}\"" : $ticket->title,
            $ticketUrl
        );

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

    /**
     * Notifikasi In-App saat ada komentar baru pada tiket.
     */
    public function notifyCommentAdded(Ticket $ticket, User $author, bool $isInternal = false): void
    {
        $ticketUrl = route('tickets.show', $ticket->id, false);
        $creator = $ticket->creator ?? $ticket->user;

        if (! $isInternal && $creator && $creator->id !== $author->id) {
            $this->sendInApp(
                $creator,
                'info',
                'Komentar Baru',
                "Balasan pada #{$ticket->ticket_number}",
                "{$author->name} menambahkan komentar pada tiket Anda.",
                $ticketUrl
            );
        }

        // Notifikasi ke Teknisi aktif jika pemohon yang berkomentar
        if ($creator && $author->id === $creator->id) {
            $ticket->loadMissing('activeAssignments.technician');
            foreach ($ticket->activeAssignments as $assignment) {
                if ($assignment->technician && $assignment->technician->id !== $author->id) {
                    $this->sendInApp(
                        $assignment->technician,
                        'info',
                        'Balasan Pelapor',
                        "Komentar pada #{$ticket->ticket_number}",
                        "{$author->name} membalas tiket yang Anda tangani.",
                        $ticketUrl
                    );
                }
            }
        }
    }

    /**
     * Peringatan saat tiket mendekati batas waktu SLA.
     */
    public function notifySlaNearBreach(Ticket $ticket, int $remainingMinutes): void
    {
        $remaining = max(1, $remainingMinutes);
        $this->dispatchSlaAlert(
            ticket: $ticket,
            alertType: 'near_breach',
            notifType: 'warning',
            badge: 'Mendekati SLA',
            title: "SLA Hampir Habis #{$ticket->ticket_number}",
            desc: "Sisa ±{$remaining} menit sebelum batas SLA · {$ticket->title}",
            subjectText: "Peringatan SLA: {$ticket->ticket_number} (Sisa {$remaining} Menit)",
            headline: 'Tiket Mendekati Batas Waktu SLA',
            messageText: "Tiket berikut memiliki sisa waktu penanganan sekitar {$remaining} menit sebelum melewati target SLA. Mohon segera diprioritaskan.",
            remainingMinutes: $remaining
        );
    }

    /**
     * Peringatan saat tiket telah melewati batas waktu SLA (Breached).
     */
    public function notifySlaBreached(Ticket $ticket): void
    {
        $this->dispatchSlaAlert(
            ticket: $ticket,
            alertType: 'breached',
            notifType: 'danger',
            badge: 'SLA Terlampaui',
            title: "SLA Terlampaui #{$ticket->ticket_number}",
            desc: "Melewati tenggat waktu SLA · {$ticket->title}",
            subjectText: "URGENT - SLA Terlampaui: {$ticket->ticket_number}",
            headline: 'Batas Waktu SLA Tiket Terlampaui',
            messageText: 'Tiket berikut telah melewati target waktu SLA yang ditetapkan dan ditandai sebagai Breached. Mohon segera ditindaklanjuti atau dieskalasi.',
            remainingMinutes: 0
        );
    }

    /**
     * Helper terpusat untuk mengirim peringatan SLA ke Teknisi PIC & Super Admin.
     */
    private function dispatchSlaAlert(
        Ticket $ticket,
        string $alertType,
        string $notifType,
        string $badge,
        string $title,
        string $desc,
        string $subjectText,
        string $headline,
        string $messageText,
        int $remainingMinutes = 0
    ): void {
        $ticket->loadMissing(['activeAssignments.technician.employee', 'slaTracking']);
        $ticketUrl = route('tickets.show', $ticket->id, false);

        $assignedTechs = $ticket->activeAssignments
            ->pluck('technician')
            ->filter();

        $admins = User::query()
            ->with('employee')
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['Super Admin', 'super-admin']))
            ->get();

        $recipients = $assignedTechs
            ->merge($admins)
            ->unique('id')
            ->values();

        foreach ($recipients as $recipient) {
            $this->sendInApp($recipient, $notifType, $badge, $title, $desc, $ticketUrl);

            try {
                $this->whatsappService->notifySlaAlert($recipient, $ticket, $alertType, $remainingMinutes);
            } catch (Throwable $e) {
                Log::error("[NotificationService] Gagal kirim WA SLA alert: " . $e->getMessage());
            }

            if (!empty($recipient->email)) {
                try {
                    Mail::to($recipient->email)->send(
                        new TicketNotificationMail(
                            ticket: $ticket,
                            subjectText: $subjectText,
                            headline: $headline,
                            messageText: $messageText,
                            recipientName: $recipient->name
                        )
                    );
                } catch (Throwable $e) {
                    Log::error("[NotificationService] Gagal kirim Email SLA alert: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Helper aman untuk mengirim notifikasi database (In-App).
     */
    public function sendInApp(User $recipient, string $type, string $badge, string $title, string $desc, ?string $url = null): void
    {
        try {
            $recipient->notify(new HelpdeskActivityNotification($type, $badge, $title, $desc, $url));
        } catch (Throwable $e) {
            Log::error("[NotificationService] Gagal simpan notifikasi in-app: " . $e->getMessage());
        }
    }
}
