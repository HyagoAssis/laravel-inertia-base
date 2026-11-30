<script setup>
import { CalendarDays } from 'lucide-vue-next';
import { ref, watch } from 'vue';

defineOptions({ inheritAttrs: false });

const model = defineModel({
    type: String,
    default: '',
});

const props = defineProps({
    id: { type: String, default: undefined },
    required: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
});

const nativeInput = ref(null);
const text = ref('');

function toDisplay(value) {
    const [year, month, day] = String(value ?? '').slice(0, 10).split('-');

    return year && month && day ? `${day}/${month}/${year}` : '';
}

watch(
    model,
    (value) => {
        const display = toDisplay(value);

        if (display !== text.value) {
            text.value = display;
        }
    },
    { immediate: true },
);

function onInput(event) {
    const digits = event.target.value.replace(/\D/g, '').slice(0, 8);

    if (digits.length > 4) {
        text.value = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
    } else if (digits.length > 2) {
        text.value = `${digits.slice(0, 2)}/${digits.slice(2)}`;
    } else {
        text.value = digits;
    }

    if (digits.length === 8) {
        model.value = `${digits.slice(4)}-${digits.slice(2, 4)}-${digits.slice(0, 2)}`;
    } else if (digits.length === 0) {
        model.value = '';
    }
}

function onNativeChange(event) {
    model.value = event.target.value;
}

function openPicker() {
    if (props.disabled) {
        return;
    }

    try {
        nativeInput.value?.showPicker();
    } catch {
        nativeInput.value?.focus();
    }
}
</script>

<template>
    <div class="relative" :class="$attrs.class">
        <input
            :id="id"
            type="text"
            inputmode="numeric"
            placeholder="dd/mm/aaaa"
            :value="text"
            :required="required"
            :disabled="disabled"
            class="block w-full rounded-md border-gray-300 pr-10 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 dark:focus:border-indigo-500 dark:focus:ring-indigo-500"
            @input="onInput"
        />

        <button
            type="button"
            tabindex="-1"
            aria-label="Escolher data"
            :disabled="disabled"
            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 disabled:cursor-not-allowed dark:text-gray-500 dark:hover:text-gray-300"
            @click="openPicker"
        >
            <CalendarDays class="h-5 w-5" />
        </button>

        <input
            ref="nativeInput"
            type="date"
            tabindex="-1"
            aria-hidden="true"
            :value="model"
            :disabled="disabled"
            class="pointer-events-none absolute bottom-0 right-2 h-0 w-0 opacity-0 dark:[color-scheme:dark]"
            @change="onNativeChange"
        />
    </div>
</template>
