<script setup>
import { ref, computed, watch } from "vue";
import { Head } from "@inertiajs/vue3";

import AppLayout from "@/Layouts/AppLayout.vue";
import Banner from "@/Components/Banner.vue";
import BreadcrumbHeader from "@/Components/BreadcrumbHeader.vue";
import HeaderTitle from "@/Components/HeaderTitle.vue";

import { Button } from "@/Components/ui/button";
import { Card, CardHeader } from "@/Components/ui/card";
import { IconCategory, IconPlus } from "@tabler/icons-vue";

import AssetTabs from "@/Components/Asset/AssetTabs.vue";
import AssetTab from "./Tabs/AssetTab.vue";
import CategoryTab from "./Tabs/CategoryTab.vue";
import LocationTab from "./Tabs/LocationTab.vue";

// Modals
import CreateModalAsset from "./Create.vue";
import CreateModalCategory from "./Category/Create.vue";
import CreateModalLocation from "./Location/Create.vue";

defineOptions({
    layout: AppLayout,
});

const props = defineProps({
    assets: {
        type: Object,
        default: () => ({
            data: [],
            meta: {},
            links: [],
        }),
    },

    categories: {
        type: Object,
        default: () => ({
            data: [],
            meta: {},
            links: [],
        }),
    },

    locations: {
        type: Object,
        default: () => ({
            data: [],
            meta: {},
            links: [],
        }),
    },

    pageSettings: {
        type: Object,
        required: true,
    },

    items: {
        type: Array,
        default: () => [],
    },

    state: {
        type: Object,
        default: () => ({}),
    },
});

const categories = computed(() => props.categories?.data ?? []);
const locations = computed(() => props.locations?.data ?? []);

// Initialize activeTab from URL search query or state
const getInitialTab = () => {
    if (typeof window !== "undefined") {
        const urlParams = new URLSearchParams(window.location.search);
        const urlTab = urlParams.get("tab");
        if (urlTab && ["asset", "category", "location"].includes(urlTab)) return urlTab;
    }
    return props.state?.tab || "asset";
};

const activeTab = ref(getInitialTab());

watch(
    () => props.state?.tab,
    (newTab) => {
        if (newTab && newTab !== activeTab.value) {
            activeTab.value = newTab;
        }
    },
);

const onTabChange = (newTab) => {
    activeTab.value = newTab;
    if (typeof window !== "undefined") {
        const url = new URL(window.location.href);
        url.searchParams.set("tab", newTab);
        url.searchParams.delete("search");
        url.searchParams.delete("page");
        window.history.replaceState({}, "", url);
    }
};

// 1. Asset Modal
const showAssetModal = ref(false);
const assetMode = ref("create");
const selectedAsset = ref(null);

const openAssetModal = () => {
    assetMode.value = "create";
    selectedAsset.value = null;
    showAssetModal.value = true;
};

const editAsset = (asset) => {
    assetMode.value = "edit";
    selectedAsset.value = asset;
    showAssetModal.value = true;
};

// 2. Category Modal
const showCategoryModal = ref(false);
const categoryMode = ref("create");
const selectedCategory = ref(null);

const openCategoryModal = () => {
    categoryMode.value = "create";
    selectedCategory.value = null;
    showCategoryModal.value = true;
};

const editCategory = (category) => {
    categoryMode.value = "edit";
    selectedCategory.value = category;
    showCategoryModal.value = true;
};

// 3. Location Modal
const showLocationModal = ref(false);
const locationMode = ref("create");
const selectedLocation = ref(null);

const openLocationModal = () => {
    locationMode.value = "create";
    selectedLocation.value = null;
    showLocationModal.value = true;
};

const editLocation = (location) => {
    locationMode.value = "edit";
    selectedLocation.value = location;
    showLocationModal.value = true;
};
</script>

<template>
    <div class="flex w-full flex-col gap-y-6 pb-32">
        <Head title="Asset Management" />

        <!-- Breadcrumb -->
        <BreadcrumbHeader :items="props.items" />

        <!-- Banner -->
        <Banner
            :title="props.pageSettings.banner.title"
            :sub-title="props.pageSettings.banner.subtitle"
        />

        <!-- Main Card -->
        <Card class="overflow-hidden">
            <CardHeader class="p-0">
                <!-- Header -->
                <div
                    class="flex flex-col items-start justify-between gap-y-4 p-4 lg:flex-row lg:items-center"
                >
                    <HeaderTitle
                        :title="props.pageSettings.title"
                        :sub-title="props.pageSettings.subtitle"
                        :icon="IconCategory"
                    />

                    <!-- Tombol Tambah Aset -->
                    <Button
                        v-if="activeTab === 'asset'"
                        variant="cyan"
                        size="xl"
                        @click="openAssetModal"
                    >
                        <IconPlus class="size-4" />
                        Tambah Aset
                    </Button>

                    <!-- Tombol Tambah Kategori -->
                    <Button
                        v-else-if="activeTab === 'category'"
                        variant="cyan"
                        size="xl"
                        @click="openCategoryModal"
                    >
                        <IconPlus class="size-4" />
                        Tambah Kategori
                    </Button>

                    <!-- Tombol Tambah Lokasi -->
                    <Button
                        v-else-if="activeTab === 'location'"
                        variant="cyan"
                        size="xl"
                        @click="openLocationModal"
                    >
                        <IconPlus class="size-4" />
                        Tambah Lokasi
                    </Button>
                </div>

                <!-- Navigasi Tabs (Daftar Aset, Kategori, Lokasi) -->
                <div class="px-4 pb-3">
                    <AssetTabs
                        :model-value="activeTab"
                        @update:model-value="onTabChange"
                    />
                </div>
            </CardHeader>

            <!-- 1. Daftar Aset -->
            <AssetTab
                v-if="activeTab === 'asset'"
                :assets="props.assets"
                :categories="categories"
                :state="props.state"
                @edit="editAsset"
            />

            <!-- 2. Kategori Aset -->
            <CategoryTab
                v-else-if="activeTab === 'category'"
                :categories="props.categories"
                :state="props.state"
                @edit="editCategory"
            />

            <!-- 3. Lokasi Aset -->
            <LocationTab
                v-else-if="activeTab === 'location'"
                :locations="props.locations"
                :state="props.state"
                @edit="editLocation"
            />
        </Card>

        <!-- ================================== -->
        <!-- MODALS -->
        <!-- ================================== -->

        <!-- Modal Tambah/Edit Aset -->
        <CreateModalAsset
            v-model:open="showAssetModal"
            :mode="assetMode"
            :asset="selectedAsset"
            :categories="categories"
            :locations="locations"
        />

        <!-- Modal Tambah/Edit Kategori -->
        <CreateModalCategory
            v-model:open="showCategoryModal"
            :mode="categoryMode"
            :category="selectedCategory"
        />

        <!-- Modal Tambah/Edit Lokasi -->
        <CreateModalLocation
            v-model:open="showLocationModal"
            :mode="locationMode"
            :location="selectedLocation"
        />
    </div>
</template>
