<script setup>
import { CheckCircle2 } from "lucide-vue-next";

defineProps({
    settings: {
        type: Object,
        default: () => ({
            title: "Selamat Datang, Dina! 👋",
            subtitle: "Berikut ringkasan layanan IT di PT XYZ hari ini.",
        }),
    },
});
</script>

<template>
    <div
        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-cyan-600 via-cyan-500 to-teal-400 p-6 text-white shadow-sm sm:p-7"
    >
        <div class="relative z-10 flex max-w-xl flex-col">
            <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                {{ settings?.title ?? "Selamat Datang, Dina! 👋" }}
            </h1>
            <p class="mt-1.5 text-sm font-normal text-white/95">
                {{ settings?.subtitle ?? "Berikut ringkasan layanan IT di PT XYZ hari ini." }}
            </p>
        </div>

        <!-- Sleek Laptop Vector Illustration -->
        <div
            class="pointer-events-none absolute -bottom-1 right-8 hidden items-end md:flex"
        >
            <div class="relative flex items-end">
                <!-- Laptop Screen -->
                <div
                    class="relative flex h-24 w-40 flex-col items-center justify-center rounded-t-xl border border-white/40 bg-white/20 p-2 shadow-lg backdrop-blur-md"
                >
                    <div
                        class="flex size-10 items-center justify-center rounded-lg bg-white shadow-sm"
                    >
                        <CheckCircle2 class="size-6 text-cyan-600" />
                    </div>
                    <div class="absolute bottom-0 h-1 w-full bg-white/40"></div>
                </div>
                <!-- Laptop Base -->
                <div
                    class="absolute -bottom-1 -left-3 h-2 w-46 rounded-full bg-white/60 shadow"
                ></div>
                <!-- Small Potted Plant Accent -->
                <div class="ml-4 mb-1 flex flex-col items-center">
                    <div class="size-5 rounded-full bg-teal-200/90 shadow-xs"></div>
                    <div class="h-4 w-3.5 rounded-b-md bg-white/60"></div>
                </div>
            </div>
        </div>
    </div>
</template>
