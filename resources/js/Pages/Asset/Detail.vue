<script setup>
import { ref, computed } from "vue";
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import PageHeader from "@/Components/PageHeader.vue";

import AssetSummaryHeader from "@/Components/Asset/Detail/AssetSummaryHeader.vue";
import AssetIdentityCard from "@/Components/Asset/Detail/AssetIdentityCard.vue";
import AssetSpecsCard from "@/Components/Asset/Detail/AssetSpecsCard.vue";
import AssetProcurementCard from "@/Components/Asset/Detail/AssetProcurementCard.vue";
import AssetActiveOwnershipCard from "@/Components/Asset/Detail/AssetActiveOwnershipCard.vue";
import AssetAssignmentHistoryCard from "@/Components/Asset/Detail/AssetAssignmentHistoryCard.vue";
import AssetAttachmentCard from "@/Components/Asset/Detail/AssetAttachmentCard.vue";
import AssetTicketHistoryCard from "@/Components/Asset/Detail/AssetTicketHistoryCard.vue";
import CreateModalAsset from "./Create.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    asset: {
        type: Object,
        required: true,
    },
    pageSettings: {
        type: Object,
        required: true,
    },
    items: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Object,
        default: () => ({ data: [] }),
    },
    locations: {
        type: Object,
        default: () => ({ data: [] }),
    },
});

const assetData = computed(() => props.asset.data || props.asset);
const showEditModal = ref(false);

const goBack = () => {
    router.get(route("assets.index"));
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-7 pb-32">
        <Head :title="`Detail Aset: ${assetData.asset_code} - ${assetData.name}`" />

        <!-- Breadcrumb Header -->
        <BreadcrumbHeader :items="items" />

        <!-- Page Header -->
        <PageHeader
            title="Detail Aset"
            :description="pageSettings.subtitle || 'Lihat informasi lengkap, spesifikasi, dan kepemilikan aset IT.'"
            @back="goBack"
        />

        <!-- Asset Summary Header -->
        <AssetSummaryHeader
            :asset="assetData"
            @edit="showEditModal = true"
        />

        <!-- Main 2-Column Responsive Layout (Standardized with Ticket Detail) -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-5 items-start">
            <!-- Kolom Kiri (Spesifikasi, Identitas, Pengadaan, Lampiran) -->
            <div class="space-y-6 xl:col-span-3 min-w-0 w-full">
                <!-- 1. Identitas Perangkat -->
                <AssetIdentityCard :asset="assetData" />

                <!-- 2. Spesifikasi Teknis -->
                <AssetSpecsCard :specifications="assetData.specifications" />

                <!-- 3. Pengadaan & Garansi (Procurement) -->
                <AssetProcurementCard :asset="assetData" />

                <!-- 4. Lampiran Dokumen & Foto -->
                <AssetAttachmentCard :attachments="assetData.attachments ?? []" />
            </div>

            <!-- Kolom Kanan (Kepemilikan Aktif, Riwayat Alokasi, Tiket Terkait) -->
            <div class="space-y-6 xl:col-span-2 min-w-0 w-full">
                <!-- 5. Pemegang Aset Saat Ini -->
                <AssetActiveOwnershipCard :asset="assetData" />

                <!-- 6. Riwayat Peminjaman -->
                <AssetAssignmentHistoryCard :assignments="assetData.assignments ?? []" />

                <!-- 7. Riwayat Tiket Terkait Aset -->
                <AssetTicketHistoryCard :tickets="assetData.tickets ?? []" />
            </div>
        </div>

        <!-- Inline Reusable Edit Modal -->
        <CreateModalAsset
            v-model:open="showEditModal"
            mode="edit"
            :asset="assetData"
            :categories="categories.data || categories"
            :locations="locations.data || locations"
        />
    </div>
</template>
