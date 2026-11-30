<script setup>
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import { Button } from "@/Components/ui/button";
import {
    IconPaperclip,
    IconFileTypePdf,
    IconPhoto,
    IconFile,
    IconEye,
    IconDownload,
} from "@tabler/icons-vue";

defineProps({
    attachments: {
        type: Array,
        default: () => [],
    },
});

const formatFileSize = (size) => {
    if (!size) return "0 KB";
    if (size < 1024 * 1024) {
        return `${(size / 1024).toFixed(1)} KB`;
    }
    return `${(size / (1024 * 1024)).toFixed(1)} MB`;
};

const getFileIcon = (fileType) => {
    if (fileType?.includes("pdf")) return IconFileTypePdf;
    if (fileType?.startsWith("image/")) return IconPhoto;
    return IconFile;
};

const getFileColor = (fileType) => {
    if (fileType?.includes("pdf")) return "text-red-500";
    if (fileType?.startsWith("image/")) return "text-cyan-500";
    return "text-slate-500";
};

const previewFile = (file) => {
    if (!file.preview_url) return;
    window.open(file.preview_url, "_blank", "noopener,noreferrer");
};

const downloadFile = (file) => {
    if (!file.download_url) return;
    window.open(file.download_url, "_blank", "noopener,noreferrer");
};
</script>

<template>
    <Card class="rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden bg-white dark:bg-slate-900">
        <!-- Header -->
        <CardHeader class="px-6 py-4.5 border-b border-slate-200/90 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-850/50">
            <CardTitle class="flex items-center gap-2.5 text-base font-bold text-slate-900 dark:text-slate-50">
                <div class="p-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-900/50">
                    <IconPaperclip class="h-4.5 w-4.5" />
                </div>
                <span>Berkas Lampiran ({{ attachments.length }})</span>
            </CardTitle>
        </CardHeader>

        <!-- Content -->
        <CardContent class="p-6">
            <!-- Empty State -->
            <div
                v-if="attachments.length === 0"
                class="flex flex-col items-center justify-center gap-2 py-8 text-slate-400 border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50/40 dark:bg-slate-900/20"
            >
                <IconPaperclip class="h-8 w-8 opacity-40 text-cyan-600" />
                <p class="text-xs">Tidak ada file lampiran pada tiket ini.</p>
            </div>

            <!-- Attachment List -->
            <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div
                    v-for="file in attachments"
                    :key="file.id"
                    class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/30 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <component
                            :is="getFileIcon(file.file_type)"
                            :class="['h-8 w-8 shrink-0', getFileColor(file.file_type)]"
                        />

                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-slate-900 dark:text-slate-100">
                                {{ file.file_name }}
                            </p>
                            <p class="text-[11px] text-slate-400">
                                {{ formatFileSize(file.file_size) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 shrink-0">
                        <Button
                            v-if="file.preview_url"
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="h-8 w-8 text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 dark:hover:bg-cyan-950/40"
                            title="Buka lampiran"
                            @click="previewFile(file)"
                        >
                            <IconEye class="h-4 w-4" />
                        </Button>

                        <Button
                            v-if="file.download_url"
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="h-8 w-8 text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 dark:hover:bg-cyan-950/40"
                            title="Unduh lampiran"
                            @click="downloadFile(file)"
                        >
                            <IconDownload class="h-4 w-4" />
                        </Button>
                    </div>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
