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

import { IconCategory } from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },

    mode: {
        type: String,
        default: "create",
    },

    category: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const form = useForm({
    code: "",
    name: "",
    description: "",
});

/*
|--------------------------------------------------------------------------
| Watch Category
|--------------------------------------------------------------------------
*/

watch(
    [() => props.category, () => props.mode, () => props.open],
    ([category, mode, open]) => {
        if (!open) return;

        form.clearErrors();

        if (mode === "edit" && category) {
            form.code = category.code ?? "";
            form.name = category.name ?? "";
            form.description = category.description ?? "";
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
        form.post(route("asset-categories.store"), {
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

    form.put(route("asset-categories.update", props.category.id), {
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
                        <IconCategory class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-base font-bold text-foreground">
                            {{
                                props.mode === "create"
                                    ? "Tambah Kategori Aset"
                                    : "Edit Kategori Aset"
                            }}
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            {{
                                props.mode === "create"
                                    ? "Lengkapi informasi kategori untuk mengelompokkan aset IT perusahaan."
                                    : "Perbarui informasi kategori aset sesuai kebutuhan."
                            }}
                        </DialogDescription>
                    </div>
                </div>
            </DialogHeader>

            <form @submit.prevent="submit" class="space-y-4 pt-2">
                <!-- Kode Kategori -->
                <div class="space-y-1.5">
                    <Label for="code" class="text-xs font-semibold">Kode Kategori <span class="text-red-500">*</span></Label>

                    <Input
                        id="code"
                        v-model="form.code"
                        placeholder="Contoh: LAPTOP, SERVER, SWITCH"
                        maxlength="20"
                        class="font-mono uppercase text-sm"
                        @input="form.code = form.code.toUpperCase()"
                        :disabled="form.processing"
                    />

                    <p class="text-[11px] text-muted-foreground">
                        Gunakan kode singkat unik tanpa spasi untuk identifikasi aset.
                    </p>

                    <InputError :message="form.errors.code" />
                </div>

                <!-- Nama Kategori -->
                <div class="space-y-1.5">
                    <Label for="name" class="text-xs font-semibold">Nama Kategori <span class="text-red-500">*</span></Label>

                    <Input
                        id="name"
                        v-model="form.name"
                        placeholder="Contoh: Laptop & Komputer Jinjing"
                        maxlength="100"
                        class="text-sm"
                        :disabled="form.processing"
                    />

                    <InputError :message="form.errors.name" />
                </div>

                <!-- Deskripsi -->
                <div class="space-y-1.5">
                    <Label for="description" class="text-xs font-semibold">
                        Deskripsi
                        <span class="text-muted-foreground font-normal"> (Opsional) </span>
                    </Label>

                    <Textarea
                        id="description"
                        v-model="form.description"
                        placeholder="Tuliskan keterangan lingkup aset yang termasuk dalam kategori ini..."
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
                                  ? "Simpan Kategori"
                                  : "Perbarui Kategori"
                        }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>