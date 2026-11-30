<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div
        v-if="page.props.flash.error"
        class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300"
    >
        {{ page.props.flash.error }}
    </div>

    <div
        v-if="page.props.flash.success"
        class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 dark:bg-green-900/30 dark:text-green-300"
    >
        {{ page.props.flash.success }}
    </div>
</template>
