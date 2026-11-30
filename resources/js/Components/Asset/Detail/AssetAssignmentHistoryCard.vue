<script setup>
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import { IconHistory } from "@tabler/icons-vue";

defineProps({
    assignments: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Card class="border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <CardHeader class="p-5 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-slate-500/10 text-slate-600 dark:text-slate-400">
                    <IconHistory class="size-5" />
                </div>
                <CardTitle class="text-sm font-bold text-slate-900 dark:text-slate-100">
                    Riwayat Alokasi & Peminjaman
                </CardTitle>
            </div>
        </CardHeader>

        <CardContent class="p-5">
            <div v-if="assignments && assignments.length" class="space-y-4">
                <div
                    v-for="hist in assignments"
                    :key="hist.id"
                    class="relative pl-5 border-l-2 border-slate-200 dark:border-slate-800 space-y-1 text-xs"
                >
                    <span class="absolute -left-[5px] top-1 size-2 rounded-full bg-cyan-500"></span>
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-foreground">{{ hist.employee_name }}</span>
                        <span
                            class="text-[10px] px-2 py-0.5 rounded font-semibold"
                            :class="hist.is_current ? 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/60 dark:text-cyan-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800'"
                        >
                            {{ hist.is_current ? "Saat Ini" : "Selesai" }}
                        </span>
                    </div>
                    <p class="text-muted-foreground text-[11px]">
                        NUP: {{ hist.employee_nup || "-" }} &bull; Diserahkan: {{ hist.assigned_at }}
                    </p>
                    <p v-if="hist.returned_at" class="text-muted-foreground text-[11px]">
                        Dikembalikan: {{ hist.returned_at }}
                    </p>
                </div>
            </div>
            <div v-else class="text-xs text-muted-foreground italic py-2">
                Belum ada riwayat peminjaman untuk aset ini.
            </div>
        </CardContent>
    </Card>
</template>
