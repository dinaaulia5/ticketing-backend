<script setup>
import { watch, ref, computed } from "vue";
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
    DialogFooter,
} from "@/Components/ui/dialog";

import {
    IconDevices,
    IconCpu,
    IconReceipt2,
    IconMapPin,
    IconSparkles,
    IconCheck,
    IconPaperclip,
    IconX,
    IconArrowLeft,
    IconArrowRight,
} from "@tabler/icons-vue";

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },

    mode: {
        type: String,
        default: "create",
    },

    asset: {
        type: Object,
        default: null,
    },

    categories: {
        type: Array,
        default: () => [],
    },

    locations: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["update:open"]);

const activeTab = ref("identity"); // 'identity', 'specs', 'procurement', 'status'
const fileInput = ref(null);

const form = useForm({
    asset_code: "",
    name: "",
    asset_category_id: "",
    brand: "",
    model: "",
    serial_number: "",
    processor: "",
    ram: "",
    storage: "",
    os: "",
    ip_address: "",
    mac_address: "",
    location_id: "",
    purchase_date: "",
    purchase_price: "",
    warranty_expiry: "",
    end_of_life: "",
    condition: "good",
    status: "available",
    notes: "",
    attachments: [],
});

const tabs = [
    { id: "identity", label: "Identitas Aset", icon: IconDevices },
    { id: "specs", label: "Spesifikasi Teknis", icon: IconCpu },
    { id: "procurement", label: "Pengadaan & Biaya", icon: IconReceipt2 },
    { id: "status", label: "Status & Lokasi", icon: IconMapPin },
];

const generateAssetCode = () => {
    const randomSuffix = Math.random().toString(36).substring(2, 6).toUpperCase();
    const date = new Date();
    const yearMonth = `${date.getFullYear()}${String(date.getMonth() + 1).padStart(2, "0")}`;
    form.asset_code = `AST-${yearMonth}-${randomSuffix}`;
};

const formatRupiah = (val) => {
    if (!val || isNaN(val)) return "Rp 0";
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(val);
};

/*
|--------------------------------------------------------------------------
| Watch Asset for Edit Mode
|--------------------------------------------------------------------------
*/

watch(
    [() => props.asset, () => props.mode, () => props.open],
    ([asset, mode, open]) => {
        if (!open) return;

        form.clearErrors();
        activeTab.value = "identity";

        if (fileInput.value) {
            fileInput.value.value = "";
        }

        if (mode === "edit" && asset) {
            form.asset_code = asset.asset_code ?? "";
            form.name = asset.name ?? "";
            form.asset_category_id = String(asset.asset_category_id ?? "");
            form.brand = asset.brand ?? "";
            form.model = asset.model ?? "";
            form.serial_number = asset.serial_number ?? "";
            form.processor = asset.specifications?.processor ?? asset.processor ?? "";
            form.ram = asset.specifications?.ram ?? asset.ram ?? "";
            form.storage = asset.specifications?.storage ?? asset.storage ?? "";
            form.os = asset.specifications?.os ?? asset.os ?? "";
            form.ip_address = asset.specifications?.ip_address ?? asset.ip_address ?? "";
            form.mac_address = asset.specifications?.mac_address ?? asset.mac_address ?? "";
            form.location_id = asset.location_id ?? asset.location?.id ?? "";
            form.purchase_date = asset.purchase_date ?? "";
            form.purchase_price = asset.purchase_price ?? "";
            form.warranty_expiry = asset.warranty_expiry ?? "";
            form.end_of_life = asset.end_of_life ?? "";
            form.condition = asset.condition ?? "good";
            form.status = asset.status ?? "available";
            form.notes = asset.notes ?? "";
            form.attachments = [];
        } else {
            form.reset();
            form.clearErrors();
            generateAssetCode();
        }
    },
    { immediate: true },
);

/*
|--------------------------------------------------------------------------
| Attachment Handling
|--------------------------------------------------------------------------
*/

const handleFileChange = (event) => {
    const files = Array.from(event.target.files ?? []);
    form.attachments = [...form.attachments, ...files];
};

const removeAttachment = (index) => {
    form.attachments.splice(index, 1);
    if (fileInput.value) {
        fileInput.value.value = "";
    }
};

/*
|--------------------------------------------------------------------------
| Submit Action
|--------------------------------------------------------------------------
*/

const submit = () => {
    if (props.mode === "create") {
        form.post(route("assets.store"), {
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

    form.put(route("assets.update", props.asset.id), {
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
        <DialogContent class="max-h-[92vh] overflow-hidden flex flex-col p-0 sm:max-w-4xl border-2 border-slate-200 dark:border-slate-800 shadow-2xl">
            <!-- Modal Header -->
            <DialogHeader class="p-6 pb-4 border-b bg-gradient-to-r from-slate-50 via-cyan-50/30 to-slate-50 dark:from-slate-900 dark:via-slate-900/80 dark:to-slate-900">
                <div class="flex items-center gap-3">
                    <div class="size-10 rounded-xl bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border border-cyan-500/20 flex items-center justify-center shrink-0">
                        <IconDevices class="size-5" />
                    </div>
                    <div>
                        <DialogTitle class="text-lg font-bold text-foreground">
                            {{ props.mode === "create" ? "Registrasi Aset IT Baru" : "Perbarui Data Aset IT" }}
                        </DialogTitle>
                        <DialogDescription class="text-xs text-muted-foreground mt-0.5">
                            Kelola siklus hidup aset IT mulai dari pengadaan (*procurement*), spesifikasi, alokasi hingga garansi.
                        </DialogDescription>
                    </div>
                </div>

                <!-- Step Tab Pills -->
                <div class="flex items-center gap-1.5 mt-4 p-1 rounded-xl bg-muted/60 border border-border/70 overflow-x-auto scrollbar-none">
                    <button
                        v-for="t in tabs"
                        :key="t.id"
                        type="button"
                        @click="activeTab = t.id"
                        class="flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold transition-all duration-200 whitespace-nowrap shrink-0"
                        :class="
                            activeTab === t.id
                                ? 'bg-cyan-500 text-white shadow-sm font-bold'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                        "
                    >
                        <component :is="t.icon" class="size-4" />
                        <span>{{ t.label }}</span>
                    </button>
                </div>
            </DialogHeader>

            <!-- Modal Body (Tab Content) -->
            <form @submit.prevent="submit" class="flex-1 overflow-y-auto p-6 space-y-6">
                <!-- ============================================== -->
                <!-- TAB 1: IDENTITAS ASET & KATEGORI -->
                <!-- ============================================== -->
                <div v-show="activeTab === 'identity'" class="space-y-4 animate-in fade-in-50 duration-200">
                    <div class="rounded-xl border border-cyan-200 bg-cyan-50/50 p-3.5 dark:border-cyan-900/50 dark:bg-cyan-950/20 text-xs text-cyan-900 dark:text-cyan-300 flex items-center justify-between">
                        <span>🏷️ Masukkan identitas unik, nomor seri pabrik, dan kategori perangkat.</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-cyan-200/60 dark:bg-cyan-900 px-2 py-0.5 rounded">
                            Langkah 1 dari 4
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <!-- Kode Aset (Auto-Generated) -->
                        <div class="space-y-1.5">
                            <Label for="asset_code" class="text-xs font-semibold flex items-center justify-between">
                                <span>Kode Aset <span class="text-rose-500">*</span></span>
                                <button
                                    type="button"
                                    @click="generateAssetCode"
                                    class="text-[11px] text-cyan-600 hover:text-cyan-700 dark:text-cyan-400 font-medium flex items-center gap-1"
                                >
                                    <IconSparkles class="size-3" /> Auto-Code
                                </button>
                            </Label>
                            <Input
                                id="asset_code"
                                v-model="form.asset_code"
                                placeholder="AST-202611-XXXX"
                                class="h-10 text-sm font-mono"
                                required
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.asset_code" />
                        </div>

                        <!-- Kategori Aset -->
                        <div class="space-y-1.5">
                            <Label for="asset_category_id" class="text-xs font-semibold">
                                Kategori Aset <span class="text-rose-500">*</span>
                            </Label>
                            <select
                                id="asset_category_id"
                                v-model="form.asset_category_id"
                                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm focus:ring-2 focus:ring-cyan-500"
                                required
                                :disabled="form.processing"
                            >
                                <option value="" disabled>Pilih Kategori Aset</option>
                                <option
                                    v-for="cat in props.categories"
                                    :key="cat.id"
                                    :value="String(cat.id)"
                                >
                                    {{ cat.name }} ({{ cat.code || "KAT" }})
                                </option>
                            </select>
                            <InputError :message="form.errors.asset_category_id" />
                        </div>

                        <!-- Nama Aset -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <Label for="name" class="text-xs font-semibold">
                                Nama Lengkap Aset <span class="text-rose-500">*</span>
                            </Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                placeholder="Contoh: Lenovo ThinkPad T14 Gen 3 / Monitor Dell 24 inch"
                                class="h-10 text-sm"
                                required
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.name" />
                        </div>

                        <!-- Brand / Merk -->
                        <div class="space-y-1.5">
                            <Label for="brand" class="text-xs font-semibold">Brand / Merk</Label>
                            <Input
                                id="brand"
                                v-model="form.brand"
                                placeholder="Contoh: Lenovo, Dell, HP, Apple, Cisco"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.brand" />
                        </div>

                        <!-- Model / Tipe -->
                        <div class="space-y-1.5">
                            <Label for="model" class="text-xs font-semibold">Model / Seri</Label>
                            <Input
                                id="model"
                                v-model="form.model"
                                placeholder="Contoh: ThinkPad T14 / Inspiron 15"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.model" />
                        </div>

                        <!-- Serial Number (S/N) -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <Label for="serial_number" class="text-xs font-semibold">
                                Serial Number (S/N) Pabrik
                            </Label>
                            <Input
                                id="serial_number"
                                v-model="form.serial_number"
                                placeholder="Nomor seri resmi dari pabrikan perangkat (tertera di fisik/dus)"
                                class="h-10 text-sm font-mono"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.serial_number" />
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- TAB 2: SPESIFIKASI TEKNIS -->
                <!-- ============================================== -->
                <div v-show="activeTab === 'specs'" class="space-y-4 animate-in fade-in-50 duration-200">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-900/50 text-xs text-muted-foreground flex items-center justify-between">
                        <span>💻 Informasi jeroan hardware dan alamat jaringan (opsional untuk perangkat komputasi).</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded">
                            Langkah 2 dari 4
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <!-- Processor -->
                        <div class="space-y-1.5">
                            <Label for="processor" class="text-xs font-semibold">Processor (CPU)</Label>
                            <Input
                                id="processor"
                                v-model="form.processor"
                                placeholder="Contoh: Intel Core i7-13700H / AMD Ryzen 7"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.processor" />
                        </div>

                        <!-- RAM -->
                        <div class="space-y-1.5">
                            <Label for="ram" class="text-xs font-semibold">Kapasitas RAM</Label>
                            <Input
                                id="ram"
                                v-model="form.ram"
                                placeholder="Contoh: 16 GB DDR5 / 32 GB"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.ram" />
                        </div>

                        <!-- Storage -->
                        <div class="space-y-1.5">
                            <Label for="storage" class="text-xs font-semibold">Media Penyimpanan (Storage)</Label>
                            <Input
                                id="storage"
                                v-model="form.storage"
                                placeholder="Contoh: 512 GB NVMe SSD / 1 TB SSD"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.storage" />
                        </div>

                        <!-- OS -->
                        <div class="space-y-1.5">
                            <Label for="os" class="text-xs font-semibold">Sistem Operasi (OS)</Label>
                            <Input
                                id="os"
                                v-model="form.os"
                                placeholder="Contoh: Windows 11 Pro 64-bit / macOS Sonoma"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.os" />
                        </div>

                        <!-- IP Address -->
                        <div class="space-y-1.5">
                            <Label for="ip_address" class="text-xs font-semibold">IP Address (Static/DHCP)</Label>
                            <Input
                                id="ip_address"
                                v-model="form.ip_address"
                                placeholder="Contoh: 192.168.10.45"
                                class="h-10 text-sm font-mono"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.ip_address" />
                        </div>

                        <!-- MAC Address -->
                        <div class="space-y-1.5">
                            <Label for="mac_address" class="text-xs font-semibold">MAC Address</Label>
                            <Input
                                id="mac_address"
                                v-model="form.mac_address"
                                placeholder="Contoh: 00:1A:2B:3C:4D:5E"
                                class="h-10 text-sm font-mono"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.mac_address" />
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- TAB 3: PENGADAAN & FINANSIAL (PROCUREMENT) -->
                <!-- ============================================== -->
                <div v-show="activeTab === 'procurement'" class="space-y-4 animate-in fade-in-50 duration-200">
                    <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-3.5 dark:border-amber-900/50 dark:bg-amber-950/20 text-xs text-amber-900 dark:text-amber-300 flex items-center justify-between">
                        <span>💰 Pencatatan nilai investasi pengadaan (*procurement*), tanggal pembelian, dan masa garansi.</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-amber-200/60 dark:bg-amber-900 px-2 py-0.5 rounded">
                            Langkah 3 dari 4
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <!-- Tanggal Pembelian / Pengadaan -->
                        <div class="space-y-1.5">
                            <Label for="purchase_date" class="text-xs font-semibold">
                                Tanggal Pengadaan / Pembelian
                            </Label>
                            <Input
                                id="purchase_date"
                                type="date"
                                v-model="form.purchase_date"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.purchase_date" />
                        </div>

                        <!-- Harga Pembelian (Procurement Cost) -->
                        <div class="space-y-1.5">
                            <Label for="purchase_price" class="text-xs font-semibold flex items-center justify-between">
                                <span>Nilai Pembelian (Rp)</span>
                                <span class="text-[11px] font-bold text-cyan-600 dark:text-cyan-400">
                                    {{ formatRupiah(form.purchase_price) }}
                                </span>
                            </Label>
                            <Input
                                id="purchase_price"
                                type="number"
                                min="0"
                                v-model.number="form.purchase_price"
                                placeholder="Contoh: 15000000"
                                class="h-10 text-sm font-mono"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.purchase_price" />
                        </div>

                        <!-- Tanggal Berakhir Garansi -->
                        <div class="space-y-1.5">
                            <Label for="warranty_expiry" class="text-xs font-semibold">
                                Akhir Masa Garansi Pabrik
                            </Label>
                            <Input
                                id="warranty_expiry"
                                type="date"
                                v-model="form.warranty_expiry"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.warranty_expiry" />
                        </div>

                        <!-- End of Life (Perkiraan Afkir) -->
                        <div class="space-y-1.5">
                            <Label for="end_of_life" class="text-xs font-semibold">
                                Estimasi Akhir Masa Pakai (EOL)
                            </Label>
                            <Input
                                id="end_of_life"
                                type="date"
                                v-model="form.end_of_life"
                                class="h-10 text-sm"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.end_of_life" />
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- TAB 4: STATUS OPERASIONAL & LOKASI -->
                <!-- ============================================== -->
                <div v-show="activeTab === 'status'" class="space-y-4 animate-in fade-in-50 duration-200">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-900/50 text-xs text-muted-foreground flex items-center justify-between">
                        <span>📍 Tentukan kondisi fisik, status siklus hidup perangkat, dan lokasi ruangan/gedung.</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded">
                            Langkah 4 dari 4
                        </span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <!-- Kondisi Fisik -->
                        <div class="space-y-1.5">
                            <Label for="condition" class="text-xs font-semibold">
                                Kondisi Fisik <span class="text-rose-500">*</span>
                            </Label>
                            <select
                                id="condition"
                                v-model="form.condition"
                                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm focus:ring-2 focus:ring-cyan-500"
                                required
                                :disabled="form.processing"
                            >
                                <option value="good">🟢 Baik (Normal / Siap Pakai)</option>
                                <option value="fair">🟡 Cukup (Ada tanda pemakaian/minor)</option>
                                <option value="damaged">🔴 Rusak (Perlu Servis/Penggantian)</option>
                            </select>
                            <InputError :message="form.errors.condition" />
                        </div>

                        <!-- Status Siklus Hidup Aset -->
                        <div class="space-y-1.5">
                            <Label for="status" class="text-xs font-semibold">
                                Status Siklus Hidup Aset <span class="text-rose-500">*</span>
                            </Label>
                            <select
                                id="status"
                                v-model="form.status"
                                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm focus:ring-2 focus:ring-cyan-500 font-medium"
                                required
                                :disabled="form.processing"
                            >
                                <option value="available">🟢 Tersedia di Gudang IT (In Stock)</option>
                                <option value="assigned">🔵 Sedang Digunakan Karyawan (In Use)</option>
                                <option value="maintenance">🟠 Dalam Perawatan / Servis (Maintenance)</option>
                                <option value="procurement">🟣 Tahap Pengadaan / Dipesan (Procurement)</option>
                                <option value="retired">⚪ Afkir / Tidak Digunakan (Retired)</option>
                            </select>
                            <InputError :message="form.errors.status" />
                        </div>

                        <!-- Lokasi Gedung / Ruangan -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <Label for="location_id" class="text-xs font-semibold">
                                Lokasi Penempatan (Gedung / Ruangan)
                            </Label>
                            <select
                                id="location_id"
                                v-model="form.location_id"
                                class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm focus:ring-2 focus:ring-cyan-500"
                                :disabled="form.processing"
                            >
                                <option value="">-- Pilih Lokasi Gedung / Ruangan --</option>
                                <option
                                    v-for="loc in props.locations"
                                    :key="loc.id"
                                    :value="loc.id"
                                >
                                    {{ loc.location_name }}
                                </option>
                            </select>
                            <InputError :message="form.errors.location_id" />
                        </div>

                        <!-- Catatan Tambahan -->
                        <div class="space-y-1.5 sm:col-span-2">
                            <Label for="notes" class="text-xs font-semibold">Catatan Internal IT</Label>
                            <Textarea
                                id="notes"
                                v-model="form.notes"
                                placeholder="Informasi tambahan perolehan aset, kelengkapan aksesoris, atau riwayat khusus..."
                                rows="2"
                                class="text-sm resize-none"
                                :disabled="form.processing"
                            />
                            <InputError :message="form.errors.notes" />
                        </div>

                        <!-- Lampiran Foto / Invoice -->
                        <div class="space-y-2 sm:col-span-2">
                            <Label for="attachments" class="text-xs font-semibold flex items-center gap-1.5">
                                <IconPaperclip class="size-4 text-cyan-600 dark:text-cyan-400" />
                                <span>Lampiran Foto Aset / Dokumen Invoice Pembelian</span>
                            </Label>

                            <input
                                ref="fileInput"
                                id="attachments"
                                type="file"
                                multiple
                                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                                class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 dark:file:bg-cyan-950 dark:file:text-cyan-300 border border-input rounded-md p-1"
                                :disabled="form.processing"
                                @change="handleFileChange"
                            />
                            <p class="text-[11px] text-muted-foreground">
                                Format: JPG, PNG, PDF (Maks 5 file @ 5MB).
                            </p>

                            <!-- File List Preview -->
                            <div v-if="form.attachments.length" class="space-y-1.5 pt-1">
                                <div
                                    v-for="(file, index) in form.attachments"
                                    :key="index"
                                    class="flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 p-2 text-xs dark:border-slate-800 dark:bg-slate-900"
                                >
                                    <span class="truncate max-w-[80%] font-medium text-foreground">
                                        {{ file.name }}
                                    </span>
                                    <button
                                        type="button"
                                        class="text-rose-500 hover:text-rose-700 text-xs font-semibold"
                                        @click="removeAttachment(index)"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Modal Footer with Step Switching -->
            <DialogFooter class="p-4 px-6 border-t bg-slate-50 dark:bg-slate-900/60 flex items-center justify-between sm:justify-between w-full">
                <!-- Previous Button -->
                <div>
                    <Button
                        v-if="activeTab !== 'identity'"
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="
                            activeTab =
                                activeTab === 'status'
                                    ? 'procurement'
                                    : activeTab === 'procurement'
                                    ? 'specs'
                                    : 'identity'
                        "
                        class="text-xs h-9 gap-1"
                    >
                        <IconArrowLeft class="size-3.5" />
                        Sebelumnya
                    </Button>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex items-center gap-2">
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        @click="emit('update:open', false)"
                        :disabled="form.processing"
                        class="text-xs h-9"
                    >
                        Batal
                    </Button>

                    <Button
                        v-if="activeTab !== 'status'"
                        type="button"
                        size="sm"
                        @click="
                            activeTab =
                                activeTab === 'identity'
                                    ? 'specs'
                                    : activeTab === 'specs'
                                    ? 'procurement'
                                    : 'status'
                        "
                        class="text-xs h-9 bg-slate-800 hover:bg-slate-900 text-white gap-1 dark:bg-slate-700 dark:hover:bg-slate-600"
                    >
                        Selanjutnya
                        <IconArrowRight class="size-3.5" />
                    </Button>

                    <Button
                        v-else
                        type="button"
                        size="sm"
                        @click="submit"
                        :disabled="form.processing"
                        class="text-xs h-9 bg-cyan-600 hover:bg-cyan-700 text-white gap-1.5 shadow-sm"
                    >
                        <IconCheck class="size-4" />
                        {{ form.processing ? "Menyimpan..." : props.mode === "create" ? "Simpan Aset Baru" : "Perbarui Aset" }}
                    </Button>
                </div>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
