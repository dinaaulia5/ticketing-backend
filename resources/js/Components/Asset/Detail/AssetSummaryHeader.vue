<script setup>
import { ref, computed } from "vue";
import { Button } from "@/Components/ui/button";
import {
    IconDevices,
    IconPencil,
    IconCopy,
    IconCheck,
    IconMapPin,
    IconTag,
} from "@tabler/icons-vue";
import { toast } from "vue-sonner";

const props = defineProps({
    asset: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(["edit"]);

const copied = ref(false);

const copyCode = async () => {
    if (!props.asset?.asset_code) return;
    try {
        await navigator.clipboard.writeText(props.asset.asset_code);
        copied.value = true;
        toast.success(`Kode aset ${props.asset.asset_code} berhasil disalin!`);
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch {
        toast.error("Gagal menyalin kode aset.");
    }
};

const statusMeta = computed(() => {
    const s = props.asset?.status;
    switch (s) {
        case "available":
            return {
                label: "Tersedia di Gudang (In Stock)",
                class: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800",
                dot: "bg-emerald-500",
            };
        case "assigned":
            return {
                label: "Sedang Digunakan (In Use)",
                class: "bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-950/40 dark:text-cyan-300 dark:border-cyan-800",
                dot: "bg-cyan-500",
            };
        case "maintenance":
            return {
                label: "Dalam Servis / Perbaikan",
                class: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800",
                dot: "bg-amber-500",
            };
        case "procurement":
            return {
                label: "Tahap Pengadaan (Procurement)",
                class: "bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/40 dark:text-purple-300 dark:border-purple-800",
                dot: "bg-purple-500",
            };
        default:
            return {
                label: "Afkir / Dihapus Buku (Retired)",
                class: "bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300",
                dot: "bg-slate-400",
            };
    }
});

const conditionMeta = computed(() => {
    const c = props.asset?.condition;
    switch (c) {
        case "good":
            return {
                label: "Kondisi Baik",
                class: "bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800",
            };
        case "fair":
            return {
                label: "Kondisi Cukup",
                class: "bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800",
            };
        default:
            return {
                label: "Kondisi Rusak",
                class: "bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800",
            };
    }
});
</script>

<template>
    <div class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-sm">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <!-- Left Info -->
            <div class="flex items-start gap-4 min-w-0 flex-1">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-500 to-cyan-600 text-white shadow-md shadow-cyan-500/25">
                    <IconDevices class="size-7 stroke-[2.2]" />
                </div>

                <div class="min-w-0 space-y-2 flex-1">
                    <!-- Asset Code & Badges Row -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-50 font-mono">
                            {{ asset.asset_code }}
                        </span>

                        <button
                            type="button"
                            @click="copyCode"
                            class="text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 transition-colors p-1 rounded-md hover:bg-slate-100 dark:hover:bg-slate-800"
                            title="Salin Kode Aset"
                        >
                            <IconCheck v-if="copied" class="size-4 text-emerald-500" />
                            <IconCopy v-else class="size-4" />
                        </button>

                        <!-- Status Badge -->
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border"
                            :class="statusMeta.class"
                        >
                            <span class="size-2 rounded-full" :class="statusMeta.dot"></span>
                            {{ statusMeta.label }}
                        </span>

                        <!-- Condition Badge -->
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border"
                            :class="conditionMeta.class"
                        >
                            {{ conditionMeta.label }}
                        </span>
                    </div>

                    <!-- Asset Name -->
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-slate-100 truncate">
                        {{ asset.name }}
                    </h2>

                    <!-- Category & Location Metadata -->
                    <div class="flex flex-wrap items-center gap-4 text-xs text-muted-foreground pt-0.5">
                        <span class="flex items-center gap-1.5">
                            <IconTag class="size-4 text-cyan-600 dark:text-cyan-400" />
                            <strong>Kategori:</strong> {{ asset.category?.name || "Perangkat IT" }}
                        </span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1.5">
                            <IconMapPin class="size-4 text-rose-500" />
                            <strong>Lokasi:</strong> {{ asset.location?.name || "Gudang IT Pusat" }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="flex items-center gap-3 shrink-0">
                <Button
                    variant="cyan"
                    size="sm"
                    class="h-10 px-4 font-semibold shadow-sm gap-2"
                    @click="emit('edit')"
                >
                    <IconPencil class="size-4" />
                    Ubah Data Aset
                </Button>
            </div>
        </div>
    </div>
</template>
