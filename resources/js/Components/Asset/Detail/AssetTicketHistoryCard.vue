<script setup>
import { Link } from "@inertiajs/vue3";
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import { IconTicket } from "@tabler/icons-vue";

defineProps({
    tickets: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Card class="border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm">
        <CardHeader class="p-5 pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                    <IconTicket class="size-5" />
                </div>
                <CardTitle class="text-sm font-bold text-slate-900 dark:text-slate-100">
                    Riwayat Tiket Terkait Aset
                </CardTitle>
            </div>
        </CardHeader>

        <CardContent class="p-5">
            <div v-if="tickets && tickets.length" class="space-y-3">
                <div
                    v-for="tck in tickets"
                    :key="tck.id"
                    class="p-3 rounded-xl border border-slate-200/80 bg-slate-50/60 dark:border-slate-800 dark:bg-slate-800/40 hover:bg-slate-100/70 dark:hover:bg-slate-800/80 transition-colors text-xs space-y-1.5"
                >
                    <div class="flex items-center justify-between">
                        <Link :href="route('tickets.show', tck.id)" class="font-mono font-bold text-cyan-600 hover:underline">
                            #{{ tck.ticket_number }}
                        </Link>
                        <span class="capitalize text-[10px] font-semibold px-2 py-0.5 rounded bg-muted border border-border/60">
                            {{ tck.status }}
                        </span>
                    </div>
                    <p class="font-medium text-foreground truncate">
                        {{ tck.title }}
                    </p>
                    <p class="text-[11px] text-muted-foreground">
                        Pelapor: {{ tck.creator_name || "Karyawan" }} &bull; {{ tck.created_at }}
                    </p>
                </div>
            </div>
            <div v-else class="text-xs text-muted-foreground italic py-2">
                Belum ada tiket gangguan atau permintaan yang terkait dengan aset ini.
            </div>
        </CardContent>
    </Card>
</template>
