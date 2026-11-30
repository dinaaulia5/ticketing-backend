<script setup>
import { watch } from "vue";
import { useForm } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

import { flashMessage } from "@/lib/utils";
import InputError from "@/Components/InputError.vue";

import { Button } from "@/Components/ui/button";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";

import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogFooter,
} from "@/Components/ui/dialog";

import {
    IconCircleCheck,
    IconCheck,
    IconX,
    IconShieldCheck,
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

const form = useForm({
    status: "approved",
    note: "",
});

watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) {
            form.reset();
            form.clearErrors();
            return;
        }
        form.status = "approved";
        form.note = "";
        form.clearErrors();
    },
);

const handleToast = (page) => {
    const flash = flashMessage(page);
    if (flash && flash.message) {
        const toastType = ["success", "error", "info", "warning"].includes(flash.type) ? flash.type : "success";
        if (typeof toast[toastType] === "function") {
            toast[toastType](flash.message);
        } else {
            toast(flash.message);
        }
    }
};

const submit = () => {
    if (!props.procurement?.id) return;

    form.post(route("procurement-requests.approve", props.procurement.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            handleToast(page);
            form.reset();
            emit("update:open", false);
        },
    });
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-[500px]">
            <DialogHeader>
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                        <IconShieldCheck class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-lg font-bold text-slate-900 dark:text-white">
                            Persetujuan Pengadaan (Approval)
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground">
                            Tentukan keputusan persetujuan dan berikan catatan manajerial untuk pemohon.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <!-- Ringkasan Pengajuan -->
            <div v-if="procurement" class="rounded-xl border border-slate-200/90 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/70 p-3.5 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-muted-foreground font-medium">Nomor Permintaan</span>
                    <span class="font-mono font-bold text-cyan-600 dark:text-cyan-400 bg-cyan-500/10 px-2 py-0.5 rounded">
                        {{ procurement.request_number }}
                    </span>
                </div>
                <div>
                    <span class="text-muted-foreground font-medium">Judul Pengajuan:</span>
                    <p class="font-semibold text-slate-900 dark:text-white mt-0.5">{{ procurement.title }}</p>
                </div>
                <div v-if="procurement.ticket">
                    <span class="text-muted-foreground font-medium">Merujuk ke Tiket:</span>
                    <p class="font-medium text-slate-800 dark:text-slate-200 mt-0.5">
                        [{{ procurement.ticket.ticket_number }}] {{ procurement.ticket.title }}
                    </p>
                </div>
                <div>
                    <span class="text-muted-foreground font-medium">Diajukan Oleh:</span>
                    <p class="font-medium text-slate-800 dark:text-slate-200 mt-0.5">
                        {{ procurement.requested_by?.name || '-' }} ({{ procurement.created_at_formatted || '-' }})
                    </p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4 pt-1">
                <!-- Pilihan Keputusan -->
                <div class="space-y-2">
                    <Label class="text-xs font-semibold">Keputusan Persetujuan <span class="text-rose-500">*</span></Label>
                    <div class="grid grid-cols-2 gap-3">
                        <button
                            type="button"
                            @click="form.status = 'approved'"
                            class="flex items-center justify-center gap-2 p-3 rounded-xl border text-xs font-bold transition-all"
                            :class="form.status === 'approved' 
                                ? 'bg-emerald-500/10 border-emerald-500 text-emerald-700 dark:text-emerald-400 shadow-2xs' 
                                : 'border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/40'"
                        >
                            <IconCircleCheck class="size-4" />
                            Disetujui (Approved)
                        </button>

                        <button
                            type="button"
                            @click="form.status = 'rejected'"
                            class="flex items-center justify-center gap-2 p-3 rounded-xl border text-xs font-bold transition-all"
                            :class="form.status === 'rejected' 
                                ? 'bg-rose-500/10 border-rose-500 text-rose-700 dark:text-rose-400 shadow-2xs' 
                                : 'border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/40'"
                        >
                            <IconX class="size-4" />
                            Ditolak (Rejected)
                        </button>
                    </div>
                    <InputError :message="form.errors.status" />
                </div>

                <!-- Catatan Persetujuan -->
                <div class="space-y-1.5">
                    <Label for="approval_note" class="text-xs font-semibold">Catatan / Alasan Keputusan</Label>
                    <Textarea
                        id="approval_note"
                        v-model="form.note"
                        rows="3"
                        placeholder="Berikan alasan persetujuan atau catatan arahan untuk pemohon (contoh: Disetujui untuk diteruskan ke tim pengadaan umum)..."
                        class="text-sm bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-800"
                    />
                    <InputError :message="form.errors.note" />
                </div>

                <DialogFooter class="flex sm:justify-between items-center pt-2">
                    <Button
                        type="button"
                        variant="ghost"
                        @click="emit('update:open', false)"
                        class="text-xs font-semibold text-slate-600 dark:text-slate-400"
                    >
                        Batal
                    </Button>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                        :class="form.status === 'approved' 
                            ? 'bg-emerald-600 hover:bg-emerald-700 text-white' 
                            : 'bg-rose-600 hover:bg-rose-700 text-white'"
                        class="font-semibold text-xs px-5 h-10 shadow-sm transition-all"
                    >
                        <IconCheck class="size-4 mr-1.5" />
                        Simpan Keputusan
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
