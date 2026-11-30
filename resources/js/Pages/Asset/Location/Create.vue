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

import { IconMapPin } from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },

    mode: {
        type: String,
        default: "create",
    },

    location: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const form = useForm({
    code: "",
    location_name: "",
    building: "",
    floor: "",
    room: "",
    description: "",
});

/*
|--------------------------------------------------------------------------
| Watch Location
|--------------------------------------------------------------------------
*/

watch(
    [() => props.location, () => props.mode, () => props.open],
    ([location, mode, open]) => {
        if (!open) return;

        form.clearErrors();

        if (mode === "edit" && location) {
            form.code = location.code ?? "";
            form.location_name = location.location_name ?? "";
            form.building = location.building ?? "";
            form.floor = location.floor ?? "";
            form.room = location.room ?? "";
            form.description = location.description ?? "";
        } else {
            form.reset();
            form.clearErrors();
        }
    },
    {
        immediate: true,
    },
);

/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

const submit = () => {
    if (props.mode === "create") {
        form.post(route("locations.store"), {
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

        return;
    }

    form.put(route("locations.update", props.location.id), {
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
                        <IconMapPin class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-base font-bold text-foreground">
                            {{
                                props.mode === "create"
                                    ? "Tambah Lokasi Aset"
                                    : "Edit Lokasi Aset"
                            }}
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            {{
                                props.mode === "create"
                                    ? "Lengkapi detail lokasi penempatan fisik aset (gedung, lantai, ruangan)."
                                    : "Perbarui informasi penempatan lokasi aset sesuai kebutuhan."
                            }}
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <form @submit.prevent="submit" class="space-y-4 pt-2">
                <!-- Kode & Nama Lokasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <Label for="loc_code" class="text-xs font-semibold">Kode Lokasi <span class="text-red-500">*</span></Label>

                        <Input
                            id="loc_code"
                            v-model="form.code"
                            placeholder="Contoh: LOC-HO-01"
                            maxlength="20"
                            class="font-mono uppercase text-sm"
                            @input="form.code = form.code.toUpperCase()"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.code" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="location_name" class="text-xs font-semibold">Nama Lokasi <span class="text-red-500">*</span></Label>

                        <Input
                            id="location_name"
                            v-model="form.location_name"
                            placeholder="Contoh: Gudang IT Pusat"
                            maxlength="100"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.location_name" />
                    </div>
                </div>

                <!-- Gedung, Lantai, Ruangan -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="space-y-1.5">
                        <Label for="building" class="text-xs font-semibold">
                            Gedung
                            <span class="text-muted-foreground font-normal">(Opsional)</span>
                        </Label>

                        <Input
                            id="building"
                            v-model="form.building"
                            placeholder="Contoh: Gedung A"
                            maxlength="100"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.building" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="floor" class="text-xs font-semibold">
                            Lantai
                            <span class="text-muted-foreground font-normal">(Opsional)</span>
                        </Label>

                        <Input
                            id="floor"
                            v-model="form.floor"
                            placeholder="Contoh: Lantai 2"
                            maxlength="50"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.floor" />
                    </div>

                    <div class="space-y-1.5">
                        <Label for="room" class="text-xs font-semibold">
                            Ruangan
                            <span class="text-muted-foreground font-normal">(Opsional)</span>
                        </Label>

                        <Input
                            id="room"
                            v-model="form.room"
                            placeholder="Contoh: Ruang IT"
                            maxlength="50"
                            class="text-sm"
                            :disabled="form.processing"
                        />

                        <InputError :message="form.errors.room" />
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="space-y-1.5">
                    <Label for="loc_desc" class="text-xs font-semibold">
                        Deskripsi
                        <span class="text-muted-foreground font-normal">(Opsional)</span>
                    </Label>

                    <Textarea
                        id="loc_desc"
                        v-model="form.description"
                        placeholder="Masukkan keterangan akses gedung atau instruksi lokasi..."
                        rows="3"
                        class="text-sm resize-none"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.description" />
                </div>

                <!-- Action -->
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
                        {{
                            form.processing
                                ? "Menyimpan..."
                                : props.mode === "create"
                                  ? "Simpan Lokasi"
                                  : "Perbarui Lokasi"
                        }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>