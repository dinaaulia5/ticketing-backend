<script setup>
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import { IconCpu } from "@tabler/icons-vue";

defineProps({
    specifications: {
        type: Object,
        default: () => ({}),
    },
});
</script>

<template>
    <Card class="border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <CardHeader class="p-5 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                    <IconCpu class="size-5" />
                </div>
                <CardTitle class="text-sm font-bold text-slate-900 dark:text-slate-100">
                    Spesifikasi Teknis (Hardware & Jaringan)
                </CardTitle>
            </div>
        </CardHeader>

        <CardContent class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
                <!-- CPU -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 space-y-1">
                    <span class="text-muted-foreground block text-[11px] font-medium">Processor (CPU)</span>
                    <span class="font-bold text-foreground block text-xs">{{ specifications?.processor || "-" }}</span>
                </div>

                <!-- RAM -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 space-y-1">
                    <span class="text-muted-foreground block text-[11px] font-medium">Kapasitas RAM</span>
                    <span class="font-bold text-foreground block text-xs">{{ specifications?.ram || "-" }}</span>
                </div>

                <!-- Storage -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 space-y-1">
                    <span class="text-muted-foreground block text-[11px] font-medium">Media Penyimpanan</span>
                    <span class="font-bold text-foreground block text-xs">{{ specifications?.storage || "-" }}</span>
                </div>

                <!-- OS -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 space-y-1">
                    <span class="text-muted-foreground block text-[11px] font-medium">Sistem Operasi (OS)</span>
                    <span class="font-bold text-foreground block text-xs">{{ specifications?.os || "-" }}</span>
                </div>

                <!-- IP Address -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 space-y-1">
                    <span class="text-muted-foreground block text-[11px] font-medium">Alamat IP (IP Address)</span>
                    <span class="font-mono font-bold text-cyan-600 dark:text-cyan-400 block text-xs">
                        {{ specifications?.ip_address || "DHCP / Tidak diset" }}
                    </span>
                </div>

                <!-- MAC Address -->
                <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 p-3 space-y-1">
                    <span class="text-muted-foreground block text-[11px] font-medium">MAC Address</span>
                    <span class="font-mono font-bold text-foreground block text-xs">
                        {{ specifications?.mac_address || "-" }}
                    </span>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
