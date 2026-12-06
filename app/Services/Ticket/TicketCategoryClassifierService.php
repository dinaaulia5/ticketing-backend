<?php

namespace App\Services\Ticket;

use App\Models\Master\Category;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Throwable;

class TicketCategoryClassifierService
{
    /**
     * Memprediksi kategori tiket berdasarkan teks judul dan deskripsi
     * menggunakan model Python TF-IDF + Random Forest.
     *
     * @return array<string, mixed>
     */
    public function predict(string $title, ?string $description = null): array
    {
        $combinedText = trim($title . ' ' . ($description ?? ''));

        if (mb_strlen($combinedText) < 5) {
            return [
                'success' => false,
                'message' => 'Masukkan minimal 5 karakter pada judul atau deskripsi untuk memulai analisis kategori.',
            ];
        }

        $pythonPath = config('services.ml.python_path', 'python');
        $scriptPath = config('services.ml.predict_script', base_path('ml/predict.py'));

        if (! file_exists($scriptPath)) {
            Log::warning('ML predict script not found', ['path' => $scriptPath]);

            return [
                'success' => false,
                'message' => 'Script prediksi ML tidak ditemukan.',
            ];
        }

        try {
            $payload = json_encode(['text' => $combinedText], JSON_UNESCAPED_UNICODE);

            // Pada Windows (khususnya saat dijalankan via `php artisan serve`),
            // SYSTEMROOT & WINDIR wajib diteruskan agar Winsock/asyncio Python (WinError 10106) tidak gagal.
            $systemRoot = getenv('SYSTEMROOT') ?: getenv('SystemRoot') ?: 'C:\\Windows';
            $env = [
                'SYSTEMROOT' => $systemRoot,
                'SystemRoot' => $systemRoot,
                'WINDIR' => getenv('WINDIR') ?: $systemRoot,
                'COMSPEC' => getenv('COMSPEC') ?: ($systemRoot . '\\system32\\cmd.exe'),
                'TEMP' => getenv('TEMP') ?: sys_get_temp_dir(),
                'TMP' => getenv('TMP') ?: sys_get_temp_dir(),
                'PATH' => getenv('PATH') ?: ($systemRoot . '\\system32;' . $systemRoot),
                'PYTHONIOENCODING' => 'utf-8',
            ];

            $result = Process::timeout(15)
                ->env($env)
                ->input($payload)
                ->run([$pythonPath, $scriptPath]);

            if (! $result->successful()) {
                Log::error('ML prediction process failed', [
                    'exit_code' => $result->exitCode(),
                    'error' => $result->errorOutput(),
                    'output' => $result->output(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Gagal menjalankan model klasifikasi kategori.',
                ];
            }

            $decoded = json_decode(trim($result->output()), true);

            if (! is_array($decoded) || ! ($decoded['success'] ?? false)) {
                return [
                    'success' => false,
                    'message' => $decoded['message'] ?? 'Kategori belum dapat diprediksi dari teks tersebut.',
                ];
            }

            $categoryCode = $decoded['predicted_code'] ?? null;
            $category = $categoryCode
                ? Category::query()->where('code', $categoryCode)->first(['id', 'code', 'name'])
                : null;

            return [
                'success' => true,
                'category_id' => $category?->id,
                'category_code' => $category?->code ?? $categoryCode,
                'category_name' => $category?->name ?? ($decoded['predicted_name'] ?? $categoryCode),
                'confidence' => $decoded['confidence'] ?? 0,
                'cleaned_text' => $decoded['cleaned_text'] ?? '',
                'probabilities' => $decoded['probabilities'] ?? [],
            ];
        } catch (Throwable $e) {
            Log::error('ML prediction exception', ['message' => $e->getMessage()]);

            return [
                'success' => false,
                'message' => 'Terjadi kendala saat menghubungkan layanan prediksi kategori.',
            ];
        }
    }
}
