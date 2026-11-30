<script setup>
import { Link } from "@inertiajs/vue3";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import { Badge } from "@/Components/ui/badge";
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from "@/Components/ui/table";
import { ArrowRight } from "lucide-vue-next";

defineProps({
    tickets: {
        type: Array,
        default: () => [
            {
                ticket_number: "HD-0258",
                title: "Laptop tidak bisa nyala",
                category: "Hardware",
                priority: "Tinggi",
                status: "Open",
            },
            {
                ticket_number: "HD-0257",
                title: "Request instalasi Adobe",
                category: "Software",
                priority: "Sedang",
                status: "Dalam Proses",
            },
            {
                ticket_number: "HD-0256",
                title: "Akses VPN tidak terhubung",
                category: "Network",
                priority: "Sedang",
                status: "Dalam Proses",
            },
            {
                ticket_number: "HD-0255",
                title: "Request akun email baru",
                category: "Account",
                priority: "Rendah",
                status: "Selesai",
            },
        ],
    },
});

const getCategoryBadgeClass = (category) => {
    switch (category?.toLowerCase()) {
        case "hardware":
            return "bg-cyan-100 text-cyan-700 hover:bg-cyan-100 border-0";
        case "software":
            return "bg-blue-100 text-blue-700 hover:bg-blue-100 border-0";
        case "network":
            return "bg-teal-100 text-teal-700 hover:bg-teal-100 border-0";
        case "account":
            return "bg-amber-100 text-amber-700 hover:bg-amber-100 border-0";
        default:
            return "bg-slate-100 text-slate-700 hover:bg-slate-100 border-0";
    }
};

const getPriorityBadgeClass = (priority) => {
    switch (priority?.toLowerCase()) {
        case "tinggi":
        case "high":
            return "bg-rose-100 text-rose-700 hover:bg-rose-100 border-0";
        case "sedang":
        case "medium":
            return "bg-amber-100 text-amber-700 hover:bg-amber-100 border-0";
        case "rendah":
        case "low":
            return "bg-emerald-100 text-emerald-700 hover:bg-emerald-100 border-0";
        default:
            return "bg-slate-100 text-slate-700 hover:bg-slate-100 border-0";
    }
};

const getStatusBadgeClass = (status) => {
    switch (status?.toLowerCase()) {
        case "open":
            return "bg-sky-100 text-sky-700 hover:bg-sky-100 border-0";
        case "dalam proses":
        case "in progress":
            return "bg-cyan-100 text-cyan-700 hover:bg-cyan-100 border-0";
        case "selesai":
        case "resolved":
        case "closed":
            return "bg-emerald-100 text-emerald-700 hover:bg-emerald-100 border-0";
        default:
            return "bg-slate-100 text-slate-700 hover:bg-slate-100 border-0";
    }
};
</script>

<template>
    <Card
        class="rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-shadow duration-200 hover:shadow-sm dark:border-border dark:bg-card"
    >
        <CardHeader class="flex flex-row items-center justify-between px-6 pt-6 pb-3">
            <CardTitle class="text-sm font-bold tracking-tight text-slate-800 dark:text-foreground">
                Tiket Terbaru
            </CardTitle>
            <Link
                :href="route('tickets.index')"
                class="inline-flex items-center gap-1 text-xs font-semibold text-cyan-600 hover:text-cyan-700 dark:text-cyan-400"
            >
                <span>Lihat Semua</span>
                <ArrowRight class="size-3.5" />
            </Link>
        </CardHeader>
        <CardContent class="px-3 pb-4 pt-0">
            <div class="overflow-x-auto">
                <Table>
                    <TableHeader>
                        <TableRow class="border-b border-slate-100 text-[11px] text-muted-foreground dark:border-border">
                            <TableHead class="py-2.5 pl-4">#Tiket</TableHead>
                            <TableHead class="py-2.5">Judul</TableHead>
                            <TableHead class="py-2.5">Kategori</TableHead>
                            <TableHead class="py-2.5">Prioritas</TableHead>
                            <TableHead class="py-2.5 pr-4">Status</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow
                            v-for="(ticket, idx) in tickets"
                            :key="idx"
                            class="border-b border-slate-50 text-xs transition-colors hover:bg-slate-50/70 dark:border-border dark:hover:bg-muted/40"
                        >
                            <TableCell class="py-3 pl-4 font-semibold text-slate-700 dark:text-foreground">
                                {{ ticket.ticket_number }}
                            </TableCell>
                            <TableCell class="max-w-[130px] truncate py-3 text-slate-600 dark:text-muted-foreground">
                                {{ ticket.title }}
                            </TableCell>
                            <TableCell class="py-3">
                                <Badge :class="getCategoryBadgeClass(ticket.category)">
                                    {{ ticket.category }}
                                </Badge>
                            </TableCell>
                            <TableCell class="py-3">
                                <Badge :class="getPriorityBadgeClass(ticket.priority)">
                                    {{ ticket.priority }}
                                </Badge>
                            </TableCell>
                            <TableCell class="py-3 pr-4">
                                <Badge :class="getStatusBadgeClass(ticket.status)">
                                    {{ ticket.status }}
                                </Badge>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </CardContent>
    </Card>
</template>
