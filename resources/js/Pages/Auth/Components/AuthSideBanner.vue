<script setup>
import {
    IconHeadset,
    IconTicket,
    IconDeviceLaptop,
    IconCheck,
    IconClock,
    IconShieldCheck,
    IconPhone,
} from "@tabler/icons-vue";

defineProps({
    title: {
        type: String,
        default: "Dukungan Teknis & Aset IT Terpadu",
    },
    subtitle: {
        type: String,
        default: "Portal resmi pelaporan gangguan, permohonan fasilitas teknologi informasi, dan monitoring tiket layanan.",
    },
});
</script>

<template>
    <div
        class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-cyan-600 via-cyan-700 to-slate-900 p-8 text-white md:flex lg:p-10"
    >
        <!-- Background decorative ambient circles -->
        <div
            class="pointer-events-none absolute -right-20 -top-20 size-72 rounded-full bg-cyan-400/20 blur-3xl"
        ></div>
        <div
            class="pointer-events-none absolute -bottom-20 -left-20 size-72 rounded-full bg-blue-500/20 blur-3xl"
        ></div>

        <!-- Header / Badge -->
        <div class="relative z-10">
            <div
                class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-medium text-cyan-100 backdrop-blur-md"
            >
                <IconHeadset class="size-4 text-cyan-300" />
                <span>IT Service Management Portal</span>
            </div>

            <h2 class="mt-4 text-2xl font-bold leading-tight tracking-tight lg:text-3xl">
                {{ title }}
            </h2>

            <p class="mt-2.5 text-sm leading-relaxed text-cyan-100/90">
                {{ subtitle }}
            </p>
        </div>

        <!-- Floating Mock Ticket Card -->
        <div class="relative z-10 my-6">
            <div
                class="rounded-2xl border border-white/15 bg-white/10 p-5 shadow-2xl backdrop-blur-xl"
            >
                <!-- Card Header -->
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="flex size-7 items-center justify-center rounded-lg bg-cyan-500/30 text-cyan-200">
                            <IconTicket class="size-4" />
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-white">#HD-0258</p>
                            <p class="text-[10px] text-cyan-200">Incident Ticket</p>
                        </div>
                    </div>
                    <span
                        class="rounded-full bg-amber-400/20 px-2.5 py-0.5 text-[11px] font-medium text-amber-300"
                    >
                        Dalam Proses
                    </span>
                </div>

                <!-- Card Body -->
                <div class="pt-3">
                    <p class="text-xs font-medium text-white line-clamp-1">
                        Laptop tidak bisa booting setelah update OS
                    </p>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px] text-cyan-100/80">
                        <span class="rounded bg-white/10 px-2 py-0.5">Hardware</span>
                        <span class="rounded bg-rose-500/20 px-2 py-0.5 text-rose-300 font-medium">Prioritas Tinggi</span>
                        <span class="flex items-center gap-1 text-[10px] text-cyan-200">
                            <IconClock class="size-3" />
                            Target SLA: &lt; 2 Jam
                        </span>
                    </div>
                </div>

                <!-- SLA Mini Banner -->
                <div
                    class="mt-3.5 flex items-center justify-between rounded-xl bg-cyan-950/40 px-3 py-2 text-xs text-cyan-200"
                >
                    <div class="flex items-center gap-1.5 font-medium">
                        <IconShieldCheck class="size-4 text-emerald-400" />
                        <span>SLA Tercapai: 94%</span>
                    </div>
                    <span class="text-[10px] text-cyan-300/80">Respons Cepat</span>
                </div>
            </div>
        </div>

        <!-- Features & Contact Footer -->
        <div class="relative z-10 space-y-4">
            <!-- 3 Feature Points -->
            <div class="grid grid-cols-1 gap-2.5 text-xs text-cyan-100/90">
                <div class="flex items-center gap-2">
                    <div class="flex size-5 shrink-0 items-center justify-center rounded-full bg-cyan-400/20 text-cyan-300">
                        <IconCheck class="size-3" />
                    </div>
                    <span>Pelaporan insiden & permintaan layanan 24/7</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex size-5 shrink-0 items-center justify-center rounded-full bg-cyan-400/20 text-cyan-300">
                        <IconDeviceLaptop class="size-3" />
                    </div>
                    <span>Peminjaman & tracking inventaris aset IT</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex size-5 shrink-0 items-center justify-center rounded-full bg-cyan-400/20 text-cyan-300">
                        <IconClock class="size-3" />
                    </div>
                    <span>Monitoring progress penyelesaian real-time</span>
                </div>
            </div>

            <!-- Help Contact -->
            <div
                class="flex items-center gap-2 rounded-xl border border-white/10 bg-slate-900/40 px-3.5 py-2.5 text-[11px] text-cyan-200/90"
            >
                <IconPhone class="size-4 text-cyan-400 shrink-0" />
                <span>
                    Butuh bantuan darurat? Hubungi IT Helpdesk di <strong>Ext. 1400</strong>
                </span>
            </div>
        </div>
    </div>
</template>
