<script setup>
import { watch } from "vue";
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
} from "@/Components/ui/dialog";

import { IconTool } from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    allAssets: {
        type: Array,
        default: () => [],
    },
    tickets: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update:open"]);

const today = new Date().toISOString().split("T")[0];

const form = useForm({
    asset_id: "",
    ticket_id: "",
    maintenance_type: "corrective",
    title: "",
    description: "",
    vendor_name: "Internal IT",
    cost: 0,
    start_date: today,
    completion_date: "",
});

watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) return;
        form.reset();
        form.start_date = today;
        form.vendor_name = "Internal IT";
        form.maintenance_type = "corrective";
        form.cost = 0;
        form.clearErrors();
    },
);

const submit = () => {
    form.post(route("asset-maintenances.store"), {
        preserveScroll: true,
        onSuccess: (page) => {
            const flash = flashMessage(page);
            if (flash) {
                toast[flash.type ?? "success"](flash.message);
            }
            form.reset();
            emit("update:open", false);
        },
    });
};
</script>

<template>
    <Dialog :open="props.open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <div class="flex items-center gap-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                        <IconTool class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-base font-bold text-foreground">
                            Catat Perawatan / Servis Aset
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            Dokumentasikan pemeliharaan rutin, perbaikan kerusakan, atau upgrade perangkat IT.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <form @submit.prevent="submit" class="space-y-4 pt-2">
                <!-- Pilih Aset -->
                <div class="space-y-1.5">
                    <Label for="mnt_asset" class="text-xs font-semibold">
                        Pilih Aset yang Diservis <span class="text-red-500">*</span>
                    </Label>

                    <select
                        id="mnt_asset"
                        v-model="form.asset_id"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        <option value="" disabled>-- Pilih Perangkat Aset --</option>
                        <option
                            v-for="asset in allAssets"
                            :key="asset.id"
                            :value="asset.id"
                        >
                            [{{ asset.asset_code }}] {{ asset.name }} (Status: {{ asset.status }})
                        </option>
                    </select>

                    <InputError :message="form.errors.asset_id" />
                </div>

                <!-- Jenis Perawatan & Hubungan Tiket -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <Label for="mnt_type" class="text-xs font-semibold">
                            Jenis Perawatan <span class="text-red-500">*</span>
                        </Label>

                        <select
                            id="mnt_type"
                            v-model="form.maintenance_type"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                            :disabled="form.processing"
                        >
                            <option value="corrective">🔴 Korektif (Perbaikan Kerusakan)</option>
                            <option value="preventive">🔵 Preventif (Perawatan Rutin IT)</option>
                            <option value="upgrade">🟣 Upgrade (Peningkatan Spesifikasi)</option>
                        </select>

                        <InputError :message="form.errors.maintenance_type" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="mnt_ticket" class="text-xs font-semibold">
                            Tautan Tiket Helpdesk
                            <span class="text-muted-foreground font-normal">(Opsional)</span>
                        </Label>

                        <select
                            id="mnt_ticket"
                            v-model="form.ticket_id"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                            :disabled="form.processing"
                        >
                            <option value="">-- Tanpa Tiket (Internal IT) --</option>
                            <option
                                v-for="t in tickets"
                                :key="t.id"
                                :value="t.id"
                            >
                                #{{ t.ticket_number }} - {{ t.title }}
                            </option>
                        </select>

                        <InputError :message="form.errors.ticket_id" />
                    </div>
                </div>

                <!-- Judul Aktivitas -->
                <div class="space-y-1.5">
                    <Label for="mnt_title" class="text-xs font-semibold">
                        Judul Kendala / Aktivitas Servis <span class="text-red-500">*</span>
                    </Label>

                    <Input
                        id="mnt_title"
                        v-model="form.title"
                        placeholder="Contoh: Ganti Keyboard & Thermal Paste, Upgrade RAM ke 16GB"
                        class="text-sm"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.title" />
                </div>

                <!-- Vendor & Biaya -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <Label for="mnt_vendor" class="text-xs font-semibold">
                            Teknisi / Vendor Pelaksana
                        </Label>

                        <Input
                            id="mnt_vendor"
                            v-model="form.vendor_name"
                            placeholder="Contoh: Internal IT / Service Center Dell"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.vendor_name" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="mnt_cost" class="text-xs font-semibold">
                            Biaya Servis (Rp)
                        </Label>

                        <Input
                            id="mnt_cost"
                            v-model.number="form.cost"
                            type="number"
                            min="0"
                            placeholder="0 jika ditangani internal"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.cost" />
                    </div>
                </div>

                <!-- Tanggal Mulai & Tanggal Selesai (Opsional) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <Label for="mnt_start" class="text-xs font-semibold">
                            Tanggal Mulai Servis <span class="text-red-500">*</span>
                        </Label>

                        <Input
                            id="mnt_start"
                            v-model="form.start_date"
                            type="date"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.start_date" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="mnt_comp" class="text-xs font-semibold">
                            Tanggal Selesai
                            <span class="text-muted-foreground font-normal">(Kosongkan jika proses)</span>
                        </Label>

                        <Input
                            id="mnt_comp"
                            v-model="form.completion_date"
                            type="date"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.completion_date" />
                    </div>
                </div>

                <!-- Rincian Kerusakan & Tindakan -->
                <div class="space-y-1.5">
                    <Label for="mnt_desc" class="text-xs font-semibold">
                        Rincian Tindakan / Catatan Kerusakan
                        <span class="text-muted-foreground font-normal">(Opsional)</span>
                    </Label>

                    <Textarea
                        id="mnt_desc"
                        v-model="form.description"
                        placeholder="Tuliskan komponen yang diganti, nomor resi klaim garansi, atau instruksi pemeliharaan..."
                        rows="3"
                        class="text-sm resize-none"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.description" />
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-2 border-t pt-4">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        @click="emit('update:open', false)"
                    >
                        Batal
                    </Button>

                    <Button
                        type="submit"
                        variant="cyan"
                        :disabled="form.processing || !form.asset_id || !form.title"
                    >
                        {{ form.processing ? "Menyimpan..." : "Simpan Log Perawatan" }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
