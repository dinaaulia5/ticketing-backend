<script setup>
import { computed, ref, watch } from "vue";
import { useForm } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

import { flashMessage } from "@/lib/utils";
import InputError from "@/Components/InputError.vue";

import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Textarea } from "@/Components/ui/textarea";

import {
    IconTicket,
    IconAlertTriangle,
    IconDeviceLaptop,
    IconPackage,
    IconKey,
    IconDots,
    IconPaperclip,
    IconClock,
    IconCheck,
    IconTrash,
    IconUpload,
    IconInfoCircle,
    IconCalendar,
    IconCategory,
    IconFileText,
    IconSparkles,
    IconRefresh,
} from "@tabler/icons-vue";

import {
    handleFileChange as validateAttachments,
    removeAttachment as deleteAttachment,
} from "@/lib/attachment";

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
    ticket: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    userAssets: {
        type: Array,
        default: () => [],
    },
    companyAssets: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update:open"]);

const fileInput = ref(null);

const form = useForm({
    ticket_type: "incident",
    category_id: "",
    subsystem_id: "",
    title: "",
    description: "",
    impact: "medium",
    urgency: "medium",
    asset_id: "",
    asset_notes: "",
    // Service request fields
    request_type: "hardware",
    item_name: "",
    quantity: 1,
    needed_at: "",
    justification: "",
    attachments: [],
});

/*
|--------------------------------------------------------------------------
| Subsystem berdasarkan kategori terpilih
|--------------------------------------------------------------------------
*/

const selectedCategory = computed(() => {
    return props.categories.find(
        (category) => category.id === form.category_id,
    );
});

const subsystems = computed(() => {
    return selectedCategory.value?.subsystems ?? [];
});

/*
|--------------------------------------------------------------------------
| Estimasi Perhitungan SLA Matriks ITIL
|--------------------------------------------------------------------------
*/

const estimatedSla = computed(() => {
    const impact = form.impact;
    const urgency = form.urgency;

    if (impact === "high" && urgency === "high") {
        return {
            priority: "Critical",
            badgeClass: "bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20",
            responseTime: "15 Menit",
            resolutionTime: "2 Jam",
            description: "Insiden kritis dengan dampak luas pada operasional.",
        };
    }
    if (
        (impact === "high" && urgency === "medium") ||
        (impact === "medium" && urgency === "high")
    ) {
        return {
            priority: "High",
            badgeClass: "bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20",
            responseTime: "30 Menit",
            resolutionTime: "4 Jam",
            description: "Insiden prioritas tinggi yang mendesak diselesaikan.",
        };
    }
    if (impact === "low" && urgency === "low") {
        return {
            priority: "Low",
            badgeClass: "bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20",
            responseTime: "2 Jam",
            resolutionTime: "24 Jam",
            description: "Permintaan / kendala minor dengan toleransi waktu longgar.",
        };
    }
    return {
        priority: "Medium",
        badgeClass: "bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border-cyan-500/20",
        responseTime: "1 Jam",
        resolutionTime: "8 Jam",
        description: "Standar penanganan reguler operasional IT.",
    };
});

/*
|--------------------------------------------------------------------------
| Attachment Handling
|--------------------------------------------------------------------------
*/

const handleFileChange = (event) => {
    const result = validateAttachments(event, form.attachments);
    form.attachments = result.files;

    if (result.error) {
        toast.error(result.error);
    }

    event.target.value = "";
};

const removeAttachment = (index) => {
    form.attachments = deleteAttachment(form.attachments, index);
};

/*
|--------------------------------------------------------------------------
| State Prediksi Kategori Otomatis (TF-IDF + Random Forest)
|--------------------------------------------------------------------------
*/
const isPredicting = ref(false);
const aiPrediction = ref(null);
const aiError = ref("");
const categoryManuallyEdited = ref(false);
let predictTimer = null;

const categoryLabelMap = {
    "CAT-HW": "Hardware",
    "CAT-NET": "Jaringan",
    "CAT-SOFT": "Software & Aplikasi",
};

const formatCategoryLabel = (code) => categoryLabelMap[code] || code;

/*
|--------------------------------------------------------------------------
| Watchers
|--------------------------------------------------------------------------
*/

watch(
    [() => props.ticket, () => props.mode, () => props.open],
    ([ticket, mode, open]) => {
        if (!open) return;

        form.clearErrors();

        if (mode === "edit" && ticket) {
            form.ticket_type = ticket.ticket_type ?? "incident";
            form.category_id = ticket.category_id ?? "";
            form.subsystem_id = ticket.subsystem_id ?? "";
            form.title = ticket.title ?? "";
            form.description = ticket.description ?? "";
            form.impact = ticket.impact ?? "medium";
            form.urgency = ticket.urgency ?? "medium";
            form.asset_id = ticket.assets?.[0]?.id ?? "";
            form.asset_notes = ticket.assets?.[0]?.pivot?.notes ?? "";

            const sr = ticket.service_request;
            if (sr) {
                form.request_type = sr.request_type ?? "hardware";
                form.item_name = sr.item_name ?? "";
                form.quantity = sr.quantity ?? 1;
                form.needed_at = sr.needed_at ? sr.needed_at.substring(0, 10) : "";
                form.justification = sr.justification ?? "";
            }

            form.attachments = [];
        } else {
            form.reset();
            form.clearErrors();
            form.ticket_type = "incident";
            form.impact = "medium";
            form.urgency = "medium";
            form.request_type = "hardware";
            form.quantity = 1;
            form.attachments = [];
        }

        // Reset state prediksi kategori AI setiap modal dibuka/tutup
        aiPrediction.value = null;
        aiError.value = "";
        isPredicting.value = false;
        categoryManuallyEdited.value = false;
        if (predictTimer) {
            clearTimeout(predictTimer);
            predictTimer = null;
        }

        if (fileInput.value) {
            fileInput.value.value = "";
        }
    },
    { immediate: true },
);

const predictCategory = async (force = false) => {
    const titleText = (form.title || "").trim();
    const descText = (form.description || form.justification || "").trim();
    const combinedLength = (titleText + " " + descText).trim().length;

    if (combinedLength < 5) {
        if (force) {
            aiError.value = "Isi judul atau deskripsi keluhan minimal 5 karakter terlebih dahulu.";
        }
        return;
    }

    isPredicting.value = true;
    aiError.value = "";

    try {
        const response = await window.axios.post(route("tickets.predict-category"), {
            title: titleText || descText.substring(0, 150),
            description: descText,
        });

        const data = response.data;
        if (data?.success && data?.category_id) {
            aiPrediction.value = data;
            if (force || !categoryManuallyEdited.value) {
                form.category_id = data.category_id;
                if (force) {
                    categoryManuallyEdited.value = false;
                }
            }
        } else {
            aiPrediction.value = null;
            if (force) {
                aiError.value = data?.message || "Kategori belum dapat diprediksi dari teks tersebut.";
            }
        }
    } catch (error) {
        if (force) {
            aiError.value = "Gagal menghubungi layanan klasifikasi kategori.";
        }
    } finally {
        isPredicting.value = false;
    }
};

watch(
    [() => form.title, () => form.description, () => form.justification],
    () => {
        if (!props.open || props.mode !== "create" || categoryManuallyEdited.value) {
            return;
        }

        if (predictTimer) {
            clearTimeout(predictTimer);
        }

        const combined = `${form.title || ""} ${form.description || ""} ${form.justification || ""}`.trim();
        if (combined.length < 8) {
            return;
        }

        predictTimer = setTimeout(() => {
            predictCategory(false);
        }, 850);
    },
);

watch(
    () => form.category_id,
    (newCategory, oldCategory) => {
        if (newCategory !== oldCategory) {
            form.subsystem_id = "";
        }
    },
);

// Otomatis sinkronkan title untuk Service Request jika user belum mengetik judul manual
watch(
    () => form.item_name,
    (name) => {
        if (form.ticket_type === "service_request" && props.mode === "create") {
            const typeLabels = {
                hardware: "Permintaan Perangkat",
                software: "Permintaan Software",
                access: "Permintaan Hak Akses",
                account: "Permintaan Akun",
                other: "Permintaan Layanan",
            };
            const prefix = typeLabels[form.request_type] || "Permintaan";
            if (!form.title || form.title.startsWith("Permintaan")) {
                form.title = name ? `${prefix}: ${name}` : "";
            }
        }
    },
);

/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

const submit = () => {
    if (props.mode === "create") {
        form.post(route("tickets.store"), {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: (page) => {
                const flash = flashMessage(page);
                if (flash) {
                    toast[flash.type ?? "success"](flash.message);
                }
                form.reset();
                if (fileInput.value) {
                    fileInput.value.value = "";
                }
                emit("update:open", false);
            },
        });
        return;
    }

    form.transform((data) => ({
        ...data,
        _method: "PUT",
    })).post(route("tickets.update", props.ticket.id), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: (page) => {
            const flash = flashMessage(page);
            if (flash) {
                toast[flash.type ?? "success"](flash.message);
            }
            form.reset();
            if (fileInput.value) {
                fileInput.value.value = "";
            }
            emit("update:open", false);
        },
    });
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent
            class="sm:max-w-3xl max-h-[92vh] overflow-hidden flex flex-col p-0 border border-border/80 shadow-2xl rounded-2xl bg-card"
        >
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-border bg-gradient-to-r from-muted/40 via-background to-muted/20">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center border border-cyan-500/20 shrink-0">
                        <IconTicket class="h-5 w-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-lg font-semibold text-foreground">
                            {{ mode === "create" ? "Buat Tiket Layanan IT" : "Perbarui Tiket Layanan IT" }}
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            Pilih jenis tiket dan lengkapi rincian informasi untuk penanganan cepat sesuai SLA IT.
                        </DialogDescription>
                    </div>
                </div>
            </div>

            <!-- Scrollable Form Body -->
            <form @submit.prevent="submit" class="flex-1 overflow-y-auto px-6 py-5 space-y-6">
                <!-- 1. Pemilihan Jenis Tiket (Enterprise Card Selector) -->
                <div class="space-y-2">
                    <Label class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                        Pilih Jenis Tiket <span class="text-destructive">*</span>
                    </Label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Card 1: Incident -->
                        <div
                            role="button"
                            tabindex="0"
                            @click="form.ticket_type = 'incident'"
                            @keydown.enter="form.ticket_type = 'incident'"
                            :class="[
                                'relative flex items-start gap-3.5 p-4 rounded-xl border transition-all cursor-pointer text-left',
                                form.ticket_type === 'incident'
                                    ? 'border-rose-500/80 bg-rose-50/50 dark:bg-rose-950/20 shadow-sm ring-1 ring-rose-500/40'
                                    : 'border-border/80 bg-background hover:border-border hover:bg-muted/40',
                            ]"
                        >
                            <div
                                :class="[
                                    'h-10 w-10 rounded-lg flex items-center justify-center shrink-0 border transition-colors',
                                    form.ticket_type === 'incident'
                                        ? 'bg-rose-500 text-white border-rose-600'
                                        : 'bg-muted text-muted-foreground border-border',
                                ]"
                            >
                                <IconAlertTriangle class="h-5 w-5" />
                            </div>

                            <div class="flex-1 pr-5">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-semibold text-foreground">Incident</h4>
                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-500/20">
                                        Gangguan
                                    </span>
                                </div>
                                <p class="text-xs text-muted-foreground mt-1 leading-relaxed">
                                    Perangkat rusak, error aplikasi, jaringan lambat/putus, atau gangguan operasional lainnya.
                                </p>
                            </div>

                            <div
                                v-if="form.ticket_type === 'incident'"
                                class="absolute top-3.5 right-3.5 h-5 w-5 rounded-full bg-rose-500 text-white flex items-center justify-center shadow-xs"
                            >
                                <IconCheck class="h-3 w-3 stroke-[3]" />
                            </div>
                        </div>

                        <!-- Card 2: Service Request -->
                        <div
                            role="button"
                            tabindex="0"
                            @click="form.ticket_type = 'service_request'"
                            @keydown.enter="form.ticket_type = 'service_request'"
                            :class="[
                                'relative flex items-start gap-3.5 p-4 rounded-xl border transition-all cursor-pointer text-left',
                                form.ticket_type === 'service_request'
                                    ? 'border-cyan-500/80 bg-cyan-50/50 dark:bg-cyan-950/20 shadow-sm ring-1 ring-cyan-500/40'
                                    : 'border-border/80 bg-background hover:border-border hover:bg-muted/40',
                            ]"
                        >
                            <div
                                :class="[
                                    'h-10 w-10 rounded-lg flex items-center justify-center shrink-0 border transition-colors',
                                    form.ticket_type === 'service_request'
                                        ? 'bg-cyan-500 text-white border-cyan-600'
                                        : 'bg-muted text-muted-foreground border-border',
                                ]"
                            >
                                <IconDeviceLaptop class="h-5 w-5" />
                            </div>

                            <div class="flex-1 pr-5">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-sm font-semibold text-foreground">Service Request</h4>
                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20">
                                        Permintaan
                                    </span>
                                </div>
                                <p class="text-xs text-muted-foreground mt-1 leading-relaxed">
                                    Permohonan laptop baru, charger pengganti, mouse, lisensi software, atau izin akses akun.
                                </p>
                            </div>

                            <div
                                v-if="form.ticket_type === 'service_request'"
                                class="absolute top-3.5 right-3.5 h-5 w-5 rounded-full bg-cyan-500 text-white flex items-center justify-center shadow-xs"
                            >
                                <IconCheck class="h-3 w-3 stroke-[3]" />
                            </div>
                        </div>
                    </div>

                    <InputError :message="form.errors.ticket_type" />
                </div>

                <!-- 2. Form Khusus Service Request: Kategori Permohonan -->
                <div v-if="form.ticket_type === 'service_request'" class="space-y-4 p-4 rounded-xl border border-cyan-500/20 bg-cyan-500/5">
                    <div>
                        <Label class="text-xs font-semibold uppercase tracking-wider text-cyan-800 dark:text-cyan-300">
                            Jenis Permohonan Layanan <span class="text-destructive">*</span>
                        </Label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mt-2">
                            <button
                                type="button"
                                @click="form.request_type = 'hardware'"
                                :class="[
                                    'flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border text-xs font-medium transition-all',
                                    form.request_type === 'hardware'
                                        ? 'bg-cyan-500 text-white border-cyan-600 shadow-sm'
                                        : 'bg-background hover:bg-muted text-foreground border-border',
                                ]"
                            >
                                <IconDeviceLaptop class="h-4 w-4" />
                                Hardware
                            </button>

                            <button
                                type="button"
                                @click="form.request_type = 'software'"
                                :class="[
                                    'flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border text-xs font-medium transition-all',
                                    form.request_type === 'software'
                                        ? 'bg-cyan-500 text-white border-cyan-600 shadow-sm'
                                        : 'bg-background hover:bg-muted text-foreground border-border',
                                ]"
                            >
                                <IconPackage class="h-4 w-4" />
                                Software
                            </button>

                            <button
                                type="button"
                                @click="form.request_type = 'access'"
                                :class="[
                                    'flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border text-xs font-medium transition-all',
                                    form.request_type === 'access'
                                        ? 'bg-cyan-500 text-white border-cyan-600 shadow-sm'
                                        : 'bg-background hover:bg-muted text-foreground border-border',
                                ]"
                            >
                                <IconKey class="h-4 w-4" />
                                Hak Akses
                            </button>

                            <button
                                type="button"
                                @click="form.request_type = 'other'"
                                :class="[
                                    'flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg border text-xs font-medium transition-all',
                                    form.request_type === 'other'
                                        ? 'bg-cyan-500 text-white border-cyan-600 shadow-sm'
                                        : 'bg-background hover:bg-muted text-foreground border-border',
                                ]"
                            >
                                <IconDots class="h-4 w-4" />
                                Lainnya
                            </button>
                        </div>
                        <InputError :message="form.errors.request_type" />
                    </div>

                    <!-- Nama Barang & Detail Qty -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                        <div class="sm:col-span-6 space-y-1.5">
                            <Label for="item_name" class="text-xs font-medium">
                                Nama Barang / Layanan yang Diminta <span class="text-destructive">*</span>
                            </Label>
                            <Input
                                id="item_name"
                                v-model="form.item_name"
                                placeholder="Contoh: Charger Lenovo ThinkPad 65W Type-C"
                                class="h-9.5 text-sm"
                            />
                            <InputError :message="form.errors.item_name" />
                        </div>

                        <div class="sm:col-span-2 space-y-1.5">
                            <Label for="quantity" class="text-xs font-medium">
                                Jumlah (Qty)
                            </Label>
                            <Input
                                id="quantity"
                                type="number"
                                min="1"
                                v-model="form.quantity"
                                class="h-9.5 text-sm"
                            />
                            <InputError :message="form.errors.quantity" />
                        </div>

                        <div class="sm:col-span-4 space-y-1.5">
                            <Label for="needed_at" class="text-xs font-medium">
                                Dibutuhkan Pada (Tanggal)
                            </Label>
                            <Input
                                id="needed_at"
                                type="date"
                                v-model="form.needed_at"
                                class="h-9.5 text-sm"
                            />
                            <InputError :message="form.errors.needed_at" />
                        </div>
                    </div>

                    <!-- Justifikasi Kebutuhan -->
                    <div class="space-y-1.5">
                        <Label for="justification" class="text-xs font-medium">
                            Alasan / Justifikasi Kebutuhan <span class="text-destructive">*</span>
                        </Label>
                        <Textarea
                            id="justification"
                            v-model="form.justification"
                            rows="2"
                            placeholder="Jelaskan mengapa barang atau akses ini diperlukan untuk kelancaran tugas Anda..."
                            class="text-sm resize-none"
                        />
                        <InputError :message="form.errors.justification" />
                    </div>
                </div>

                <!-- 3. Form Khusus Incident: Tautan Aset Bermasalah -->
                <div v-if="form.ticket_type === 'incident'" class="space-y-3 p-4 rounded-xl border border-border/80 bg-muted/20">
                    <div class="flex items-center justify-between">
                        <Label for="asset_id" class="text-xs font-semibold uppercase tracking-wider text-muted-foreground flex items-center gap-1.5">
                            <IconDeviceLaptop class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                            Aset IT yang Bermasalah (Opsional)
                        </Label>
                        <span class="text-[11px] text-muted-foreground">
                            Pilih perangkat untuk cek riwayat garansi/servis
                        </span>
                    </div>

                    <select
                        id="asset_id"
                        v-model="form.asset_id"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                    >
                        <option value="">-- Tidak Terkait Aset Spesifik / Masalah Umum --</option>

                        <!-- Optgroup 1: Aset Personal Pengguna -->
                        <optgroup v-if="userAssets.length > 0" label="⭐ Aset yang Sedang Anda Pegang / Gunakan">
                            <option
                                v-for="asset in userAssets"
                                :key="asset.id"
                                :value="asset.id"
                            >
                                [{{ asset.asset_code }}] {{ asset.name }} ({{ asset.brand }} {{ asset.model }})
                            </option>
                        </optgroup>

                        <!-- Optgroup 2: Aset Kantor Lainnya -->
                        <optgroup v-if="companyAssets.length > 0" label="🏢 Aset Inventaris Kantor Lainnya">
                            <option
                                v-for="asset in companyAssets"
                                :key="asset.id"
                                :value="asset.id"
                            >
                                [{{ asset.asset_code }}] {{ asset.name }} - {{ asset.brand }}
                            </option>
                        </optgroup>
                    </select>

                    <p class="text-[11px] text-muted-foreground flex items-center gap-1">
                        <IconInfoCircle class="h-3.5 w-3.5 text-cyan-600 shrink-0" />
                        Jika memilih aset, riwayat penanganan tiket akan otomatis tercatat ke kartu riwayat pemeliharaan aset tersebut.
                    </p>
                    <InputError :message="form.errors.asset_id" />
                </div>

                <!-- 4. Judul Tiket -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <Label for="title" class="text-xs font-semibold">
                            Judul Tiket <span class="text-destructive">*</span>
                        </Label>
                        <span class="text-[11px] text-muted-foreground">
                            {{ form.title.length }}/150 karakter
                        </span>
                    </div>

                    <Input
                        id="title"
                        v-model="form.title"
                        placeholder="Contoh: Printer Epson L3210 macet atau Wi-Fi sering putus"
                        maxlength="150"
                        class="h-10 text-sm"
                    />
                    <InputError :message="form.errors.title" />
                </div>

                <!-- 5. Deskripsi / Detail Masalah -->
                <div class="space-y-1.5">
                    <Label for="description" class="text-xs font-semibold">
                        {{ form.ticket_type === "incident" ? "Deskripsi Kendala & Kronologi" : "Catatan / Spesifikasi Tambahan (Opsional)" }}
                        <span v-if="form.ticket_type === 'incident'" class="text-destructive">*</span>
                    </Label>

                    <Textarea
                        id="description"
                        v-model="form.description"
                        :placeholder="
                            form.ticket_type === 'incident'
                                ? 'Jelaskan kronologi kejadian, sejak kapan masalah muncul, pesan error yang tampil, dan langkah yang sudah dicoba...'
                                : 'Tuliskan spesifikasi detail tambahan atau catatan penting bagi tim IT (opsional)...'
                        "
                        rows="4"
                        class="text-sm resize-none"
                    />
                    <InputError :message="form.errors.description" />
                </div>

                <!-- 6. Kategori & Subsystem IT (Dengan Auto-Klasifikasi TF-IDF + Random Forest) -->
                <div class="space-y-3 p-4 rounded-xl border border-cyan-500/20 bg-cyan-500/5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <IconSparkles class="h-4 w-4 text-cyan-600 dark:text-cyan-400 shrink-0" />
                            <span class="text-xs font-semibold text-foreground">
                                Klasifikasi Kategori Otomatis (TF-IDF &amp; Random Forest)
                            </span>
                        </div>

                        <Button
                            type="button"
                            size="sm"
                            variant="outline"
                            :disabled="isPredicting"
                            @click="predictCategory(true)"
                            class="h-7 px-2.5 text-[11px] font-medium border-cyan-500/30 text-cyan-700 hover:bg-cyan-500/10 dark:text-cyan-300"
                        >
                            <IconRefresh
                                class="h-3.5 w-3.5 mr-1"
                                :class="{ 'animate-spin': isPredicting }"
                            />
                            {{ isPredicting ? "Menganalisis..." : "Deteksi Kategori AI" }}
                        </Button>
                    </div>

                    <!-- Status Loading / Hasil Prediksi / Error -->
                    <div
                        v-if="isPredicting"
                        class="flex items-center gap-2 rounded-lg border border-cyan-500/20 bg-background/80 px-3 py-2 text-xs text-muted-foreground"
                    >
                        <span class="h-3.5 w-3.5 animate-spin rounded-full border-2 border-cyan-500 border-t-transparent shrink-0" />
                        <span>Menganalisis teks keluhan dengan model TF-IDF &amp; Random Forest...</span>
                    </div>

                    <div
                        v-else-if="aiPrediction"
                        class="rounded-lg border border-cyan-500/30 bg-background/90 px-3 py-2.5 text-xs space-y-2"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 border border-cyan-500/20 font-semibold text-[11px]">
                                    Rekomendasi: {{ aiPrediction.category_name }}
                                </span>
                                <span class="text-muted-foreground">
                                    Keyakinan: <strong class="text-foreground">{{ Math.round((aiPrediction.confidence || 0) * 100) }}%</strong>
                                </span>
                            </div>
                            <span class="text-[11px] text-muted-foreground">
                                Anda tetap dapat mengubah pilihan secara manual
                            </span>
                        </div>

                        <div
                            v-if="aiPrediction.probabilities"
                            class="flex flex-wrap items-center gap-2 pt-0.5"
                        >
                            <span
                                v-for="(score, code) in aiPrediction.probabilities"
                                :key="code"
                                class="inline-flex items-center gap-1.5 rounded-md bg-muted/60 px-2 py-0.5 text-[11px] text-muted-foreground"
                            >
                                <span>{{ formatCategoryLabel(code) }}:</span>
                                <strong class="text-foreground">{{ Math.round(score * 100) }}%</strong>
                            </span>
                        </div>
                    </div>

                    <div
                        v-else-if="aiError"
                        class="rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-xs text-amber-700 dark:text-amber-300"
                    >
                        {{ aiError }}
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Kategori -->
                        <div class="space-y-1.5">
                            <Label for="category_id" class="text-xs font-semibold">
                                Kategori Layanan <span class="text-destructive">*</span>
                            </Label>

                            <select
                                id="category_id"
                                v-model="form.category_id"
                                @change="categoryManuallyEdited = true"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                            >
                                <option value="" disabled>Pilih Kategori Layanan IT</option>
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>
                            <InputError :message="form.errors.category_id" />
                        </div>

                        <!-- Subsystem -->
                        <div class="space-y-1.5">
                            <Label for="subsystem_id" class="text-xs font-semibold">
                                Subsystem / Modul (Opsional)
                            </Label>

                            <select
                                id="subsystem_id"
                                v-model="form.subsystem_id"
                                :disabled="!form.category_id || subsystems.length === 0"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <option value="">
                                    {{
                                        !form.category_id
                                            ? "Pilih kategori terlebih dahulu"
                                            : subsystems.length === 0
                                              ? "Tidak ada pilihan subsystem"
                                              : "Pilih Subsystem Layanan"
                                    }}
                                </option>

                                <option
                                    v-for="subsystem in subsystems"
                                    :key="subsystem.id"
                                    :value="subsystem.id"
                                >
                                    {{ subsystem.name }}
                                </option>
                            </select>
                            <InputError :message="form.errors.subsystem_id" />
                        </div>
                    </div>
                </div>

                <!-- 7. Tingkat Urgensi, Dampak, & Estimasi SLA -->
                <div class="space-y-3 p-4 rounded-xl border border-border/80 bg-muted/20">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Urgensi -->
                        <div class="space-y-1.5">
                            <Label for="urgency" class="text-xs font-semibold flex items-center justify-between">
                                <span>Tingkat Urgensi (Urgency)</span>
                                <span class="text-[11px] text-muted-foreground font-normal">Seberapa mendesak?</span>
                            </Label>
                            <select
                                id="urgency"
                                v-model="form.urgency"
                                class="flex h-9.5 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                            >
                                <option value="low">Rendah - Tidak menghambat aktivitas saat ini</option>
                                <option value="medium">Sedang - Masih bisa bekerja dengan solusi sementara</option>
                                <option value="high">Tinggi - Pekerjaan terhenti total / Deadline dekat</option>
                            </select>
                            <InputError :message="form.errors.urgency" />
                        </div>

                        <!-- Dampak -->
                        <div class="space-y-1.5">
                            <Label for="impact" class="text-xs font-semibold flex items-center justify-between">
                                <span>Tingkat Dampak (Impact)</span>
                                <span class="text-[11px] text-muted-foreground font-normal">Siapa yang terpengaruh?</span>
                            </Label>
                            <select
                                id="impact"
                                v-model="form.impact"
                                class="flex h-9.5 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:ring-2 focus-visible:ring-cyan-500"
                            >
                                <option value="low">Rendah - Hanya berdampak pada saya sendiri</option>
                                <option value="medium">Sedang - Berdampak pada satu tim / divisi</option>
                                <option value="high">Tinggi - Berdampak pada seluruh kantor / organisasi</option>
                            </select>
                            <InputError :message="form.errors.impact" />
                        </div>
                    </div>

                    <!-- Realtime SLA Target Estimation Box -->
                    <div class="flex items-center justify-between px-3.5 py-2.5 rounded-lg border border-border/80 bg-background/90 text-xs">
                        <div class="flex items-center gap-2">
                            <IconClock class="h-4 w-4 text-cyan-600 dark:text-cyan-400 shrink-0" />
                            <span class="text-muted-foreground">Estimasi SLA:</span>
                            <span :class="['px-2 py-0.5 rounded-md font-semibold text-[11px] border', estimatedSla.badgeClass]">
                                Prioritas {{ estimatedSla.priority }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3 text-muted-foreground">
                            <span>Respon: <strong class="text-foreground">{{ estimatedSla.responseTime }}</strong></span>
                            <span>•</span>
                            <span>Selesai: <strong class="text-foreground">{{ estimatedSla.resolutionTime }}</strong></span>
                        </div>
                    </div>
                </div>

                <!-- 8. Lampiran Bukti / Dokumen Pendukung -->
                <div class="space-y-2.5">
                    <Label class="text-xs font-semibold flex items-center justify-between">
                        <span class="flex items-center gap-1.5">
                            <IconPaperclip class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                            Lampiran Bukti (Foto Error / Dokumen Persetujuan)
                        </span>
                        <span class="text-[11px] text-muted-foreground font-normal">
                            Opsional (Maks. 5 file, maks. 5 MB/file)
                        </span>
                    </Label>

                    <!-- Dropzone Area -->
                    <div
                        @click="fileInput?.click()"
                        class="border-2 border-dashed border-border hover:border-cyan-500/60 hover:bg-muted/30 rounded-xl p-5 text-center cursor-pointer transition-all group"
                    >
                        <input
                            id="attachments"
                            ref="fileInput"
                            type="file"
                            multiple
                            accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                            :disabled="form.processing"
                            @change="handleFileChange"
                            class="hidden"
                        />

                        <div class="flex flex-col items-center justify-center gap-1.5">
                            <div class="h-10 w-10 rounded-full bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                                <IconUpload class="h-5 w-5" />
                            </div>
                            <p class="text-xs font-medium text-foreground">
                                Klik untuk memilih file atau seret file ke sini
                            </p>
                            <p class="text-[11px] text-muted-foreground">
                                Format didukung: JPG, PNG, PDF, DOC, DOCX (Maksimal total 25 MB)
                            </p>
                        </div>
                    </div>

                    <InputError :message="form.errors.attachments" />

                    <!-- Daftar File Terpilih -->
                    <div v-if="form.attachments.length > 0" class="space-y-2 pt-1">
                        <p class="text-xs font-medium text-muted-foreground">
                            File terpilih ({{ form.attachments.length }}/5):
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div
                                v-for="(file, index) in form.attachments"
                                :key="index"
                                class="flex items-center justify-between gap-2.5 rounded-lg border border-border/80 bg-muted/30 px-3 py-2 text-xs"
                            >
                                <div class="flex items-center gap-2 min-w-0">
                                    <IconFileText class="h-4 w-4 text-cyan-600 shrink-0" />
                                    <div class="truncate">
                                        <p class="truncate font-medium text-foreground">
                                            {{ file.name }}
                                        </p>
                                        <p class="text-[10px] text-muted-foreground">
                                            {{ (file.size / 1024 / 1024).toFixed(2) }} MB
                                        </p>
                                    </div>
                                </div>

                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    class="h-7 w-7 text-muted-foreground hover:text-destructive"
                                    :disabled="form.processing"
                                    @click="removeAttachment(index)"
                                >
                                    <IconTrash class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Sticky Modal Footer -->
            <div class="px-6 py-4 border-t border-border bg-muted/40 flex items-center justify-between">
                <div class="hidden sm:flex items-center gap-2 text-xs text-muted-foreground">
                    <IconClock class="h-4 w-4 text-cyan-600 dark:text-cyan-400" />
                    <span>Tiket dilacak otomatis dengan SLA IT Helpdesk.</span>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        @click="emit('update:open', false)"
                    >
                        Batal
                    </Button>

                    <Button
                        type="button"
                        variant="cyan"
                        :disabled="form.processing"
                        @click="submit"
                        class="min-w-28 shadow-sm font-medium"
                    >
                        <span v-if="form.processing" class="flex items-center gap-2">
                            <span class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent" />
                            Menyimpan...
                        </span>
                        <span v-else class="flex items-center gap-1.5">
                            <IconCheck class="h-4 w-4 stroke-[2.5]" />
                            {{ mode === "create" ? "Buat Tiket" : "Simpan Perubahan" }}
                        </span>
                    </Button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
