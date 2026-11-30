<script setup>
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogFooter,
} from "@/Components/ui/dialog";
import { Button } from "@/Components/ui/button";
import {
    IconTruckDelivery,
    IconTicket,
    IconClock,
    IconCircleCheck,
    IconX,
    IconShieldCheck,
    IconUser,
} from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    procurement: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const getStatusBadge = (status) => {
    switch (status) {
        case "approved":
            return {
                label: "Disetujui (Approved)",
                class: "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20",
            };
        case "rejected":
            return {
                label: "Ditolak (Rejected)",
                class: "bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20",
            };
        case "pending":
        default:
            return {
                label: "Menunggu Persetujuan",
                class: "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20",
            };
    }
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-[620px] max-h-[85vh] overflow-y-auto">
            <DialogHeader>
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                        <IconTruckDelivery class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-lg font-bold text-slate-900 dark:text-white">
                            Rincian Permintaan Pengadaan
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground">
                            Detail pengajuan kebutuhan perangkat dan rekam jejak persetujuan manajemen.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <div v-if="procurement" class="space-y-4 pt-2 text-xs">
                <!-- Header Badge & Status -->
                <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/90 dark:border-slate-800">
                    <div class="space-y-0.5">
                        <span class="text-muted-foreground text-[10px] uppercase font-bold tracking-wider">No. Permintaan</span>
                        <div class="font-mono text-sm font-bold text-cyan-600 dark:text-cyan-400">
                            {{ procurement.request_number }}
                        </div>
                    </div>
                    <span
                        class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-semibold shadow-2xs"
                        :class="getStatusBadge(procurement.status).class"
                    >
                        {{ getStatusBadge(procurement.status).label }}
                    </span>
                </div>

                <!-- Informasi Inti Pengajuan -->
                <div class="rounded-xl border border-slate-200/90 dark:border-slate-800 p-4 space-y-3">
                    <div>
                        <span class="text-muted-foreground font-medium">Judul Pengajuan:</span>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white mt-0.5">
                            {{ procurement.title }}
                        </h4>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100 dark:border-slate-800">
                        <div>
                            <span class="text-muted-foreground">Diajukan Oleh:</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <IconUser class="size-3.5 text-muted-foreground" />
                                <span class="font-semibold text-slate-800 dark:text-slate-200">
                                    {{ procurement.requested_by?.name || '-' }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <span class="text-muted-foreground">Tanggal Pengajuan:</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <IconClock class="size-3.5 text-muted-foreground" />
                                <span class="font-medium text-slate-700 dark:text-slate-300">
                                    {{ procurement.created_at_formatted || '-' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-span-2" v-if="procurement.ticket">
                            <span class="text-muted-foreground">Rujukan Tiket Helpdesk:</span>
                            <div class="flex items-center gap-2 mt-1 p-2 rounded-lg bg-cyan-500/5 border border-cyan-500/20 text-cyan-900 dark:text-cyan-200">
                                <IconTicket class="size-4 text-cyan-500 shrink-0" />
                                <div>
                                    <span class="font-mono font-bold text-cyan-600 dark:text-cyan-400">
                                        [{{ procurement.ticket.ticket_number }}]
                                    </span>
                                    {{ procurement.ticket.title }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi Spesifikasi Kebutuhan -->
                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                        <span class="text-muted-foreground font-semibold">Deskripsi Kebutuhan & Spesifikasi:</span>
                        <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line leading-relaxed mt-1 p-2.5 rounded-lg bg-slate-50 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                            {{ procurement.description || 'Tidak ada deskripsi tambahan.' }}
                        </p>
                    </div>
                </div>

                <!-- Riwayat Persetujuan (Approvals History) -->
                <div class="rounded-xl border border-slate-200/90 dark:border-slate-800 p-4 space-y-3">
                    <h4 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
                        <IconShieldCheck class="size-4 text-cyan-500" />
                        Riwayat Verifikasi & Persetujuan
                    </h4>

                    <template v-if="procurement.approvals && procurement.approvals.length > 0">
                        <div class="space-y-2.5">
                            <div
                                v-for="(appr, i) in procurement.approvals"
                                :key="appr.id"
                                class="p-3 rounded-lg border flex flex-col gap-1.5"
                                :class="appr.status === 'approved' 
                                    ? 'bg-emerald-500/5 border-emerald-500/20' 
                                    : 'bg-rose-500/5 border-rose-500/20'"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 font-bold" :class="appr.status === 'approved' ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-700 dark:text-rose-400'">
                                        <component :is="appr.status === 'approved' ? IconCircleCheck : IconX" class="size-4" />
                                        <span>{{ appr.status === 'approved' ? 'Disetujui' : 'Ditolak' }}</span>
                                    </div>
                                    <span class="text-[10px] text-muted-foreground">
                                        {{ appr.approved_at || appr.created_at }}
                                    </span>
                                </div>

                                <div class="text-[11px] text-muted-foreground">
                                    Oleh: <span class="font-semibold text-slate-800 dark:text-slate-200">{{ appr.approver?.name || 'Approver' }}</span>
                                </div>

                                <div v-if="appr.note" class="text-slate-700 dark:text-slate-300 italic pt-1 border-t border-slate-200/40 dark:border-slate-800">
                                    &ldquo;{{ appr.note }}&rdquo;
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-900/40 text-center text-muted-foreground border border-dashed border-slate-200 dark:border-slate-800">
                            Belum ada verifikasi atau tindakan persetujuan dari pimpinan.
                        </div>
                    </template>
                </div>
            </div>

            <DialogFooter class="pt-2">
                <Button
                    type="button"
                    variant="ghost"
                    @click="emit('update:open', false)"
                    class="text-xs font-semibold text-slate-600 dark:text-slate-400"
                >
                    Tutup
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
