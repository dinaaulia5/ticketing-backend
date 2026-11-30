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

import { IconUserPlus, IconDevices } from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    availableAssets: {
        type: Array,
        default: () => [],
    },
    employees: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update:open"]);

const today = new Date().toISOString().split("T")[0];

const form = useForm({
    asset_id: "",
    employee_id: "",
    assigned_at: today,
    notes: "",
});

watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) return;
        form.reset();
        form.assigned_at = today;
        form.clearErrors();
    },
);

const submit = () => {
    form.post(route("asset-assignments.store"), {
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
        <DialogContent class="sm:max-w-xl">
            <DialogHeader>
                <div class="flex items-center gap-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                        <IconUserPlus class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-base font-bold text-foreground">
                            Serah Terima Aset ke Karyawan
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            Pilih perangkat IT yang siap digunakan di gudang dan tentukan karyawan penerima.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <form @submit.prevent="submit" class="space-y-4 pt-2">
                <!-- Pilih Aset Available -->
                <div class="space-y-1.5">
                    <Label for="assign_asset" class="text-xs font-semibold">
                        Pilih Aset Tersedia (Ready Stock) <span class="text-red-500">*</span>
                    </Label>

                    <select
                        id="assign_asset"
                        v-model="form.asset_id"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        <option value="" disabled>-- Pilih Perangkat IT --</option>
                        <option
                            v-for="item in availableAssets"
                            :key="item.id"
                            :value="item.id"
                        >
                            [{{ item.asset_code }}] {{ item.name }} - {{ item.brand || "" }} {{ item.model || "" }}
                        </option>
                    </select>

                    <p v-if="availableAssets.length === 0" class="text-[11px] text-amber-500 font-medium">
                        ⚠️ Tidak ada aset yang berstatus "Available" (Tersedia di Gudang).
                    </p>

                    <InputError :message="form.errors.asset_id" />
                </div>

                <!-- Pilih Karyawan Penerima -->
                <div class="space-y-1.5">
                    <Label for="assign_employee" class="text-xs font-semibold">
                        Karyawan Penerima Aset <span class="text-red-500">*</span>
                    </Label>

                    <select
                        id="assign_employee"
                        v-model="form.employee_id"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        <option value="" disabled>-- Pilih Karyawan --</option>
                        <option
                            v-for="emp in employees"
                            :key="emp.id"
                            :value="emp.id"
                        >
                            {{ emp.name }} (NUP: {{ emp.nup || "-" }}) - {{ emp.division || "Umum" }}
                        </option>
                    </select>

                    <InputError :message="form.errors.employee_id" />
                </div>

                <!-- Tanggal Penyerahan -->
                <div class="space-y-1.5">
                    <Label for="assigned_at" class="text-xs font-semibold">
                        Tanggal Penyerahan / Serah Terima <span class="text-red-500">*</span>
                    </Label>

                    <Input
                        id="assigned_at"
                        v-model="form.assigned_at"
                        type="date"
                        class="text-sm"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.assigned_at" />
                </div>

                <!-- Catatan / Kondisi Awal -->
                <div class="space-y-1.5">
                    <Label for="assign_notes" class="text-xs font-semibold">
                        Catatan & Kondisi Awal
                        <span class="text-muted-foreground font-normal">(Opsional)</span>
                    </Label>

                    <Textarea
                        id="assign_notes"
                        v-model="form.notes"
                        placeholder="Contoh: Diserahkan lengkap dengan tas laptop, charger original, dan mouse wireless..."
                        rows="3"
                        class="text-sm resize-none"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.notes" />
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
                        :disabled="form.processing || !form.asset_id || !form.employee_id"
                    >
                        {{ form.processing ? "Menyimpan..." : "Serahkan Aset" }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
