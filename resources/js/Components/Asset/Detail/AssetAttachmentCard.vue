<script setup>
import { Card, CardHeader, CardTitle, CardContent } from "@/Components/ui/card";
import { IconPaperclip } from "@tabler/icons-vue";

defineProps({
    attachments: {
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
                    <IconPaperclip class="size-5" />
                </div>
                <CardTitle class="text-sm font-bold text-slate-900 dark:text-slate-100">
                    Lampiran & Dokumen Invoice
                </CardTitle>
            </div>
        </CardHeader>

        <CardContent class="p-5">
            <div v-if="attachments && attachments.length" class="space-y-2">
                <div
                    v-for="att in attachments"
                    :key="att.id"
                    class="flex items-center justify-between p-3 rounded-lg border border-slate-200/80 bg-slate-50/60 dark:border-slate-800 dark:bg-slate-800/40 text-xs"
                >
                    <div class="flex items-center gap-2.5 truncate">
                        <IconPaperclip class="size-4 text-cyan-600 shrink-0" />
                        <span class="font-medium text-foreground truncate">{{ att.file_name }}</span>
                        <span class="text-muted-foreground text-[11px]">({{ att.file_size }})</span>
                    </div>
                    <a
                        :href="att.file_path"
                        target="_blank"
                        class="text-xs font-semibold text-cyan-600 hover:underline shrink-0"
                    >
                        Unduh File &rarr;
                    </a>
                </div>
            </div>
            <div v-else class="text-xs text-muted-foreground italic py-2">
                Belum ada dokumen atau foto fisik yang dilampirkan pada aset ini.
            </div>
        </CardContent>
    </Card>
</template>
