<script setup>
import { computed, ref, watch } from "vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    IconLayoutSidebarLeftCollapse,
    IconLayoutSidebarLeftExpand,
    IconLogout,
    IconUser,
    IconChevronDown,
    IconBell,
    IconSettings,
    IconInfoCircle,
    IconAlertTriangle,
    IconCircleCheck,
    IconClockHour4,
    IconTicket,
    IconCheck,
} from "@tabler/icons-vue";

import { Avatar, AvatarFallback, AvatarImage } from "@/Components/ui/avatar";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from "@/Components/ui/dropdown-menu";
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from "@/Components/ui/tooltip";

// ============================
// Props & Emits
// ============================
const props = defineProps({
    collapsed: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(["toggle-sidebar"]);

// ============================
// Auth user
// ============================
const page = usePage();
const auth = computed(() => page.props.auth?.user ?? null);
const authRoles = computed(() => page.props.auth?.roles ?? []);

const userInitials = computed(() => {
    const name = auth.value?.name ?? "U";
    return name
        .split(" ")
        .slice(0, 2)
        .map((n) => n[0])
        .join("")
        .toUpperCase();
});

const userLabel = computed(() => {
    const nup = auth.value?.employee?.nup;
    return nup ? `NUP. ${nup}` : auth.value?.email ?? "-";
});

const userRole = computed(() => {
    if (authRoles.value.length === 0) return "Pengguna";
    return authRoles.value[0];
});

// ============================
// Notifikasi Live (Database via Inertia Props)
// ============================
const notifOpen = ref(false);
const notifications = ref([]);
const unreadCount = ref(0);

const styleByType = (type) => {
    switch (type) {
        case "ticket":
            return {
                badgeClass: "bg-cyan-100 text-cyan-700 dark:bg-cyan-950/60 dark:text-cyan-300",
                icon: IconTicket,
                iconColor: "text-cyan-500",
            };
        case "warning":
            return {
                badgeClass: "bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300",
                icon: IconAlertTriangle,
                iconColor: "text-amber-500",
            };
        case "danger":
            return {
                badgeClass: "bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300",
                icon: IconAlertTriangle,
                iconColor: "text-rose-500",
            };
        case "success":
            return {
                badgeClass: "bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300",
                icon: IconCircleCheck,
                iconColor: "text-emerald-500",
            };
        default:
            return {
                badgeClass: "bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300",
                icon: IconInfoCircle,
                iconColor: "text-blue-500",
            };
    }
};

watch(
    () => page.props.notifications,
    (incoming) => {
        const items = incoming?.items ?? [];
        notifications.value = items.map((item) => ({
            ...item,
            ...styleByType(item.type),
        }));
        unreadCount.value = incoming?.unread_count ?? items.filter((n) => !n.read).length;
    },
    { immediate: true, deep: true },
);

const markAllRead = async () => {
    notifications.value.forEach((n) => {
        n.read = true;
    });
    unreadCount.value = 0;

    try {
        await window.axios.post(route("notifications.read-all"));
    } catch {
        // Abaikan jika gagal sinkronisasi jaringan sementara
    }
};

const handleNotifClick = async (notif) => {
    if (!notif.read) {
        notif.read = true;
        unreadCount.value = Math.max(0, unreadCount.value - 1);

        try {
            const res = await window.axios.patch(route("notifications.read", notif.id));
            if (typeof res.data?.unread_count === "number") {
                unreadCount.value = res.data.unread_count;
            }
        } catch {
            // Abaikan error jaringan sementara
        }
    }

    if (notif.url) {
        notifOpen.value = false;
        router.visit(notif.url);
    }
};

// ============================
// Logout
// ============================
const logout = () => {
    router.post(route("logout"));
};
</script>

<template>
    <TooltipProvider :delay-duration="300">
        <header
            class="fixed top-0 right-0 z-40 hidden h-14 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-xs transition-[left] duration-300 ease-in-out dark:border-border dark:bg-background lg:flex"
            :class="collapsed ? 'left-[72px]' : 'left-72'"
        >
            <!-- ======================== -->
            <!-- KIRI: Toggle Sidebar -->
            <!-- ======================== -->
            <div class="flex items-center">
                <Tooltip>
                    <TooltipTrigger as-child>
                        <button
                            type="button"
                            class="flex size-8 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-cyan-600 dark:text-muted-foreground dark:hover:bg-muted dark:hover:text-cyan-400"
                            @click="emit('toggle-sidebar')"
                            :aria-label="
                                collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'
                            "
                        >
                            <IconLayoutSidebarLeftExpand
                                v-if="collapsed"
                                class="size-5"
                            />
                            <IconLayoutSidebarLeftCollapse
                                v-else
                                class="size-5"
                            />
                        </button>
                    </TooltipTrigger>
                    <TooltipContent side="bottom">
                        {{ collapsed ? "Perluas sidebar" : "Ciutkan sidebar" }}
                    </TooltipContent>
                </Tooltip>
            </div>

            <!-- ======================== -->
            <!-- KANAN: Notif + User -->
            <!-- ======================== -->
            <div class="flex items-center gap-2">
                <!-- ============================ -->
                <!-- DROPDOWN NOTIFIKASI -->
                <!-- ============================ -->
                <DropdownMenu v-model:open="notifOpen" :modal="false">
                    <DropdownMenuTrigger as-child>
                        <button
                            type="button"
                            class="relative flex size-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-cyan-600 focus:outline-hidden dark:text-muted-foreground dark:hover:bg-muted dark:hover:text-cyan-400"
                            :class="{ 'bg-slate-100 text-cyan-600 dark:bg-muted dark:text-cyan-400': notifOpen }"
                            aria-label="Lihat Notifikasi"
                            title="Notifikasi"
                        >
                            <IconBell class="size-5" />
                            <!-- Badge jumlah belum dibaca -->
                            <span
                                v-if="unreadCount > 0"
                                class="absolute top-1 right-1 flex size-4 items-center justify-center rounded-full bg-cyan-500 text-[10px] font-bold text-white shadow-xs"
                            >
                                {{ unreadCount }}
                            </span>
                        </button>
                    </DropdownMenuTrigger>

                    <DropdownMenuContent
                        class="w-80 p-0 sm:w-96 shadow-lg border border-border"
                        align="end"
                        :side-offset="8"
                    >
                        <!-- Header Notifikasi -->
                        <div
                            class="flex items-center justify-between border-b border-border/70 px-4 py-3 bg-slate-50/60 dark:bg-muted/40"
                        >
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-foreground">
                                    Notifikasi
                                </span>
                                <span
                                    v-if="unreadCount > 0"
                                    class="rounded-full bg-cyan-100 px-2 py-0.5 text-[11px] font-semibold text-cyan-700 dark:bg-cyan-950/70 dark:text-cyan-300"
                                >
                                    {{ unreadCount }} Baru
                                </span>
                            </div>
                            <button
                                v-if="unreadCount > 0"
                                type="button"
                                class="flex items-center gap-1 text-xs font-medium text-cyan-600 transition-colors hover:text-cyan-700 hover:underline dark:text-cyan-400"
                                @click.stop="markAllRead"
                            >
                                <IconCheck class="size-3.5" />
                                <span>Tandai semua dibaca</span>
                            </button>
                        </div>

                        <!-- Daftar Notifikasi -->
                        <div class="max-h-80 overflow-y-auto divide-y divide-border/50">
                            <div
                                v-if="notifications.length === 0"
                                class="flex flex-col items-center justify-center gap-2 py-10 text-muted-foreground"
                            >
                                <IconBell class="size-8 opacity-30" />
                                <p class="text-xs">Belum ada notifikasi terbaru</p>
                            </div>

                            <div
                                v-for="notif in notifications"
                                :key="notif.id"
                                class="flex cursor-pointer items-start gap-3 p-3.5 transition-colors hover:bg-slate-50 dark:hover:bg-muted/50"
                                :class="{
                                    'bg-cyan-50/40 dark:bg-cyan-950/20': !notif.read,
                                }"
                                @click="handleNotifClick(notif)"
                            >
                                <!-- Icon Status -->
                                <div
                                    class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-white shadow-xs border border-border/60 dark:bg-background"
                                >
                                    <component
                                        :is="notif.icon"
                                        class="size-4.5"
                                        :class="notif.iconColor"
                                    />
                                </div>

                                <!-- Konten Pesan -->
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-1 mb-1">
                                        <span
                                            class="inline-flex rounded-sm px-1.5 py-0.5 text-[10px] font-medium"
                                            :class="notif.badgeClass"
                                        >
                                            {{ notif.badge }}
                                        </span>
                                        <span
                                            class="flex items-center gap-1 text-[11px] text-muted-foreground shrink-0"
                                        >
                                            <IconClockHour4 class="size-3" />
                                            {{ notif.time }}
                                        </span>
                                    </div>

                                    <p
                                        class="text-xs font-semibold text-foreground line-clamp-1"
                                    >
                                        {{ notif.title }}
                                    </p>
                                    <p
                                        class="mt-0.5 text-[11px] text-muted-foreground line-clamp-2"
                                    >
                                        {{ notif.desc }}
                                    </p>
                                </div>

                                <!-- Titik Belum Dibaca -->
                                <div class="mt-2 flex shrink-0 items-center">
                                    <span
                                        v-if="!notif.read"
                                        class="size-2 rounded-full bg-cyan-500 ring-2 ring-cyan-200 dark:ring-cyan-900"
                                    ></span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Notifikasi -->
                        <div
                            v-if="notifications.length > 0"
                            class="border-t border-border/70 p-2 text-center bg-slate-50/40 dark:bg-muted/20"
                        >
                            <span
                                class="text-xs text-muted-foreground"
                            >
                                Menampilkan {{ notifications.length }} notifikasi terbaru
                            </span>
                        </div>
                    </DropdownMenuContent>
                </DropdownMenu>

                <!-- Divider pemisah -->
                <div class="h-5 w-px bg-slate-200 dark:bg-border"></div>

                <!-- ============================ -->
                <!-- DROPDOWN USER PROFILE -->
                <!-- ============================ -->
                <DropdownMenu :modal="false">
                    <DropdownMenuTrigger as-child>
                        <button
                            type="button"
                            class="flex items-center gap-2 rounded-lg px-2 py-1.5 transition-colors hover:bg-slate-100 focus:outline-hidden dark:hover:bg-muted"
                        >
                            <!-- Avatar User -->
                            <Avatar class="size-7">
                                <AvatarImage :src="auth?.avatar" />
                                <AvatarFallback
                                    class="bg-cyan-500 text-xs font-bold text-white"
                                >
                                    {{ userInitials }}
                                </AvatarFallback>
                            </Avatar>

                            <!-- Nama & NUP -->
                            <div class="hidden flex-col text-left sm:flex">
                                <span
                                    class="max-w-[130px] truncate text-xs font-semibold text-slate-800 dark:text-foreground"
                                >
                                    {{ auth?.name ?? "Pengguna" }}
                                </span>
                                <span
                                    class="max-w-[130px] truncate font-mono text-[10px] text-slate-500 dark:text-muted-foreground"
                                >
                                    {{ userLabel }}
                                </span>
                            </div>

                            <IconChevronDown
                                class="size-3.5 text-slate-400 dark:text-muted-foreground"
                            />
                        </button>
                    </DropdownMenuTrigger>

                    <DropdownMenuContent
                        class="w-56 shadow-lg border border-border"
                        align="end"
                        :side-offset="8"
                    >
                        <!-- Header info user -->
                        <DropdownMenuLabel class="pb-2">
                            <div class="flex items-center gap-2.5">
                                <Avatar class="size-9 shrink-0">
                                    <AvatarImage :src="auth?.avatar" />
                                    <AvatarFallback
                                        class="bg-cyan-500 text-sm font-bold text-white"
                                    >
                                        {{ userInitials }}
                                    </AvatarFallback>
                                </Avatar>
                                <div class="min-w-0">
                                    <p
                                        class="truncate text-sm font-semibold text-foreground"
                                    >
                                        {{ auth?.name ?? "Pengguna" }}
                                    </p>
                                    <p
                                        class="truncate font-mono text-[11px] text-muted-foreground"
                                    >
                                        {{ userLabel }}
                                    </p>
                                    <p
                                        v-if="authRoles.length"
                                        class="mt-0.5 truncate text-[10px] capitalize font-medium text-cyan-600 dark:text-cyan-400"
                                    >
                                        {{ userRole }}
                                    </p>
                                </div>
                            </div>
                        </DropdownMenuLabel>

                        <DropdownMenuSeparator />

                        <DropdownMenuGroup>
                            <DropdownMenuItem as-child>
                                <Link
                                    :href="route('profile.edit')"
                                    class="flex w-full cursor-pointer items-center gap-2"
                                >
                                    <IconUser
                                        class="size-4 text-muted-foreground"
                                    />
                                    <span>Profil Saya</span>
                                </Link>
                            </DropdownMenuItem>

                            <DropdownMenuItem as-child>
                                <Link
                                    :href="route('profile.edit')"
                                    class="flex w-full cursor-pointer items-center gap-2"
                                >
                                    <IconSettings
                                        class="size-4 text-muted-foreground"
                                    />
                                    <span>Pengaturan Akun</span>
                                </Link>
                            </DropdownMenuItem>
                        </DropdownMenuGroup>

                        <DropdownMenuSeparator />

                        <DropdownMenuItem
                            class="flex cursor-pointer items-center gap-2 text-rose-600 focus:bg-rose-50 focus:text-rose-600 dark:text-rose-400 dark:focus:bg-rose-950/30 dark:focus:text-rose-400"
                            @click="logout"
                        >
                            <IconLogout class="size-4" />
                            <span>Keluar</span>
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenu>
            </div>
        </header>
    </TooltipProvider>
</template>
