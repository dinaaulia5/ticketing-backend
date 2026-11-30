<script setup>
import { Head, router } from "@inertiajs/vue3";
import { onMounted } from "vue";
import { formatToRupiah } from "@/lib/utils";
import { Button } from "@/Components/ui/button";
import { IconPrinter, IconArrowLeft } from "@tabler/icons-vue";

const props = defineProps({
    reportTitle: {
        type: String,
        default: "Laporan Rekapitulasi Sistem",
    },
    tab: {
        type: String,
        default: "tickets",
    },
    records: {
        type: Array,
        default: () => [],
    },
    statistics: {
        type: Object,
        default: () => ({}),
    },
    filterPeriod: {
        type: Object,
        default: () => ({}),
    },
    printedBy: {
        type: String,
        default: "Administrator",
    },
    printedAt: {
        type: String,
        default: "",
    },
});

const triggerPrint = () => {
    window.print();
};

const goBack = () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        router.visit(route("reports.index"));
    }
};

onMounted(() => {
    // Optionally focus document
});
</script>

<template>
    <div class="min-h-screen bg-slate-100 text-slate-900 print:bg-white print:p-0">
        <Head :title="`${props.reportTitle} - Cetak Dokumen`" />

        <!-- Floating Action Header (Hidden saat Print) -->
        <div class="sticky top-0 z-50 flex items-center justify-between border-b border-slate-300 bg-white/95 px-6 py-3 shadow-sm backdrop-blur print:hidden">
            <div class="flex items-center gap-3">
                <Button variant="outline" size="sm" @click="goBack" class="text-xs">
                    <IconArrowLeft class="size-4 mr-1.5" />
                    Kembali
                </Button>
                <div>
                    <h1 class="text-sm font-bold text-slate-900">{{ props.reportTitle }}</h1>
                    <p class="text-[11px] text-slate-500">Pratinjau Dokumen Resmi Sebelum Dicetak / Disimpan ke PDF</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <Button variant="cyan" size="sm" @click="triggerPrint" class="text-xs font-semibold shadow-sm">
                    <IconPrinter class="size-4 mr-1.5" />
                    Cetak / Simpan PDF
                </Button>
            </div>
        </div>

        <!-- Lembar Kertas Laporan (Styled A4 Preview) -->
        <div class="mx-auto my-8 max-w-[210mm] rounded-xl bg-white p-10 shadow-md print:my-0 print:max-w-none print:p-6 print:shadow-none">
            
            <!-- 1. KOP DOKUMEN RESMI -->
            <div class="border-b-2 border-slate-900 pb-4 text-center">
                <h2 class="text-base font-extrabold uppercase tracking-wider text-slate-900">
                    Sistem Informasi Helpdesk IT & Manajemen Inventaris Aset
                </h2>
                <h1 class="text-lg font-black uppercase text-cyan-700 tracking-tight mt-1">
                    {{ props.reportTitle }}
                </h1>
                <p class="text-xs text-slate-600 mt-1">
                    Dokumen Rekapitulasi Operasional Layanan Teknologi Informasi & Audit Aset Perusahaan
                </p>
            </div>
            <div class="border-b border-slate-400 mt-0.5 mb-6"></div>

            <!-- 2. METADATA LAPORAN -->
            <div class="mb-6 grid grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-lg border border-slate-200">
                <div class="space-y-1">
                    <div class="flex">
                        <span class="w-32 font-semibold text-slate-500">Periode Data</span>
                        <span class="font-bold text-slate-800">
                            {{ props.filterPeriod.start_date || "Awal" }} s/d {{ props.filterPeriod.end_date || "Sekarang" }}
                        </span>
                    </div>
                    <div class="flex">
                        <span class="w-32 font-semibold text-slate-500">Kategori Laporan</span>
                        <span class="font-bold text-cyan-700 uppercase">
                            {{ { tickets: "Helpdesk IT", assets: "Inventaris Aset", maintenances: "Servis & Perawatan", procurements: "Pengadaan Perangkat" }[props.tab] || props.tab }}
                        </span>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex">
                        <span class="w-32 font-semibold text-slate-500">Tanggal Cetak</span>
                        <span class="text-slate-800">{{ props.printedAt }}</span>
                    </div>
                    <div class="flex">
                        <span class="w-32 font-semibold text-slate-500">Operator Cetak</span>
                        <span class="font-bold text-slate-800">{{ props.printedBy }}</span>
                    </div>
                </div>
            </div>

            <!-- 3. RINGKASAN EKSEKUTIF (KPI CARDS) -->
            <div class="mb-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    I. Ringkasan Eksekutif
                </h3>
                <div class="grid grid-cols-4 gap-3 text-center">
                    <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                        <span class="text-[10px] text-slate-500 block uppercase font-semibold">Total Data</span>
                        <span class="text-base font-black text-slate-900">{{ props.statistics.total ?? props.records.length }}</span>
                    </div>
                    
                    <!-- Kondisi Tiket -->
                    <template v-if="props.tab === 'tickets'">
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Selesai (Resolved)</span>
                            <span class="text-base font-black text-emerald-700">{{ props.statistics.resolved ?? 0 }}</span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Dalam Penanganan</span>
                            <span class="text-base font-black text-amber-700">{{ props.statistics.open ?? 0 }}</span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Kepatuhan SLA</span>
                            <span class="text-base font-black text-indigo-700">{{ props.statistics.sla_rate ?? 100 }}%</span>
                        </div>
                    </template>

                    <!-- Kondisi Aset -->
                    <template v-else-if="props.tab === 'assets'">
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Total Valuasi</span>
                            <span class="text-xs font-black text-emerald-700 font-mono block mt-1">
                                {{ formatToRupiah(props.statistics.total_valuation ?? 0) }}
                            </span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Aset Siap Pakai</span>
                            <span class="text-base font-black text-cyan-700">{{ props.statistics.available ?? 0 }} Unit</span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Dipinjam / Servis</span>
                            <span class="text-base font-black text-amber-700">
                                {{ (props.statistics.assigned ?? 0) + (props.statistics.maintenance ?? 0) }} Unit
                            </span>
                        </div>
                    </template>

                    <!-- Kondisi Servis -->
                    <template v-else-if="props.tab === 'maintenances'">
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Total Biaya Servis</span>
                            <span class="text-xs font-black text-emerald-700 font-mono block mt-1">
                                {{ formatToRupiah(props.statistics.total_cost ?? 0) }}
                            </span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Servis Selesai</span>
                            <span class="text-base font-black text-cyan-700">{{ props.statistics.completed ?? 0 }}</span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Dalam Pengerjaan</span>
                            <span class="text-base font-black text-amber-700">{{ props.statistics.in_progress ?? 0 }}</span>
                        </div>
                    </template>

                    <!-- Kondisi Pengadaan -->
                    <template v-else-if="props.tab === 'procurements'">
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Menunggu Approval</span>
                            <span class="text-base font-black text-amber-700">{{ props.statistics.pending ?? 0 }}</span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Disetujui Pengadaan</span>
                            <span class="text-base font-black text-emerald-700">{{ props.statistics.approved ?? 0 }}</span>
                        </div>
                        <div class="border border-slate-300 rounded p-2.5 bg-slate-50">
                            <span class="text-[10px] text-slate-500 block uppercase font-semibold">Ditolak</span>
                            <span class="text-base font-black text-rose-700">{{ props.statistics.rejected ?? 0 }}</span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- 4. TABEL RINCIAN DOKUMEN -->
            <div class="mb-8">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    II. Rincian Data Rekapitulasi
                </h3>

                <!-- Tabel Tiket -->
                <table v-if="props.tab === 'tickets'" class="w-full border-collapse border border-slate-300 text-[11px]">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="border border-slate-300 p-1.5 text-center w-8">No</th>
                            <th class="border border-slate-300 p-1.5 text-left">No. Tiket</th>
                            <th class="border border-slate-300 p-1.5 text-left">Judul Masalah</th>
                            <th class="border border-slate-300 p-1.5 text-left">Kategori</th>
                            <th class="border border-slate-300 p-1.5 text-left">Pelapor</th>
                            <th class="border border-slate-300 p-1.5 text-center">Prioritas</th>
                            <th class="border border-slate-300 p-1.5 text-center">Status</th>
                            <th class="border border-slate-300 p-1.5 text-center">Kepatuhan SLA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, idx) in props.records" :key="item.id" class="border-b border-slate-200">
                            <td class="border border-slate-300 p-1.5 text-center">{{ idx + 1 }}</td>
                            <td class="border border-slate-300 p-1.5 font-mono font-semibold">{{ item.ticket_number }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.title }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.category?.name || "-" }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.user?.name || "-" }}</td>
                            <td class="border border-slate-300 p-1.5 text-center uppercase">{{ item.priority || "NORMAL" }}</td>
                            <td class="border border-slate-300 p-1.5 text-center uppercase font-semibold">{{ item.status }}</td>
                            <td class="border border-slate-300 p-1.5 text-center">
                                {{ item.sla_tracking?.status === 'achieved' ? 'Tepat Waktu' : (item.sla_tracking?.status === 'breached' ? 'Terlambat' : 'Diproses') }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Tabel Aset -->
                <table v-else-if="props.tab === 'assets'" class="w-full border-collapse border border-slate-300 text-[11px]">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="border border-slate-300 p-1.5 text-center w-8">No</th>
                            <th class="border border-slate-300 p-1.5 text-left">Kode Aset</th>
                            <th class="border border-slate-300 p-1.5 text-left">Nama Perangkat</th>
                            <th class="border border-slate-300 p-1.5 text-left">Kategori</th>
                            <th class="border border-slate-300 p-1.5 text-left">Merk / Model</th>
                            <th class="border border-slate-300 p-1.5 text-left">Lokasi</th>
                            <th class="border border-slate-300 p-1.5 text-center">Kondisi</th>
                            <th class="border border-slate-300 p-1.5 text-center">Status</th>
                            <th class="border border-slate-300 p-1.5 text-right">Nilai Beli</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, idx) in props.records" :key="item.id" class="border-b border-slate-200">
                            <td class="border border-slate-300 p-1.5 text-center">{{ idx + 1 }}</td>
                            <td class="border border-slate-300 p-1.5 font-mono font-semibold">{{ item.asset_code }}</td>
                            <td class="border border-slate-300 p-1.5 font-semibold">{{ item.name }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.category?.name || "-" }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.brand }} {{ item.model }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.location?.location_name || "-" }}</td>
                            <td class="border border-slate-300 p-1.5 text-center uppercase">{{ item.condition }}</td>
                            <td class="border border-slate-300 p-1.5 text-center uppercase font-semibold">{{ item.status }}</td>
                            <td class="border border-slate-300 p-1.5 text-right font-mono">{{ formatToRupiah(item.purchase_price) }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Tabel Servis -->
                <table v-else-if="props.tab === 'maintenances'" class="w-full border-collapse border border-slate-300 text-[11px]">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="border border-slate-300 p-1.5 text-center w-8">No</th>
                            <th class="border border-slate-300 p-1.5 text-left">Kode Aset</th>
                            <th class="border border-slate-300 p-1.5 text-left">Nama Aset</th>
                            <th class="border border-slate-300 p-1.5 text-left">Judul Servis</th>
                            <th class="border border-slate-300 p-1.5 text-left">Teknisi / Vendor</th>
                            <th class="border border-slate-300 p-1.5 text-center">Status</th>
                            <th class="border border-slate-300 p-1.5 text-right">Biaya Servis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, idx) in props.records" :key="item.id" class="border-b border-slate-200">
                            <td class="border border-slate-300 p-1.5 text-center">{{ idx + 1 }}</td>
                            <td class="border border-slate-300 p-1.5 font-mono font-semibold">{{ item.asset?.asset_code || "-" }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.asset?.name || "-" }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.title }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.vendor_name || (item.performed_by?.name ?? "Internal IT") }}</td>
                            <td class="border border-slate-300 p-1.5 text-center uppercase font-semibold">{{ item.status }}</td>
                            <td class="border border-slate-300 p-1.5 text-right font-mono">{{ formatToRupiah(item.cost) }}</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Tabel Pengadaan -->
                <table v-else-if="props.tab === 'procurements'" class="w-full border-collapse border border-slate-300 text-[11px]">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="border border-slate-300 p-1.5 text-center w-8">No</th>
                            <th class="border border-slate-300 p-1.5 text-left">No. Pengajuan</th>
                            <th class="border border-slate-300 p-1.5 text-left">Kebutuhan Perangkat</th>
                            <th class="border border-slate-300 p-1.5 text-left">Rujukan Tiket</th>
                            <th class="border border-slate-300 p-1.5 text-left">Pemohon</th>
                            <th class="border border-slate-300 p-1.5 text-center">Status Approval</th>
                            <th class="border border-slate-300 p-1.5 text-left">Diverifikasi Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, idx) in props.records" :key="item.id" class="border-b border-slate-200">
                            <td class="border border-slate-300 p-1.5 text-center">{{ idx + 1 }}</td>
                            <td class="border border-slate-300 p-1.5 font-mono font-semibold">{{ item.request_number }}</td>
                            <td class="border border-slate-300 p-1.5 font-medium">{{ item.title }}</td>
                            <td class="border border-slate-300 p-1.5 font-mono text-[10px]">
                                {{ item.ticket ? `[${item.ticket.ticket_number}]` : "Pengajuan Divisi" }}
                            </td>
                            <td class="border border-slate-300 p-1.5">{{ item.requested_by?.name || "-" }}</td>
                            <td class="border border-slate-300 p-1.5 text-center uppercase font-semibold">{{ item.status }}</td>
                            <td class="border border-slate-300 p-1.5">{{ item.latest_approval?.approver?.name || "Belum Diverifikasi" }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- 5. LEMBAR PENGESAHAN / TANDA TANGAN DOKUMEN -->
            <div class="mt-12 pt-6 border-t border-slate-300 text-xs text-slate-800">
                <div class="flex justify-between items-start px-6">
                    <!-- Kiri: Pembuat Laporan -->
                    <div class="text-center w-56">
                        <p class="text-slate-500">Dibuat & Diverifikasi Oleh:</p>
                        <p class="font-semibold text-slate-700 mt-0.5">Petugas / Operator IT</p>
                        <div class="h-20"></div>
                        <p class="font-bold underline text-slate-900">{{ props.printedBy }}</p>
                        <p class="text-[10px] text-slate-500">Staff Divisi TI</p>
                    </div>

                    <!-- Kanan: Kepala IT / Pimpinan -->
                    <div class="text-center w-56">
                        <p class="text-slate-500">Mengetahui & Menyetujui:</p>
                        <p class="font-semibold text-slate-700 mt-0.5">Kepala Divisi Teknologi Informasi</p>
                        <div class="h-20"></div>
                        <p class="font-bold underline text-slate-900">Dina Nur Auliana, S.Kom.</p>
                        <p class="text-[10px] text-slate-500">NIP / NUP. IT-MGR-2026</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<style>
@media print {
    @page {
        size: A4 portrait;
        margin: 12mm;
    }
    body {
        background-color: white !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>
