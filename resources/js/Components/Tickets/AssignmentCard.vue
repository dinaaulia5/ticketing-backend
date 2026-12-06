<script setup>
import { computed } from "vue";
import { Card, CardContent, CardHeader, CardTitle } from "@/Components/ui/card";
import { Button } from "@/Components/ui/button";
import { IconUsers, IconUserPlus } from "@tabler/icons-vue";
import { can } from "@/lib/permissions";

const props = defineProps({
    assignments: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(["add-pic"]);

const activeAssignments = computed(() => {
    return props.assignments.filter((assignment) => !assignment.unassigned_at);
});

const primary = computed(() => {
    return activeAssignments.value.find(
        (assignment) => assignment.assignment_role === "primary",
    );
});

const supporting = computed(() => {
    return activeAssignments.value.filter(
        (assignment) => assignment.assignment_role === "supporting",
    );
});

const getInitials = (name) => {
    if (!name) return "?";
    return name
        .split(" ")
        .slice(0, 2)
        .map((word) => word.charAt(0))
        .join("")
        .toUpperCase();
};
</script>

<template>
    <Card class="rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-sm overflow-hidden bg-white dark:bg-slate-900">
        <!-- Header -->
        <CardHeader class="px-6 py-4.5 border-b border-slate-200/90 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-850/50">
            <div class="flex items-center justify-between">
                <CardTitle class="flex items-center gap-2.5 text-base font-bold text-slate-900 dark:text-slate-50">
                    <div class="p-1.5 rounded-lg bg-cyan-50 dark:bg-cyan-950/40 text-cyan-600 dark:text-cyan-400 border border-cyan-100 dark:border-cyan-900/50">
                        <IconUsers class="h-4.5 w-4.5" />
                    </div>
                    <span>Penugasan Teknisi (PIC)</span>
                </CardTitle>

                <Button
                    v-if="can('tickets.assign')"
                    type="button"
                    variant="ghost"
                    size="sm"
                    class="h-8 gap-1.5 text-xs text-cyan-600 hover:text-cyan-700 hover:bg-cyan-50 dark:hover:bg-cyan-950/30"
                    @click="emit('add-pic')"
                >
                    <IconUserPlus class="h-4 w-4" />
                    <span>Tugaskan</span>
                </Button>
            </div>
        </CardHeader>

        <!-- Content -->
        <CardContent class="p-6 space-y-5">
            <!-- PIC Utama -->
            <div class="space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                    PIC Utama (Lead)
                </span>

                <div
                    v-if="primary"
                    class="flex items-center justify-between gap-3 p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/30"
                >
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="h-11 w-11 rounded-full bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 flex items-center justify-center font-bold text-sm border border-cyan-500/20 shrink-0">
                            {{ getInitials(primary.technician?.name) }}
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 dark:text-slate-50 truncate">
                                {{ primary.technician?.name }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                {{ primary.technician?.employee?.position || primary.technician?.email || "IT Support Specialist" }}
                            </p>
                        </div>
                    </div>

                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800 shrink-0">
                        Aktif
                    </span>
                </div>

                <div
                    v-else
                    class="flex items-center justify-between p-4 rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/30 text-xs text-slate-500"
                >
                    <span>Belum ada teknisi utama yang ditugaskan.</span>
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        class="h-8 text-xs gap-1.5 border-slate-200 dark:border-slate-700"
                        @click="emit('add-pic')"
                    >
                        <IconUserPlus class="h-3.5 w-3.5" />
                        Pilih PIC
                    </Button>
                </div>
            </div>

            <!-- PIC Pendukung -->
            <div class="space-y-2 border-t border-slate-100 dark:border-slate-800 pt-4">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">
                    Teknisi Pendukung (Supporting)
                </span>

                <div v-if="supporting.length > 0" class="space-y-2.5">
                    <div
                        v-for="item in supporting"
                        :key="item.id"
                        class="flex items-center justify-between p-3 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/20 text-xs"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-8 w-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-semibold text-xs text-slate-700 dark:text-slate-200 shrink-0 border border-slate-200 dark:border-slate-700">
                                {{ getInitials(item.technician?.name) }}
                            </div>
                            <span class="font-medium text-slate-900 dark:text-slate-100 truncate">
                                {{ item.technician?.name }}
                            </span>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">Support</span>
                    </div>
                </div>

                <p v-else class="text-xs text-slate-400 italic">
                    Tidak ada teknisi pendukung tambahan.
                </p>
            </div>
        </CardContent>
    </Card>
</template>
