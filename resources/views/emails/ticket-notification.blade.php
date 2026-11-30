<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $headline }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #334155;
            -webkit-text-size-adjust: 100%;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
        }
        .header {
            background: linear-gradient(135deg, #06b6d4 0%, #0284c7 100%);
            padding: 32px 36px;
            text-align: left;
        }
        .header-title {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .header-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 13px;
            margin-top: 4px;
        }
        .content {
            padding: 36px;
        }
        .headline {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 12px;
        }
        .greeting {
            font-size: 15px;
            color: #334155;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .details-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px 24px;
            margin: 24px 0;
        }
        .detail-row {
            padding: 8px 0;
            border-bottom: 1px solid #edf2f7;
            font-size: 13px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            width: 140px;
            font-weight: 500;
        }
        .detail-value {
            color: #0f172a;
            font-weight: 600;
        }
        .ticket-number {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
            color: #0891b2;
            font-weight: 700;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-cyan {
            background-color: #ecfeff;
            color: #0891b2;
            border: 1px solid #cffafe;
        }
        .badge-rose {
            background-color: #fff1f2;
            color: #e11d48;
            border: 1px solid #ffe4e6;
        }
        .notes-box {
            background-color: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 14px 18px;
            border-radius: 0 8px 8px 0;
            font-size: 13px;
            color: #065f46;
            margin: 20px 0;
            line-height: 1.5;
        }
        .btn-wrapper {
            text-align: center;
            margin: 32px 0 16px 0;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.25);
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 24px 36px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.6;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 24px 20px;
            }
            .header {
                padding: 24px 20px;
            }
            .details-card {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 30px 10px;">
        <tr>
            <td align="center">
                <div class="container">
                    <!-- Header -->
                    <div class="header">
                        <h1 class="header-title">IT Helpdesk System</h1>
                        <p class="header-subtitle">Layanan Manajemen Tiket & Aset IT</p>
                    </div>

                    <!-- Main Content -->
                    <div class="content">
                        <h2 class="headline">{{ $headline }}</h2>

                        <p class="greeting">
                            Halo <strong>{{ $recipientName ?? 'Pengguna' }}</strong>,<br>
                            {{ $messageText }}
                        </p>

                        <!-- Details Table -->
                        <div class="details-card">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr class="detail-row">
                                    <td class="detail-label">Nomor Tiket</td>
                                    <td class="detail-value ticket-number">{{ $ticket->ticket_number }}</td>
                                </tr>
                                <tr class="detail-row">
                                    <td class="detail-label">Jenis Layanan</td>
                                    <td class="detail-value">
                                        @if($ticket->ticket_type === 'incident')
                                            <span class="badge badge-rose">Incident (Gangguan)</span>
                                        @else
                                            <span class="badge badge-cyan">Service Request</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="detail-row">
                                    <td class="detail-label">Subjek / Judul</td>
                                    <td class="detail-value">{{ $ticket->title }}</td>
                                </tr>
                                <tr class="detail-row">
                                    <td class="detail-label">Status Saat Ini</td>
                                    <td class="detail-value" style="text-transform: capitalize;">{{ str_replace('_', ' ', $ticket->status) }}</td>
                                </tr>
                                <tr class="detail-row">
                                    <td class="detail-label">Prioritas</td>
                                    <td class="detail-value" style="text-transform: capitalize;">{{ $ticket->priority ?? 'Medium' }}</td>
                                </tr>
                                @if($ticket->slaTracking && $ticket->slaTracking->due_time)
                                <tr class="detail-row">
                                    <td class="detail-label">Target SLA</td>
                                    <td class="detail-value" style="color: #0891b2;">
                                        {{ $ticket->slaTracking->due_time->format('d/m/Y H:i') }} WIB
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>

                        <!-- Notes Box jika ada -->
                        @if(!empty($notes))
                        <div class="notes-box">
                            <strong>Catatan Tambahan:</strong><br>
                            {{ $notes }}
                        </div>
                        @endif

                        <!-- Action Button -->
                        <div class="btn-wrapper">
                            <a href="{{ $ticketUrl }}" class="btn" target="_blank">
                                Buka Detail Tiket &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="footer">
                        Email ini dibuat secara otomatis oleh Sistem Helpdesk IT.<br>
                        Mohon tidak membalas email ini secara langsung.<br>
                        &copy; {{ date('Y') }} IT Helpdesk & Asset Management System. All rights reserved.
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
