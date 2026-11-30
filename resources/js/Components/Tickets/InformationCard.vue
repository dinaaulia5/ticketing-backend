<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import {
    IconInfoCircle,
    IconDeviceLaptop,
    IconPackage,
    IconCalendar,
    IconFolder,
} from "@tabler/icons-vue";
import { formatDateIndo } from "@/lib/utils";

const props = defineProps({
    ticket: {
        type: Object,
        required: true,
    },
});

const isServiceRequest = computed(() => {
    return props.ticket.ticket_type === "service_request" || !!props.ticket.service_request;
});

const serviceRequest = computed(() => {
    return props.ticket.service_request ?? null;
});

const primaryAsset = computed(() => {
    return props.ticket.assets?.[0] ?? null;
});

const requestTypeLabel = (type) => {
    const map = {
        hardware: "Perangkat Keras (Hardware)",
        software: "Aplikasi / Lisensi Software",
        access: "Hak Akses / Akun / VPN",
        account: "Pembuatan Akun",
        other: "Layanan Lainnya",
    };
    return map[type] || type || "-";
};
</script>

<template>
    <Card class="rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden bg-white dark:bg-slate-900">
        <!-- Header -->
        <CardHeader class="px-6 py-4.5 border-b border-slate-200/90 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-850/50">
            <CardTitle class="flex items-center gap-2.5 text-base font-bold text-slate-900 dark:text-slate-50">
                <div class="p-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-900/50">
                    <IconInfoCircle class="h-4.5 w-4.5" />
                </div>
                <span>Rincian Informasi Tiket</span>
            </CardTitle>
        </CardHeader>

        <!-- Content -->
        <CardContent class="p-6 space-y-6">
            <!-- 1. Subjek / Judul Tiket (Dengan Ruang & Hirarki yang Jelas) -->
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/50 p-5 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                    Subjek / Judul Tiket
                </span>
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-slate-50 leading-relaxed">
                    {{ ticket.title }}
                </h3>
            </div>

            <!-- 2. Grid Kategori & Subsystem -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 space-y-1.5">
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium block">Kategori Layanan</span>
                    <div class="flex items-center gap-2 font-semibold text-slate-900 dark:text-slate-100 text-sm">
                        <IconFolder class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                        <span>{{ ticket.category?.name ?? "Umum / Belum Dikategorikan" }}</span>
                    </div>
                </div>

                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 space-y-1.5">
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium block">Subsystem / Modul</span>
                    <span class="font-semibold text-slate-900 dark:text-slate-100 text-sm block">
                        {{ ticket.subsystem?.name ?? "Tidak ditentukan (Umum)" }}
                    </span>
                </div>
            </div>

            <!-- 3. Rincian Khusus SERVICE REQUEST (Dibuat Jelas & Tegas) -->
            <div
                v-if="isServiceRequest && serviceRequest"
                class="rounded-xl border-2 border-cyan-200 dark:border-cyan-800/70 bg-cyan-50/40 dark:bg-cyan-950/20 p-5 space-y-4 shadow-xs"
            >
                <div class="flex items-center justify-between border-b border-cyan-200/80 dark:border-cyan-800/60 pb-3">
                    <div class="flex items-center gap-2 text-cyan-900 dark:text-cyan-200 font-bold text-sm">
                        <IconPackage class="h-5 w-5 text-cyan-600 dark:text-cyan-400" />
                        <span>Detail Permohonan Service Request</span>
                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white dark:bg-cyan-900/60 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-700 shadow-xs">
                        {{ requestTypeLabel(serviceRequest.request_type) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="space-y-1">
                        <span class="text-slate-500 dark:text-slate-400 block">Nama Barang / Layanan:</span>
                        <strong class="text-slate-900 dark:text-slate-50 text-sm font-semibold block">
                            {{ serviceRequest.item_name || ticket.title }}
                        </strong>
                    </div>

                    <div class="space-y-1">
                        <span class="text-slate-500 dark:text-slate-400 block">Jumlah (Qty):</span>
                        <strong class="text-slate-900 dark:text-slate-50 text-sm font-semibold block">
                            {{ serviceRequest.quantity ?? 1 }} Unit
                        </strong>
                    </div>

                    <div class="space-y-1">
                        <span class="text-slate-500 dark:text-slate-400 block">Dibutuhkan Pada:</span>
                        <div class="flex items-center gap-1.5 font-semibold text-slate-900 dark:text-slate-50 text-sm">
                            <IconCalendar class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                            <span>{{ serviceRequest.needed_at ? formatDateIndo(serviceRequest.needed_at) : "Segera / Secepatnya" }}</span>
                        </div>
                    </div>
                </div>

                <div v-if="serviceRequest.justification" class="pt-3 border-t border-cyan-200/80 dark:border-cyan-800/60 space-y-1.5">
                    <span class="text-xs text-slate-600 dark:text-slate-300 font-semibold block">
                        Alasan / Justifikasi Kebutuhan:
                    </span>
                    <div class="text-slate-800 dark:text-slate-200 text-sm bg-white dark:bg-slate-900 p-4 rounded-xl border border-cyan-200/90 dark:border-cyan-800/70 leading-relaxed whitespace-pre-line shadow-xs">
                        {{ serviceRequest.justification }}
                    </div>
                </div>
            </div>

            <!-- 4. Rincian ASET TERKAIT (Affected Asset) -->
            <div
                v-if="primaryAsset"
                class="rounded-xl border-2 border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-850/40 p-5 space-y-3.5 shadow-xs"
            >
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <div class="flex items-center gap-2 text-slate-900 dark:text-slate-100 font-bold text-sm">
                        <IconDeviceLaptop class="h-5 w-5 text-cyan-600 dark:text-cyan-400" />
                        <span>Aset IT yang Terkait dengan Tiket</span>
                    </div>

                    <span class="px-2.5 py-0.5 rounded-md text-xs font-mono font-semibold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700">
                        {{ primaryAsset.asset_code }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block mb-0.5">Nama Perangkat:</span>
                        <strong class="text-slate-900 dark:text-slate-100 text-sm font-semibold">{{ primaryAsset.name }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block mb-0.5">Merk & Model:</span>
                        <span class="text-slate-800 dark:text-slate-200 font-medium text-sm">{{ primaryAsset.brand }} {{ primaryAsset.model }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 block mb-0.5">Serial Number:</span>
                        <span class="font-mono text-slate-800 dark:text-slate-200 font-medium">{{ primaryAsset.serial_number || "-" }}</span>
                    </div>
                </div>

                <div v-if="primaryAsset.pivot?.notes" class="text-xs text-slate-500 dark:text-slate-400 pt-1">
                    Catatan Aset: <em class="text-slate-700 dark:text-slate-200">{{ primaryAsset.pivot.notes }}</em>
                </div>
            </div>

            <!-- 5. Deskripsi Detail / Catatan Tambahan -->
            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                    {{ isServiceRequest ? "Catatan Tambahan & Spesifikasi" : "Deskripsi Kendala & Kronologi" }}
                </span>

                <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 p-5 text-sm text-slate-800 dark:text-slate-200 leading-relaxed whitespace-pre-line font-normal">
                    {{ ticket.description || "Tidak ada deskripsi tambahan." }}
                </div>
            </div>
        </CardContent>
    </Card>
</template>
