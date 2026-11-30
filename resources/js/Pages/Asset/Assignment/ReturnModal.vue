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

import { IconArrowBackUp } from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    assignment: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const today = new Date().toISOString().split("T")[0];

const form = useForm({
    returned_at: today,
    condition: "good",
    notes: "",
});

watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) return;
        form.returned_at = today;
        form.condition = "good";
        form.notes = "";
        form.clearErrors();
    },
);

const submit = () => {
    if (!props.assignment?.id) return;

    form.patch(route("asset-assignments.return", props.assignment.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            const flash = flashMessage(page);
            if (flash) {
                toast[flash.type ?? "success"](flash.message);
            }
            emit("update:open", false);
        },
    });
};
</script>

<template>
    <Dialog :open="props.open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-lg">
            <DialogHeader>
                <div class="flex items-center gap-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                        <IconArrowBackUp class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-base font-bold text-foreground">
                            Pengembalian Aset ke Gudang IT
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            Catat penarikan atau pengembalian aset dari karyawan pemegang.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <!-- Info Box Ringkas -->
            <div v-if="assignment" class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3 border border-slate-200/80 dark:border-slate-800 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Perangkat:</span>
                    <span class="font-bold text-foreground">
                        {{ assignment.asset?.asset_code }} - {{ assignment.asset?.name }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Karyawan:</span>
                    <span class="font-semibold text-foreground">
                        {{ assignment.employee?.name }}
                    </span>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4 pt-1">
                <!-- Tanggal Pengembalian -->
                <div class="space-y-1.5">
                    <Label for="ret_date" class="text-xs font-semibold">
                        Tanggal Pengembalian <span class="text-red-500">*</span>
                    </Label>

                    <Input
                        id="ret_date"
                        v-model="form.returned_at"
                        type="date"
                        class="text-sm"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.returned_at" />
                </div>

                <!-- Kondisi Fisik Saat Dikembalikan -->
                <div class="space-y-1.5">
                    <Label for="ret_cond" class="text-xs font-semibold">
                        Kondisi Fisik Saat Dikembalikan <span class="text-red-500">*</span>
                    </Label>

                    <select
                        id="ret_cond"
                        v-model="form.condition"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        <option value="good">🟢 Baik / Normal (Langsung siap pakai di gudang)</option>
                        <option value="fair">🟡 Cukup / Wajar (Ada lecet pemakaian)</option>
                        <option value="damaged">🔴 Rusak (Perlu masuk perawatan / servis)</option>
                    </select>

                    <p class="text-[11px] text-muted-foreground">
                        Jika memilih "Rusak", status perangkat otomatis diarahkan ke <strong>Maintenance</strong>.
                    </p>

                    <InputError :message="form.errors.condition" />
                </div>

                <!-- Catatan Pengembalian -->
                <div class="space-y-1.5">
                    <Label for="ret_notes" class="text-xs font-semibold">
                        Catatan Pengembalian
                        <span class="text-muted-foreground font-normal">(Opsional)</span>
                    </Label>

                    <Textarea
                        id="ret_notes"
                        v-model="form.notes"
                        placeholder="Contoh: Dikembalikan lengkap bersama charger karena karyawan mutasi divisi..."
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
                        :disabled="form.processing"
                    >
                        {{ form.processing ? "Menyimpan..." : "Konfirmasi Pengembalian" }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
