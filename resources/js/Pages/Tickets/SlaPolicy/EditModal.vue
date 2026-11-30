<script setup>
import { computed, watch } from "vue";
import { useForm } from "@inertiajs/vue3";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "@/Components/ui/dialog";
import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";
import {
    IconClockHour4,
    IconCheck,
    IconX,
    IconAlertCircle,
} from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    policy: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(["update:open", "saved"]);

const form = useForm({
    name: "",
    description: "",
    priority: "medium",
    response_time: 60,
    resolution_time: 480,
    is_active: true,
});

watch(
    () => props.policy,
    (val) => {
        if (val) {
            form.name = val.name ?? "";
            form.description = val.description ?? "";
            form.priority = val.priority ?? "medium";
            form.response_time = val.response_time ?? 60;
            form.resolution_time = val.resolution_time ?? 480;
            form.is_active = val.is_active ?? true;
        }
    },
    { immediate: true },
);

const formatDuration = (minutes) => {
    if (!minutes || minutes <= 0) return "0 Menit";
    if (minutes < 60) return `${minutes} Menit`;
    const hours = Math.floor(minutes / 60);
    const rem = minutes % 60;
    if (hours >= 24 && rem === 0) {
        const days = Math.floor(hours / 24);
        return `${hours} Jam (${days} Hari Kerja)`;
    }
    return rem === 0 ? `${hours} Jam` : `${hours} Jam ${rem} Menit`;
};

const responsePresets = [
    { label: "15 Menit", value: 15 },
    { label: "30 Menit", value: 30 },
    { label: "1 Jam", value: 60 },
    { label: "2 Jam", value: 120 },
];

const resolutionPresets = [
    { label: "2 Jam", value: 120 },
    { label: "4 Jam", value: 240 },
    { label: "8 Jam (1 Hari)", value: 480 },
    { label: "24 Jam", value: 1440 },
    { label: "48 Jam (2 Hari)", value: 2880 },
];

const submit = () => {
    if (!props.policy) return;

    form.put(route("sla-policies.update", props.policy.id), {
        preserveScroll: true,
        onSuccess: () => {
            emit("update:open", false);
            emit("saved");
        },
    });
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-xl max-h-[90vh] overflow-y-auto">
            <DialogHeader>
                <div class="flex items-center gap-2 text-cyan-600 dark:text-cyan-400">
                    <IconClockHour4 class="size-6" />
                    <DialogTitle class="text-lg font-bold">
                        Ubah Kebijakan SLA
                    </DialogTitle>
                </div>
                <DialogDescription class="text-xs text-muted-foreground">
                    Perbarui batas waktu respon dan batas waktu penyelesaian tiket untuk prioritas
                    <span class="font-bold uppercase text-foreground">
                        {{ policy?.priority }}
                    </span>.
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="submit" class="space-y-5 py-2">
                <!-- Nama Kebijakan -->
                <div class="space-y-1.5">
                    <Label for="name" class="text-xs font-semibold">
                        Nama Kebijakan SLA <span class="text-rose-500">*</span>
                    </Label>
                    <Input
                        id="name"
                        v-model="form.name"
                        placeholder="Contoh: SLA Prioritas Tinggi (High)"
                        class="h-10 text-sm"
                        required
                    />
                    <p v-if="form.errors.name" class="text-xs text-rose-500">
                        {{ form.errors.name }}
                    </p>
                </div>

                <!-- 1. Target Response Time -->
                <div class="space-y-2 rounded-xl border border-border/80 bg-muted/30 p-3.5">
                    <div class="flex items-center justify-between">
                        <Label for="response_time" class="text-xs font-semibold flex items-center gap-1.5">
                            ⚡ Target Waktu Respon Awal (Menit)
                        </Label>
                        <span class="text-xs font-bold text-cyan-600 dark:text-cyan-400">
                            {{ formatDuration(form.response_time) }}
                        </span>
                    </div>

                    <Input
                        id="response_time"
                        type="number"
                        min="1"
                        v-model.number="form.response_time"
                        class="h-9 text-sm bg-background font-mono"
                        required
                    />

                    <!-- Presets -->
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <button
                            v-for="p in responsePresets"
                            :key="p.value"
                            type="button"
                            @click="form.response_time = p.value"
                            class="text-[11px] px-2.5 py-1 rounded-md border transition-all"
                            :class="
                                form.response_time === p.value
                                    ? 'bg-cyan-500 text-white border-cyan-500 font-semibold shadow-sm'
                                    : 'bg-background hover:bg-muted text-muted-foreground border-border'
                            "
                        >
                            {{ p.label }}
                        </button>
                    </div>
                </div>

                <!-- 2. Target Resolution Time -->
                <div class="space-y-2 rounded-xl border border-border/80 bg-muted/30 p-3.5">
                    <div class="flex items-center justify-between">
                        <Label for="resolution_time" class="text-xs font-semibold flex items-center gap-1.5">
                            ⏱️ Target Waktu Selesai / Resolusi (Menit)
                        </Label>
                        <span class="text-xs font-bold text-cyan-600 dark:text-cyan-400">
                            {{ formatDuration(form.resolution_time) }}
                        </span>
                    </div>

                    <Input
                        id="resolution_time"
                        type="number"
                        min="1"
                        v-model.number="form.resolution_time"
                        class="h-9 text-sm bg-background font-mono"
                        required
                    />

                    <!-- Presets -->
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        <button
                            v-for="p in resolutionPresets"
                            :key="p.value"
                            type="button"
                            @click="form.resolution_time = p.value"
                            class="text-[11px] px-2.5 py-1 rounded-md border transition-all"
                            :class="
                                form.resolution_time === p.value
                                    ? 'bg-cyan-500 text-white border-cyan-500 font-semibold shadow-sm'
                                    : 'bg-background hover:bg-muted text-muted-foreground border-border'
                            "
                        >
                            {{ p.label }}
                        </button>
                    </div>
                </div>

                <!-- Deskripsi / Panduan Operasional -->
                <div class="space-y-1.5">
                    <Label for="description" class="text-xs font-semibold">
                        Kriteria / Deskripsi Dampak SLA
                    </Label>
                    <Textarea
                        id="description"
                        v-model="form.description"
                        rows="3"
                        placeholder="Kriteria kendala atau permohonan yang masuk ke SLA ini..."
                        class="text-sm resize-none"
                    />
                </div>

                <!-- Status Aktif Toggle -->
                <div class="flex items-center justify-between rounded-lg border border-border p-3">
                    <div class="space-y-0.5">
                        <div class="text-xs font-semibold text-foreground">
                            Status Kebijakan
                        </div>
                        <div class="text-[11px] text-muted-foreground">
                            Jika dinonaktifkan, tiket baru tidak akan dikaitkan dengan SLA ini.
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input
                            type="checkbox"
                            v-model="form.is_active"
                            class="sr-only peer"
                        />
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-cyan-500"></div>
                    </label>
                </div>

                <DialogFooter class="pt-3 gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        @click="emit('update:open', false)"
                        :disabled="form.processing"
                        class="h-10 text-xs"
                    >
                        Batal
                    </Button>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                        class="h-10 text-xs bg-cyan-600 hover:bg-cyan-700 text-white gap-2"
                    >
                        <IconCheck class="size-4" />
                        {{ form.processing ? "Menyimpan..." : "Simpan Perubahan" }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
