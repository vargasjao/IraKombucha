<template>
    <div class="w-[200px] transition-all bg-green-700 text-white py-4 px-2">
        <router-link
            :to="{ name: 'app.products' }"
            class="flex items-center p-2 rounded transition-colors hover:bg-black/30"
        >
            <span class="mr-2 text-gray-300">
                <ViewListIcon class="w-5" />
            </span>
            <span class="text-xs"> Produtos </span>
        </router-link>
    </div>
</template>

<script setup>
import {
    HomeIcon,
    UsersIcon,
    ViewListIcon,
    ChartBarIcon,
} from "@heroicons/vue/outline";
</script>

<style scoped></style>
