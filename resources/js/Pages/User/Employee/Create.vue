<script setup>
import { watch } from "vue";
import { useForm } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

import { flashMessage } from "@/lib/utils";
import InputError from "@/Components/InputError.vue";

import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from "@/Components/ui/dialog";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    mode: {
        type: String,
        default: "create",
    },
    employee: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open"]);

const form = useForm({
    name: "",
    auth_id: "",
    nup: "",
    division: "",
    position: "",
    departement_code: "",
    employee_status: "active",
});

watch(
    [() => props.employee, () => props.mode, () => props.open],
    ([emp, mode, open]) => {
        if (!open) return;

        form.clearErrors();

        if (mode === "edit" && emp) {
            form.name = emp.name ?? "";
            form.auth_id = emp.auth_id ?? "";
            form.nup = emp.nup ?? "";
            form.division = emp.division ?? "";
            form.position = emp.position ?? "";
            form.departement_code = emp.departement_code ?? "";
            form.employee_status = emp.employee_status ?? "active";
        } else {
            form.reset();
            form.employee_status = "active";
            form.clearErrors();
        }
    },
    { immediate: true },
);

const submit = () => {
    if (props.mode === "create") {
        form.post(route("employees.store"), {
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

    form.put(route("employees.update", props.employee.id), {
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
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle class="text-base font-semibold">
                    {{ mode === "create" ? "Tambah Data Karyawan" : "Edit Data Karyawan" }}
                </DialogTitle>
                <DialogDescription class="text-xs text-muted-foreground">
                    {{ mode === "create"
                        ? "Lengkapi informasi karyawan di bawah ini untuk didaftarkan ke sistem."
                        : "Perbarui informasi detail data karyawan terpilih." }}
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="submit" class="flex flex-col gap-y-3.5 pt-2">
                <!-- Nama Lengkap -->
                <div class="space-y-1">
                    <Label for="emp_name" class="text-xs font-medium">Nama Lengkap</Label>
                    <Input
                        id="emp_name"
                        v-model="form.name"
                        type="text"
                        placeholder="Contoh: Dina Nur Auliana"
                        class="h-9 text-xs"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <!-- NUP -->
                    <div class="space-y-1">
                        <Label for="nup" class="text-xs font-medium">NUP (No. Induk Pegawai)</Label>
                        <Input
                            id="nup"
                            v-model="form.nup"
                            type="number"
                            placeholder="51017"
                            class="h-9 text-xs"
                        />
                        <InputError :message="form.errors.nup" />
                    </div>

                    <!-- Auth ID -->
                    <div class="space-y-1">
                        <Label for="auth_id" class="text-xs font-medium">Auth ID</Label>
                        <Input
                            id="auth_id"
                            v-model="form.auth_id"
                            type="number"
                            placeholder="100"
                            class="h-9 text-xs"
                        />
                        <InputError :message="form.errors.auth_id" />
                    </div>
                </div>

                <!-- Divisi -->
                <div class="space-y-1">
                    <Label for="division" class="text-xs font-medium">Divisi</Label>
                    <Input
                        id="division"
                        v-model="form.division"
                        type="text"
                        placeholder="Human Capital dan Teknologi Informasi"
                        class="h-9 text-xs"
                    />
                    <InputError :message="form.errors.division" />
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <!-- Jabatan / Position -->
                    <div class="space-y-1">
                        <Label for="position" class="text-xs font-medium">Jabatan</Label>
                        <Input
                            id="position"
                            v-model="form.position"
                            type="text"
                            placeholder="Staf IT / Teknisi"
                            class="h-9 text-xs"
                        />
                        <InputError :message="form.errors.position" />
                    </div>

                    <!-- Departement Code -->
                    <div class="space-y-1">
                        <Label for="dept_code" class="text-xs font-medium">Kode Departemen</Label>
                        <Input
                            id="dept_code"
                            v-model="form.departement_code"
                            type="text"
                            placeholder="HCTI"
                            class="h-9 text-xs"
                        />
                        <InputError :message="form.errors.departement_code" />
                    </div>
                </div>

                <!-- Status Karyawan -->
                <div class="space-y-1">
                    <Label for="emp_status" class="text-xs font-medium">Status Karyawan</Label>
                    <select
                        id="emp_status"
                        v-model="form.employee_status"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-xs shadow-xs transition-colors focus-visible:outline-hidden focus-visible:ring-1 focus-visible:ring-ring dark:bg-background"
                    >
                        <option value="active">Active (Aktif)</option>
                        <option value="deactive">Deactive (Nonaktif)</option>
                        <option value="suspend">Suspend (Ditangguhkan)</option>
                    </select>
                    <InputError :message="form.errors.employee_status" />
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-4 flex justify-end gap-2 border-t pt-3">
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="emit('update:open', false)"
                    >
                        Batal
                    </Button>
                    <Button
                        type="submit"
                        variant="cyan"
                        size="sm"
                        :disabled="form.processing"
                    >
                        {{ form.processing ? "Menyimpan..." : mode === "create" ? "Simpan Karyawan" : "Simpan Perubahan" }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
