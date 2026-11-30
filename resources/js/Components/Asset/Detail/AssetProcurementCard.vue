<script setup>
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import { IconReceipt2 } from "@tabler/icons-vue";

defineProps({
    asset: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Card class="border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <CardHeader class="p-5 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                    <IconReceipt2 class="size-5" />
                </div>
                <CardTitle class="text-sm font-bold text-slate-900 dark:text-slate-100">
                    Pengadaan & Garansi (Procurement)
                </CardTitle>
            </div>
        </CardHeader>

        <CardContent class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <!-- Tanggal Beli -->
                <div class="space-y-1">
                    <span class="text-muted-foreground block font-medium">Tanggal Pengadaan / Pembelian:</span>
                    <span class="font-bold text-foreground">{{ asset.purchase_date_formatted || "-" }}</span>
                </div>

                <!-- Nilai Beli -->
                <div class="space-y-1">
                    <span class="text-muted-foreground block font-medium">Nilai Pembelian Awal:</span>
                    <span class="font-bold text-cyan-600 dark:text-cyan-400 text-sm">
                        {{ asset.purchase_price_formatted || "-" }}
                    </span>
                </div>

                <!-- Masa Garansi -->
                <div class="space-y-1">
                    <span class="text-muted-foreground block font-medium">Batas Waktu Garansi:</span>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-foreground">{{ asset.warranty_expiry_formatted || "-" }}</span>
                        <span
                            v-if="asset.warranty_status === 'active'"
                            class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950 dark:text-emerald-400"
                        >
                            Garansi Aktif
                        </span>
                        <span
                            v-else-if="asset.warranty_status === 'expired'"
                            class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-950 dark:text-rose-400"
                        >
                            Garansi Habis
                        </span>
                    </div>
                </div>

                <!-- EOL -->
                <div class="space-y-1">
                    <span class="text-muted-foreground block font-medium">Estimasi Akhir Masa Pakai (EOL):</span>
                    <span class="font-bold text-foreground">{{ asset.end_of_life_formatted || "-" }}</span>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
