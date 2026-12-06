<script setup>
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import NavLink from "@/Components/NavLink.vue";

import { Card, CardContent } from "@/Components/ui/card";
import { Avatar, AvatarFallback, AvatarImage } from "@/Components/ui/avatar";

import { computed, nextTick, ref, watch } from "vue";
import { usePage } from "@inertiajs/vue3";

import {
    IconLayoutDashboard,
    IconShield,
    IconChevronDown,
    IconKey,
    IconUsers,
    IconBriefcase,
    IconTicket,
    IconCategory,
    IconDevices,
    IconClockHour4,
    IconArrowsExchange,
    IconTool,
    IconTruckDelivery,
    IconFileAnalytics,
} from "@tabler/icons-vue";

import { can } from "@/lib/permissions";

const props = defineProps({
    auth: {
        type: Object,
        required: true,
    },

    url: {
        type: String,
        default: "",
    },

    collapsed: {
        type: Boolean,
        default: false,
    },

    collapsible: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(["toggle-collapse"]);

const page = usePage();

// ========================================
// ACCESS MANAGEMENT POPUP
// ========================================

const accessPopupOpen = ref(false);
const accessTriggerRef = ref(null);

const accessPopupStyle = ref({
    top: "0px",
    left: "0px",
});

const toggleAccessPopup = async () => {
    if (accessPopupOpen.value) {
        accessPopupOpen.value = false;
        return;
    }

    await nextTick();

    const rect = accessTriggerRef.value?.getBoundingClientRect();

    if (!rect) return;

    const popupHeight = 150;

    const top = Math.min(
        Math.max(rect.top, 12),
        window.innerHeight - popupHeight - 12,
    );

    accessPopupStyle.value = {
        top: `${top}px`,
        left: `${rect.right + 12}px`,
    };

    accessPopupOpen.value = true;
};

// Tutup popup ketika sidebar kembali dibuka
watch(
    () => props.collapsed,
    (collapsed) => {
        if (!collapsed) {
            accessPopupOpen.value = false;
        }
    },
);

// ========================================
// ROLE & PERMISSION
// ========================================

const isSuperAdmin = computed(() => {
    const roles = page.props.auth?.roles ?? [];

    return roles.includes("Super Admin") || roles.includes("super-admin");
});

const hasPermission = (permission) => {
    return isSuperAdmin.value || can(permission);
};

// ========================================
// SECTION ACCESS COMPUTED
// ========================================

const hasUserManagement = computed(() => {
    return hasPermission("users.view") || hasPermission("employees.view");
});

const hasAccessManagement = computed(() => {
    return hasPermission("roles.view") || hasPermission("permissions.view");
});

const hasTicketManagement = computed(() => {
    return hasPermission("tickets.view") || hasPermission("sla-policies.view");
});

const hasAssetManagement = computed(() => {
    return (
        hasPermission("assets.view") ||
        hasPermission("maintenances.view") ||
        hasPermission("procurements.view")
    );
});

const hasMasterData = computed(() => {
    return hasPermission("categories.view");
});

const accessManagementOpen = ref(
    props.url.startsWith("/roles") || props.url.startsWith("/permissions"),
);

// Buka dropdown otomatis ketika masuk halaman terkait
watch(
    () => props.url,
    (newUrl) => {
        if (newUrl.startsWith("/roles") || newUrl.startsWith("/permissions")) {
            accessManagementOpen.value = true;
        }
    },
);
</script>

<template>
    <nav
        class="flex flex-1 flex-col gap-y-6 overflow-y-auto scrollbar-none pb-8"
        :class="collapsed ? 'items-center' : ''"
    >
        <!-- LOGO -->
        <div
            class="flex w-full shrink-0 items-center"
            :class="collapsed ? 'justify-center' : 'justify-start'"
        >
            <!-- Logo saat sidebar terbuka -->
            <div v-if="!collapsed" class="min-w-0 flex-1">
                <ApplicationLogo :url="route('dashboard')" />
            </div>

            <!-- Icon saat sidebar tertutup -->
            <div
                v-else
                class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-400 via-cyan-500 to-cyan-600 text-white shadow-sm shadow-cyan-500/20"
            >
                <IconTicket class="size-6" />
            </div>
        </div>

        <!-- USER PROFILE -->
        <Card v-if="!collapsed" class="w-full border-border/70 shadow-none">
            <CardContent class="flex items-center gap-3 p-3">
                <Avatar class="shrink-0">
                    <AvatarImage :src="auth?.avatar" />

                    <AvatarFallback>
                        {{ auth?.name?.substring(0, 1) ?? "U" }}
                    </AvatarFallback>
                </Avatar>

                <div class="flex min-w-0 flex-col">
                    <span
                        class="line-clamp-1 text-sm font-medium tracking-tight"
                    >
                        {{ auth?.name }}
                    </span>

                    <span class="line-clamp-1 text-xs text-muted-foreground font-mono">
                        {{ auth?.employee?.nup ? `NUP. ${auth.employee.nup}` : auth?.email }}
                    </span>
                </div>
            </CardContent>
        </Card>

        <!-- USER AVATAR COLLAPSED -->
        <div v-else class="flex w-full justify-center">
            <Avatar class="size-10">
                <AvatarImage :src="auth?.avatar" />

                <AvatarFallback>
                    {{ auth?.name?.substring(0, 1) ?? "U" }}
                </AvatarFallback>
            </Avatar>
        </div>

        <!-- MENU ITEMS -->
        <ul role="list" class="flex w-full flex-1 flex-col gap-y-1">
            <!-- 1. GENERAL / UTAMA -->
            <li
                v-if="!collapsed"
                class="px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
            >
                Utama
            </li>

            <NavLink
                title="Dashboard"
                :url="route('dashboard')"
                :active="url.startsWith('/dashboard') || url === '/'"
                :icon="IconLayoutDashboard"
                :collapsed="collapsed"
            />

            <!-- 2. HELPDESK & LAYANAN IT -->
            <template v-if="hasTicketManagement">
                <li
                    v-if="!collapsed"
                    class="mt-4 px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
                >
                    Layanan Helpdesk
                </li>

                <!-- Semua Tiket -->
                <NavLink
                    v-if="hasPermission('tickets.view')"
                    title="Tiket Layanan"
                    :url="route('tickets.index')"
                    :active="url.startsWith('/tickets')"
                    :icon="IconTicket"
                    :collapsed="collapsed"
                />

                <!-- Kebijakan SLA IT -->
                <NavLink
                    v-if="hasPermission('sla-policies.view')"
                    title="Kebijakan SLA"
                    :url="route('sla-policies.index')"
                    :active="url.startsWith('/sla-policies')"
                    :icon="IconClockHour4"
                    :collapsed="collapsed"
                />
            </template>

            <!-- 3. ASET & INVENTARIS IT -->
            <template v-if="hasAssetManagement">
                <li
                    v-if="!collapsed"
                    class="mt-4 px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
                >
                    Aset & Inventaris
                </li>

                <!-- Daftar Aset IT -->
                <NavLink
                    v-if="hasPermission('assets.view')"
                    title="Daftar Aset IT"
                    :url="route('assets.index')"
                    :active="url.startsWith('/assets')"
                    :icon="IconDevices"
                    :collapsed="collapsed"
                />

                <!-- Peminjaman & Alokasi Aset -->
                <NavLink
                    v-if="hasPermission('assets.view')"
                    title="Alokasi & Peminjaman"
                    :url="route('asset-assignments.index')"
                    :active="url.startsWith('/asset-assignments')"
                    :icon="IconArrowsExchange"
                    :collapsed="collapsed"
                />

                <!-- Log Pemeliharaan / Maintenance -->
                <NavLink
                    v-if="hasPermission('maintenances.view')"
                    title="Pemeliharaan & Servis"
                    :url="route('asset-maintenances.index')"
                    :active="url.startsWith('/asset-maintenances')"
                    :icon="IconTool"
                    :collapsed="collapsed"
                />

                <!-- Pengadaan & Persetujuan (Procurement & Approval) -->
                <NavLink
                    v-if="hasPermission('procurements.view')"
                    title="Pengadaan & Approval"
                    :url="route('procurement-requests.index')"
                    :active="url.startsWith('/procurement-requests')"
                    :icon="IconTruckDelivery"
                    :collapsed="collapsed"
                />
            </template>

            <!-- 4. MASTER DATA -->
            <template v-if="hasMasterData">
                <li
                    v-if="!collapsed"
                    class="mt-4 px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
                >
                    Data Master
                </li>

                <NavLink
                    title="Kategori & Subsistem"
                    :url="route('categories.index')"
                    :active="url.startsWith('/categories')"
                    :icon="IconCategory"
                    :collapsed="collapsed"
                />
            </template>

            <!-- 5. PENGGUNA & SDM -->
            <template v-if="hasUserManagement">
                <li
                    v-if="!collapsed"
                    class="mt-4 px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
                >
                    Pengguna & SDM
                </li>

                <NavLink
                    v-if="hasPermission('employees.view')"
                    title="Pegawai / Karyawan"
                    :url="route('employees.index')"
                    :active="url.startsWith('/employees')"
                    :icon="IconBriefcase"
                    :collapsed="collapsed"
                />

                <NavLink
                    v-if="hasPermission('users.view')"
                    title="Akun Pengguna"
                    :url="route('users.index')"
                    :active="url.startsWith('/users')"
                    :icon="IconUsers"
                    :collapsed="collapsed"
                />
            </template>

            <!-- 6. AKSES & KEAMANAN -->
            <li v-if="hasAccessManagement" class="relative w-full mt-4">
                <div
                    v-if="!collapsed"
                    class="px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
                >
                    Akses & Keamanan
                </div>

                <button
                    ref="accessTriggerRef"
                    type="button"
                    class="flex w-full items-center gap-x-3 rounded-lg px-3 py-2.5 text-sm text-foreground transition-colors hover:bg-muted"
                    :class="collapsed ? 'justify-center px-0' : ''"
                    :title="collapsed ? 'Akses & Peran' : undefined"
                    @click.stop="
                        collapsed
                            ? toggleAccessPopup()
                            : (accessManagementOpen = !accessManagementOpen)
                    "
                >
                    <IconShield class="size-5 shrink-0" />

                    <span v-if="!collapsed" class="flex-1 text-left">
                        Hak Akses (RBAC)
                    </span>

                    <IconChevronDown
                        v-if="!collapsed"
                        class="size-4 shrink-0 transition-transform duration-200"
                        :class="{
                            'rotate-180': accessManagementOpen,
                        }"
                    />
                </button>

                <!-- DROPDOWN SAAT SIDEBAR TERBUKA -->
                <Transition
                    enter-active-class="transition-all duration-200 ease-out"
                    enter-from-class="opacity-0 -translate-y-1"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition-all duration-150 ease-in"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 -translate-y-1"
                >
                    <div
                        v-if="!collapsed && accessManagementOpen"
                        class="ml-8 mt-1 space-y-1"
                    >
                        <NavLink
                            v-if="hasPermission('roles.view')"
                            title="Role Jabatan"
                            :url="route('roles.index')"
                            :active="url.startsWith('/roles')"
                            :icon="IconShield"
                        />

                        <NavLink
                            v-if="hasPermission('permissions.view')"
                            title="Izin Akses (Permissions)"
                            :url="route('permissions.index')"
                            :active="url.startsWith('/permissions')"
                            :icon="IconKey"
                        />
                    </div>
                </Transition>
            </li>

            <!-- 7. LAPORAN & ANALITIK -->
            <template v-if="isSuperAdmin || hasPermission('reports.view')">
                <li
                    v-if="!collapsed"
                    class="mt-4 px-3 pt-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-muted-foreground/80"
                >
                    Laporan & Analitik
                </li>

                <NavLink
                    title="Laporan & Rekapitulasi"
                    :url="route('reports.index')"
                    :active="url.startsWith('/reports')"
                    :icon="IconFileAnalytics"
                    :collapsed="collapsed"
                />
            </template>
        </ul>
    </nav>

    <!-- POPUP ACCESS MANAGEMENT SAAT SIDEBAR COLLAPSED -->
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 translate-x-[-6px] scale-95"
            enter-to-class="opacity-100 translate-x-0 scale-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 translate-x-0 scale-100"
            leave-to-class="opacity-0 translate-x-[-6px] scale-95"
        >
            <div
                v-if="collapsed && accessPopupOpen"
                :style="accessPopupStyle"
                class="fixed z-[9999] w-64 rounded-2xl border border-border bg-background p-3 shadow-xl"
                @click.stop
            >
                <div
                    class="mb-2 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-muted-foreground"
                >
                    Hak Akses (RBAC)
                </div>

                <div class="space-y-1">
                    <NavLink
                        v-if="hasPermission('roles.view')"
                        title="Role Jabatan"
                        :url="route('roles.index')"
                        :active="url.startsWith('/roles')"
                        :icon="IconShield"
                        @click="accessPopupOpen = false"
                    />

                    <NavLink
                        v-if="hasPermission('permissions.view')"
                        title="Izin Akses (Permissions)"
                        :url="route('permissions.index')"
                        :active="url.startsWith('/permissions')"
                        :icon="IconKey"
                        @click="accessPopupOpen = false"
                    />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
