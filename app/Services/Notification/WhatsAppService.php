<?php

namespace App\Services\Notification;

use App\Models\Ticket\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppService
{
    protected string $token;
    protected string $url;

    public function __construct()
    {
        $this->token = config('services.fonnte.token') ?? env('FONNTE_TOKEN', '');
        $this->url = config('services.fonnte.url') ?? env('FONNTE_URL', 'https://api.fonnte.com/send');
    }

    /**
     * Normalisasi nomor HP ke format standar internasional (628xxx)
     */
    public function normalizePhoneNumber(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Hapus karakter non-digit selain '+'
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        // Jika diawali 08, ganti 0 dengan 62
        if (str_starts_with($cleaned, '08')) {
            return '628' . substr($cleaned, 2);
        }

        // Jika diawali 8 saja (misal 812xxxx)
        if (str_starts_with($cleaned, '8')) {
            return '62' . $cleaned;
        }

        // Jika sudah diawali 62
        if (str_starts_with($cleaned, '62')) {
            return $cleaned;
        }

        return $cleaned;
    }

    /**
     * Kirim pesan teks WhatsApp via API Fonnte (dengan mode simulasi aman)
     */
    public function send(?string $target, string $message): array
    {
        $normalizedTarget = $this->normalizePhoneNumber($target);

        if (empty($normalizedTarget)) {
            Log::warning('[WhatsApp Fonnte] Nomor tujuan kosong atau tidak valid.');
            return [
                'success' => false,
                'message' => 'Nomor tujuan tidak valid.',
            ];
        }

        // Mode Simulasi jika Token Fonnte belum diisi di .env
        if (empty($this->token)) {
            Log::info("=================================================");
            Log::info("[WHATSAPP SIMULATION - FONNTE]");
            Log::info("Penerima : " . $normalizedTarget);
            Log::info("Pesan    :\n" . $message);
            Log::info("Status   : Terkirim ke Log (Token Fonnte belum diisi di .env)");
            Log::info("=================================================");

            return [
                'success' => true,
                'simulated' => true,
                'message' => 'Pesan dicatat di log simulasi (Token Fonnte belum diisi).',
            ];
        }

        // Kirim riil ke API Fonnte jika token tersedia
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => $this->token,
                ])
                ->post($this->url, [
                    'target' => $normalizedTarget,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                // Fonnte mengembalikan status: false jika device disconnected atau target tidak valid
                if (isset($data['status']) && $data['status'] === false) {
                    Log::warning("[WhatsApp Fonnte] Pengiriman ditolak: " . ($data['reason'] ?? 'Device disconnected'));
                    return [
                        'success' => false,
                        'simulated' => false,
                        'message' => $data['reason'] ?? 'Pengiriman gagal dari gateway Fonnte',
                        'data' => $data,
                    ];
                }

                Log::info("[WhatsApp Fonnte] Berhasil terkirim ke: " . $normalizedTarget);
                return [
                    'success' => true,
                    'simulated' => false,
                    'data' => $data,
                ];
            }

            Log::error("[WhatsApp Fonnte] Gagal mengirim: " . $response->body());
            return [
                'success' => false,
                'message' => 'Gagal dari API Fonnte: ' . $response->status(),
                'response' => $response->json(),
            ];
        } catch (Throwable $e) {
            Log::error("[WhatsApp Fonnte] Exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * 1. Notifikasi Saat Tiket Baru Dibuat (Ke Pemohon / Karyawan)
     */
    public function notifyTicketCreated(Ticket $ticket): void
    {
        $creator = $ticket->creator ?? $ticket->user;
        $phone = $creator?->employee?->phone ?: '083107274211';

        $typeLabel = $ticket->ticket_type === 'incident' ? 'Incident (Gangguan)' : 'Service Request (Permintaan)';
        $dueTime = $ticket->slaTracking?->due_time ? $ticket->slaTracking->due_time->format('d/m/Y H:i') : 'Sesuai Antrean';

        $msg = "Halo *{$creator->name}*,\n\n";
        $msg .= "Tiket layanan IT Anda telah berhasil didaftarkan di sistem Helpdesk IT.\n\n";
        $msg .= "📌 *No. Tiket* : `{$ticket->ticket_number}`\n";
        $msg .= "🏷️ *Jenis*     : {$typeLabel}\n";
        $msg .= "📋 *Judul*     : {$ticket->title}\n";
        $msg .= "⚡ *Prioritas* : " . ucfirst($ticket->priority ?? 'Medium') . "\n";
        $msg .= "⏱️ *Target SLA*: {$dueTime} WIB\n\n";
        $msg .= "Tim IT Helpdesk akan segera meninjau dan menugaskan teknisi untuk kendala Anda.\n";
        $msg .= "Terima kasih.";

        $this->send($phone, $msg);
    }

    /**
     * 2. Notifikasi Saat Teknisi Ditugaskan (Ke Teknisi & Ke Karyawan)
     */
    public function notifyTicketAssigned(Ticket $ticket, User $technician, string $role = 'primary'): void
    {
        // 1. Notifikasi ke Teknisi
        $techPhone = $technician->employee?->phone ?: '083107274211';
        $roleLabel = $role === 'primary' ? 'PIC Utama' : 'Teknisi Pendukung';
        $techMsg = "Halo *{$technician->name}*,\n\n";
        $techMsg .= "Anda telah ditugaskan sebagai *{$roleLabel}* untuk menangani tiket berikut:\n\n";
        $techMsg .= "📌 *No. Tiket* : `{$ticket->ticket_number}`\n";
        $techMsg .= "👤 *Pemohon*   : " . ($ticket->creator?->name ?? 'Karyawan') . "\n";
        $techMsg .= "📋 *Judul*     : {$ticket->title}\n";
        $techMsg .= "⚡ *Prioritas* : " . ucfirst($ticket->priority ?? 'Medium') . "\n\n";
        $techMsg .= "Mohon segera lakukan pengecekan dan tindak lanjut di sistem Helpdesk IT.\n";
        $techMsg .= "Terima kasih.";

        $this->send($techPhone, $techMsg);

        // 2. Notifikasi ke Pemohon (Karyawan)
        $creator = $ticket->creator ?? $ticket->user;
        $creatorPhone = $creator?->employee?->phone ?: '083107274211';
        $userMsg = "Halo *{$creator->name}*,\n\n";
        $userMsg .= "Tiket Anda *{$ticket->ticket_number}* saat ini telah ditugaskan kepada teknisi:\n\n";
        $userMsg .= "👨‍💻 *Teknisi PIC* : *{$technician->name}*\n";
        $userMsg .= "📋 *Kendala*     : {$ticket->title}\n";
        $userMsg .= "🔄 *Status*      : In Progress (Sedang Ditangani)\n\n";
        $userMsg .= "Teknisi kami sedang mempersiapkan perbaikan untuk kebutuhan Anda.\n";
        $userMsg .= "Terima kasih.";

        $this->send($creatorPhone, $userMsg);
    }

    /**
     * 3. Notifikasi Saat Status Tiket Diperbarui (Ke Karyawan)
     */
    public function notifyTicketStatusUpdated(Ticket $ticket, string $newStatus, ?string $notes = null): void
    {
        $creator = $ticket->creator ?? $ticket->user;
        $phone = $creator?->employee?->phone ?: '083107274211';

        $statusLabels = [
            'open' => 'Open (Menunggu Antrean)',
            'in_progress' => 'In Progress (Sedang Dikerjakan)',
            'pending' => 'Pending (Menunggu Konfirmasi)',
            'resolved' => 'Resolved (Selesai Dikerjakan Tim IT)',
            'closed' => 'Closed (Tiket Ditutup)',
        ];

        $statusText = $statusLabels[$newStatus] ?? ucfirst($newStatus);

        $msg = "Halo *{$creator->name}*,\n\n";
        $msg .= "Status tiket layanan IT Anda telah diperbarui:\n\n";
        $msg .= "📌 *No. Tiket*    : `{$ticket->ticket_number}`\n";
        $msg .= "📋 *Judul*        : {$ticket->title}\n";
        $msg .= "🔄 *Status Baru*  : *{$statusText}*\n";

        if (!empty($notes)) {
            $msg .= "📝 *Catatan IT*   : {$notes}\n";
        }

        if ($newStatus === 'resolved') {
            $msg .= "\nSilakan periksa kembali perangkat atau layanan Anda. Jika kendala masih berlanjut, Anda dapat menghubungi tim IT Helpdesk kembali.\n";
        }

        $msg .= "\nTerima kasih telah menggunakan layanan Helpdesk IT.";

        $this->send($phone, $msg);
    }

    /**
     * 4. Notifikasi Peringatan Mendekati SLA / SLA Breached (Ke Teknisi PIC & Admin)
     */
    public function notifySlaAlert(User $recipient, Ticket $ticket, string $alertType, int $remainingMinutes = 0): void
    {
        $recipient->loadMissing('employee');
        $phone = $recipient->employee?->phone;

        if (empty($phone)) {
            return;
        }

        $dueTime = $ticket->slaTracking?->due_time?->format('d/m/Y H:i') ?? '-';
        $statusHeader = $alertType === 'breached'
            ? "🚨 *PERINGATAN: SLA TERLAMPAUI*"
            : "⚠️ *PERINGATAN: MENDEKATI BATAS SLA*";

        $timeInfo = $alertType === 'breached'
            ? "Tiket ini telah *melewati batas waktu SLA*."
            : "Sisa waktu penanganan sekitar *{$remainingMinutes} menit* lagi.";

        $msg = "Halo *{$recipient->name}*,\n\n";
        $msg .= "{$statusHeader}\n";
        $msg .= "{$timeInfo}\n\n";
        $msg .= "📌 *No. Tiket*  : `{$ticket->ticket_number}`\n";
        $msg .= "📋 *Judul*      : {$ticket->title}\n";
        $msg .= "⚡ *Prioritas*  : " . ucfirst($ticket->priority ?? 'Medium') . "\n";
        $msg .= "⏱️ *Tenggat SLA*: {$dueTime} WIB\n\n";
        $msg .= "Mohon segera ditindaklanjuti di sistem Helpdesk IT.";

        $this->send($phone, $msg);
    }
}
