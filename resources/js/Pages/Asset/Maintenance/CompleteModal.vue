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

import { IconCircleCheck } from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    maintenance: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const today = new Date().toISOString().split("T")[0];

const form = useForm({
    completion_date: today,
    cost: 0,
    condition: "good",
    action_taken: "",
});

watch(
    () => props.open,
    (isOpen) => {
        if (!isOpen) return;
        form.completion_date = today;
        form.cost = props.maintenance?.cost || 0;
        form.condition = "good";
        form.action_taken = "";
        form.clearErrors();
    },
);

const submit = () => {
    if (!props.maintenance?.id) return;

    form.patch(route("asset-maintenances.complete", props.maintenance.id), {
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
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                        <IconCircleCheck class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-base font-bold text-foreground">
                            Selesaikan Perawatan Aset
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            Konfirmasi penyelesaian perbaikan. Aset akan otomatis siap digunakan kembali.
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <!-- Info Box Ringkas -->
            <div v-if="maintenance" class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3 border border-slate-200/80 dark:border-slate-800 text-xs space-y-1">
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Aset:</span>
                    <span class="font-bold text-foreground">
                        {{ maintenance.asset?.asset_code }} - {{ maintenance.asset?.name }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Kendala:</span>
                    <span class="font-semibold text-foreground">
                        {{ maintenance.title }}
                    </span>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-4 pt-1">
                <!-- Tanggal Selesai & Biaya Realisasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <Label for="comp_date" class="text-xs font-semibold">
                            Tanggal Selesai <span class="text-red-500">*</span>
                        </Label>

                        <Input
                            id="comp_date"
                            v-model="form.completion_date"
                            type="date"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.completion_date" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="comp_cost" class="text-xs font-semibold">
                            Biaya Akhir / Realisasi (Rp)
                        </Label>

                        <Input
                            id="comp_cost"
                            v-model.number="form.cost"
                            type="number"
                            min="0"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.cost" />
                    </div>
                </div>

                <!-- Kondisi Akhir Aset -->
                <div class="space-y-1.5">
                    <Label for="comp_cond" class="text-xs font-semibold">
                        Kondisi Akhir Perangkat <span class="text-red-500">*</span>
                    </Label>

                    <select
                        id="comp_cond"
                        v-model="form.condition"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 disabled:cursor-not-allowed disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        <option value="good">🟢 Baik / Siap Pakai (Normal 100%)</option>
                        <option value="fair">🟡 Cukup (Bisa beroperasi dengan catatan)</option>
                    </select>

                    <InputError :message="form.errors.condition" />
                </div>

                <!-- Catatan Tindakan Perbaikan -->
                <div class="space-y-1.5">
                    <Label for="comp_action" class="text-xs font-semibold">
                        Tindakan Perbaikan yang Dilakukan
                        <span class="text-muted-foreground font-normal">(Opsional)</span>
                    </Label>

                    <Textarea
                        id="comp_action"
                        v-model="form.action_taken"
                        placeholder="Contoh: Modul keyboard baru telah dipasang, pasta prosesor diganti, dan lolos uji stress test..."
                        rows="3"
                        class="text-sm resize-none"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.action_taken" />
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
                        {{ form.processing ? "Menyimpan..." : "Selesaikan Servis" }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
