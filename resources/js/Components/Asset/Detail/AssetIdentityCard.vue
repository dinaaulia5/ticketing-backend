<script setup>
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import { IconDevices } from "@tabler/icons-vue";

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
                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                    <IconDevices class="size-5" />
                </div>
                <CardTitle class="text-sm font-bold text-slate-900 dark:text-slate-100">
                    Identitas Perangkat & Pabrikan
                </CardTitle>
            </div>
        </CardHeader>

        <CardContent class="p-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <!-- Brand -->
                <div class="space-y-1">
                    <span class="text-muted-foreground block font-medium">Brand / Pabrikan:</span>
                    <span class="font-bold text-foreground text-sm">{{ asset.brand || "-" }}</span>
                </div>

                <!-- Model -->
                <div class="space-y-1">
                    <span class="text-muted-foreground block font-medium">Model / Seri:</span>
                    <span class="font-bold text-foreground text-sm">{{ asset.model || "-" }}</span>
                </div>

                <!-- Serial Number -->
                <div class="space-y-1 sm:col-span-2">
                    <span class="text-muted-foreground block font-medium">Serial Number (S/N) Pabrik:</span>
                    <span class="font-mono font-bold text-foreground bg-muted/60 px-2.5 py-1 rounded inline-block text-xs">
                        {{ asset.serial_number || "Tidak terdaftar" }}
                    </span>
                </div>

                <!-- Catatan Tambahan -->
                <div class="space-y-1 sm:col-span-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <span class="text-muted-foreground block font-medium">Catatan Internal:</span>
                    <p class="text-slate-700 dark:text-slate-300 leading-relaxed italic bg-slate-50 dark:bg-slate-800/40 p-3 rounded-lg border border-slate-200/60 dark:border-slate-800">
                        {{ asset.notes || "Tidak ada catatan internal untuk perangkat ini." }}
                    </p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
