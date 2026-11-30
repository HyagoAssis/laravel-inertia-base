<script setup>
const model = defineModel({
    type: [String, Number],
    default: '',
});
</script>

<template>
    <select
        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 dark:focus:border-indigo-500 dark:focus:ring-indigo-500"
        v-model="model"
    >
        <slot />
    </select>
</template>
