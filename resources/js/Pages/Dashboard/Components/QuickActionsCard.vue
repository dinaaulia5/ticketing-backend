<script setup>
import { Link } from "@inertiajs/vue3";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import { Plus, Monitor, Package, BarChart3 } from "lucide-vue-next";
import { can } from "@/lib/permissions";
</script>

<template>
    <Card
        class="flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
    >
        <CardHeader class="px-6 pt-6 pb-2">
            <CardTitle class="text-sm font-bold tracking-tight text-slate-800 dark:text-foreground">
                Aksi Cepat
            </CardTitle>
        </CardHeader>
        <CardContent class="flex flex-1 flex-col justify-center gap-y-2.5 px-6 pb-6 pt-1">
            <!-- Primary Action: Buat Tiket Baru -->
            <Link
                v-if="can('tickets.create')"
                :href="route('tickets.index')"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-500 to-cyan-600 py-2.5 px-4 text-xs font-semibold text-white shadow-xs transition-all hover:from-cyan-600 hover:to-cyan-700"
            >
                <Plus class="size-4" />
                <span>Buat Tiket Baru</span>
            </Link>

            <!-- Secondary 1: Lihat Daftar Tiket -->
            <Link
                v-if="can('tickets.view')"
                :href="route('tickets.index')"
                class="flex w-full items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-2.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:border-border dark:bg-muted/50 dark:text-foreground dark:hover:bg-muted"
            >
                <Monitor class="size-4 text-cyan-600 dark:text-cyan-400" />
                <span>Pantau Tiket Layanan</span>
            </Link>

            <!-- Secondary 2: Lihat Data Aset -->
            <Link
                v-if="can('assets.view')"
                :href="route('assets.index')"
                class="flex w-full items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-2.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:border-border dark:bg-muted/50 dark:text-foreground dark:hover:bg-muted"
            >
                <Package class="size-4 text-cyan-600 dark:text-cyan-400" />
                <span>Lihat Data Aset</span>
            </Link>

            <!-- Secondary 3: Lihat Laporan -->
            <Link
                v-if="can('reports.view')"
                :href="route('reports.index')"
                class="flex w-full items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-2.5 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:border-border dark:bg-muted/50 dark:text-foreground dark:hover:bg-muted"
            >
                <BarChart3 class="size-4 text-cyan-600 dark:text-cyan-400" />
                <span>Lihat Laporan</span>
            </Link>
        </CardContent>
    </Card>
</template>
