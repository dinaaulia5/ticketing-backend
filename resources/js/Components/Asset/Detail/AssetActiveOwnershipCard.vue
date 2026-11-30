<script setup>
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import {
    IconUser,
    IconShieldCheck,
    IconReceipt2,
    IconAlertTriangle,
    IconClock,
} from "@tabler/icons-vue";

defineProps({
    asset: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Card class="border-2 border-cyan-200 dark:border-cyan-900 bg-cyan-50/25 dark:bg-cyan-950/10 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-cyan-500"></div>

        <CardHeader class="p-5 pb-3 border-b border-cyan-100 dark:border-cyan-900/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5 text-cyan-700 dark:text-cyan-300">
                    <IconUser class="size-5" />
                    <CardTitle class="text-sm font-bold">
                        Pemegang Aset Saat Ini
                    </CardTitle>
                </div>
                <span
                    v-if="asset.current_assignment"
                    class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-cyan-500 text-white"
                >
                    Aktif Digunakan
                </span>
            </div>
        </CardHeader>

        <CardContent class="p-5">
            <!-- 1. Jika ada Karyawan yang memegang aset -->
            <div v-if="asset.current_assignment" class="space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="size-12 rounded-xl bg-cyan-500 text-white font-bold text-lg flex items-center justify-center shrink-0 shadow-sm">
                        {{ asset.current_assignment.employee?.name?.substring(0, 1) || "P" }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="font-bold text-sm text-foreground truncate">
                            {{ asset.current_assignment.employee?.name }}
                        </h4>
                        <p class="text-xs font-mono text-cyan-700 dark:text-cyan-300 font-semibold mt-0.5">
                            NUP: {{ asset.current_assignment.employee?.nup || "-" }}
                        </p>
                        <p class="text-xs text-muted-foreground mt-0.5 truncate">
                            {{ asset.current_assignment.employee?.division || "Karyawan Perusahaan" }}
                        </p>
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t border-cyan-100 dark:border-cyan-900/40 text-xs">
                    <div class="flex justify-between">
                        <span class="text-muted-foreground">Diserahkan Tanggal:</span>
                        <span class="font-semibold text-foreground">{{ asset.current_assignment.assigned_at }}</span>
                    </div>
                    <div v-if="asset.current_assignment.employee?.phone" class="flex justify-between">
                        <span class="text-muted-foreground">No. WhatsApp:</span>
                        <span class="font-mono font-semibold text-cyan-600">{{ asset.current_assignment.employee.phone }}</span>
                    </div>
                    <div v-if="asset.current_assignment.notes" class="pt-1">
                        <span class="text-muted-foreground block font-medium">Catatan Penyerahan:</span>
                        <p class="italic text-slate-600 dark:text-slate-400 mt-0.5">
                            "{{ asset.current_assignment.notes }}"
                        </p>
                    </div>
                </div>
            </div>

            <!-- 2. Jika status Available (In Stock) -->
            <div v-else-if="asset.status === 'available'" class="py-4 text-center space-y-2.5">
                <div class="size-11 rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 mx-auto flex items-center justify-center">
                    <IconShieldCheck class="size-6" />
                </div>
                <div>
                    <h4 class="font-bold text-sm text-foreground">
                        Tersedia di Gudang IT (In Stock)
                    </h4>
                    <p class="text-xs text-muted-foreground mt-1 max-w-xs mx-auto leading-relaxed">
                        Perangkat ini dalam kondisi baik dan siap dialokasikan kepada karyawan pemohon tiket.
                    </p>
                </div>
            </div>

            <!-- 3. Jika status Procurement -->
            <div v-else-if="asset.status === 'procurement'" class="py-4 text-center space-y-2.5">
                <div class="size-11 rounded-full bg-purple-100 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400 mx-auto flex items-center justify-center">
                    <IconReceipt2 class="size-6" />
                </div>
                <div>
                    <h4 class="font-bold text-sm text-foreground">
                        Dalam Proses Pengadaan (Procurement)
                    </h4>
                    <p class="text-xs text-muted-foreground mt-1 max-w-xs mx-auto leading-relaxed">
                        Perangkat masih dalam tahap pemesanan / proses pembelian vendor ke kantor.
                    </p>
                </div>
            </div>

            <!-- 4. Jika status Maintenance -->
            <div v-else-if="asset.status === 'maintenance'" class="py-4 text-center space-y-2.5">
                <div class="size-11 rounded-full bg-amber-100 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400 mx-auto flex items-center justify-center">
                    <IconClock class="size-6" />
                </div>
                <div>
                    <h4 class="font-bold text-sm text-foreground">
                        Dalam Servis & Perawatan (Maintenance)
                    </h4>
                    <p class="text-xs text-muted-foreground mt-1 max-w-xs mx-auto leading-relaxed">
                        Perangkat sedang ditangani oleh teknisi IT atau vendor servis luar.
                    </p>
                </div>
            </div>

            <!-- 5. Status Lainnya (e.g. Assigned tapi belum ada record, atau retired) -->
            <div v-else class="py-4 text-center space-y-2.5">
                <div class="size-11 rounded-full bg-slate-100 text-slate-600 dark:bg-slate-800 mx-auto flex items-center justify-center">
                    <IconAlertTriangle class="size-6" />
                </div>
                <div>
                    <h4 class="font-bold text-sm text-foreground capitalize">
                        Status: {{ asset.status }}
                    </h4>
                    <p class="text-xs text-muted-foreground mt-1 max-w-xs mx-auto leading-relaxed">
                        {{ asset.status === 'assigned' ? 'Perangkat tercatat digunakan, namun data penugasan pegawai belum diisi di tab Penugasan.' : 'Perangkat tidak sedang dipegang oleh karyawan manapun.' }}
                    </p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
