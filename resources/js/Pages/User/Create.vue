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
    user: {
        type: Object,
        default: null,
    },
    roles: {
        type: Array,
        default: () => [],
    },
    employees: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update:open"]);

const form = useForm({
    name: "",
    email: "",
    password: "",
    employee_id: "",
    roles: [],
});

watch(
    [() => props.user, () => props.mode, () => props.open],
    ([user, mode, open]) => {
        if (!open) return;

        form.clearErrors();

        if (mode === "edit" && user) {
            form.name = user.name ?? "";
            form.email = user.email ?? "";
            form.password = "";
            form.employee_id = user.employee_id ?? "";
            form.roles = user.roles ? user.roles.map((r) => r.name) : [];
        } else {
            form.reset();
            form.clearErrors();
        }
    },
    { immediate: true },
);

const submit = () => {
    if (props.mode === "create") {
        form.post(route("users.store"), {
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

    form.put(route("users.update", props.user.id), {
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
                    {{ mode === "create" ? "Tambah Pengguna Baru" : "Edit Data Pengguna" }}
                </DialogTitle>
                <DialogDescription class="text-xs text-muted-foreground">
                    {{ mode === "create"
                        ? "Isi formulir di bawah ini untuk membuat akun pengguna baru."
                        : "Perbarui informasi akun pengguna yang dipilih." }}
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="submit" class="flex flex-col gap-y-4 pt-2">
                <!-- Nama -->
                <div class="space-y-1.5">
                    <Label for="name" class="text-xs font-medium">Nama Lengkap</Label>
                    <Input
                        id="name"
                        v-model="form.name"
                        type="text"
                        placeholder="Contoh: Dina Nur Auliana"
                        class="h-9 text-xs"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <!-- Email -->
                <div class="space-y-1.5">
                    <Label for="email" class="text-xs font-medium">Alamat Email</Label>
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        placeholder="email@example.com"
                        class="h-9 text-xs"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <Label for="password" class="text-xs font-medium">
                        Password
                        <span v-if="mode === 'edit'" class="text-[11px] text-muted-foreground">
                            (Kosongkan jika tidak ingin mengubah)
                        </span>
                    </Label>
                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        class="h-9 text-xs"
                    />
                    <InputError :message="form.errors.password" />
                </div>

                <!-- Hubungkan ke Karyawan -->
                <div class="space-y-1.5">
                    <Label for="employee_id" class="text-xs font-medium">Karyawan Terkait (Opsional)</Label>
                    <select
                        id="employee_id"
                        v-model="form.employee_id"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-xs shadow-xs transition-colors focus-visible:outline-hidden focus-visible:ring-1 focus-visible:ring-ring dark:bg-background"
                    >
                        <option value="">-- Tidak Terhubung ke Karyawan --</option>
                        <option
                            v-for="emp in employees"
                            :key="emp.id"
                            :value="emp.id"
                        >
                            {{ emp.name }} (NUP: {{ emp.nup }})
                        </option>
                    </select>
                    <InputError :message="form.errors.employee_id" />
                </div>

                <!-- Peran / Roles -->
                <div class="space-y-1.5">
                    <Label class="text-xs font-medium">Peran / Role</Label>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <label
                            v-for="role in roles"
                            :key="role.id"
                            class="flex cursor-pointer items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-1 text-xs transition-colors hover:bg-slate-50 dark:border-border dark:hover:bg-muted"
                            :class="form.roles.includes(role.name) ? 'border-cyan-500 bg-cyan-50 font-medium text-cyan-700 dark:border-cyan-600 dark:bg-cyan-950/40 dark:text-cyan-300' : ''"
                        >
                            <input
                                type="checkbox"
                                :value="role.name"
                                v-model="form.roles"
                                class="rounded border-slate-300 text-cyan-600 focus:ring-cyan-500"
                            />
                            <span>{{ role.name }}</span>
                        </label>
                    </div>
                    <InputError :message="form.errors.roles" />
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
                        {{ form.processing ? "Menyimpan..." : mode === "create" ? "Simpan Pengguna" : "Simpan Perubahan" }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
