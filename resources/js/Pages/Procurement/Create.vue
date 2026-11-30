<script setup>
import { watch, computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

import { flashMessage } from "@/lib/utils";
import InputError from "@/Components/InputError.vue";

import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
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
    IconTruckDelivery,
    IconTicket,
    IconCheck,
    IconFileDescription,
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
    tickets: {
        type: Array,
        default: () => [],
    },
    initialTicketId: {
        type: String,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const isEdit = computed(() => !!props.procurement?.id);

const form = useForm({
    title: "",
    ticket_id: "",
    description: "",
});

watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) {
            form.reset();
            form.clearErrors();
            return;
        }

        if (props.procurement) {
            form.title = props.procurement.title || "";
            form.ticket_id = props.procurement.ticket?.id || props.procurement.ticket_id || "";
            form.description = props.procurement.description || "";
        } else {
            form.reset();
            if (props.initialTicketId) {
                form.ticket_id = props.initialTicketId;
            }
        }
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
    if (isEdit.value) {
        form.put(route("procurement-requests.update", props.procurement.id), {
            preserveScroll: true,
            onSuccess: (page) => {
                handleToast(page);
                form.reset();
                emit("update:open", false);
            },
        });
    } else {
        form.post(route("procurement-requests.store"), {
            preserveScroll: true,
            onSuccess: (page) => {
                handleToast(page);
                form.reset();
                emit("update:open", false);
            },
        });
    }
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-[580px]">
            <DialogHeader>
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                        <IconTruckDelivery class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-lg font-bold text-slate-900 dark:text-white">
                            {{ isEdit ? "Ubah Permintaan Pengadaan" : "Pengajuan Permintaan Pengadaan Aset" }}
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground">
                            Ajukan kebutuhan perangkat baru, penggantian aset rusak dari tiket, atau penambahan unit divisi.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <form @submit.prevent="submit" class="space-y-4 pt-2">
                <!-- 1. Judul Pengajuan -->
                <div class="space-y-1.5">
                    <Label for="title" class="text-xs font-semibold">Judul Permintaan <span class="text-rose-500">*</span></Label>
                    <Input
                        id="title"
                        v-model="form.title"
                        placeholder="Contoh: Pengadaan Penggantian Laptop Staf Akuntansi (Rusak Total)"
                        class="h-10 text-sm bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-800"
                        required
                    />
                    <InputError :message="form.errors.title" />
                </div>

                <!-- 2. Tiket Terkait (Opsional) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <Label for="ticket_id" class="text-xs font-semibold">Tiket Helpdesk Terkait (Opsional)</Label>
                        <span class="text-[11px] text-muted-foreground">Kosongkan jika pengajuan mandiri divisi</span>
                    </div>
                    <div class="relative">
                        <select
                            id="ticket_id"
                            v-model="form.ticket_id"
                            class="flex h-10 w-full rounded-md border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-3 py-2 text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500"
                        >
                            <option value="">-- Tanpa Tiket (Pengajuan Umum / Kebutuhan Divisi) --</option>
                            <option v-for="t in tickets" :key="t.id" :value="t.id">
                                [{{ t.ticket_number }}] {{ t.title }}
                            </option>
                        </select>
                    </div>
                    <InputError :message="form.errors.ticket_id" />
                </div>

                <!-- 3. Deskripsi Spesifikasi Kebutuhan -->
                <div class="space-y-1.5">
                    <Label for="description" class="text-xs font-semibold">Deskripsi Kebutuhan & Spesifikasi</Label>
                    <Textarea
                        id="description"
                        v-model="form.description"
                        rows="4"
                        placeholder="Rincikan alasan kebutuhan barang, jumlah unit estimasi, dan spesifikasi yang diharapkan (contoh: Dibutuhkan 1 unit laptop pengganti spesifikasi Core i5/16GB/512GB SSD karena laptop lama terbakar dan tidak bisa diperbaiki)..."
                        class="text-sm bg-white dark:bg-slate-950 border-slate-200 dark:border-slate-800 leading-relaxed"
                    />
                    <InputError :message="form.errors.description" />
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
                        class="bg-cyan-500 hover:bg-cyan-600 text-white font-semibold text-xs px-5 h-10 shadow-sm transition-all"
                    >
                        <IconCheck class="size-4 mr-1.5" />
                        {{ isEdit ? "Simpan Perubahan" : "Kirim Pengajuan" }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
