<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    align: {
        type: String,
        default: 'right',
    },
    width: {
        type: String,
        default: '48',
    },
    contentClasses: {
        type: String,
        default: 'py-1 bg-white dark:bg-gray-800',
    },
    teleport: {
        type: Boolean,
        default: false,
    },
});

const open = ref(false);
const trigger = ref(null);
const menuStyle = ref({});

const closeOnEscape = (e) => {
    if (open.value && e.key === 'Escape') {
        open.value = false;
    }
};

function updatePosition() {
    if (!props.teleport || !trigger.value) {
        return;
    }

    const rect = trigger.value.getBoundingClientRect();
    const style = { position: 'fixed', top: `${rect.bottom + 8}px` };

    if (props.align === 'left') {
        style.left = `${rect.left}px`;
    } else {
        style.right = `${window.innerWidth - rect.right}px`;
    }

    menuStyle.value = style;
}

function toggle() {
    open.value = !open.value;

    if (open.value) {
        nextTick(updatePosition);
    }
}

function reposition() {
    if (open.value && props.teleport) {
        updatePosition();
    }
}

onMounted(() => {
    document.addEventListener('keydown', closeOnEscape);
    window.addEventListener('scroll', reposition, true);
    window.addEventListener('resize', reposition);
});

onUnmounted(() => {
    document.removeEventListener('keydown', closeOnEscape);
    window.removeEventListener('scroll', reposition, true);
    window.removeEventListener('resize', reposition);
});

const widthClass = computed(() => {
    return {
        48: 'w-48',
    }[props.width.toString()];
});

const alignmentClasses = computed(() => {
    if (props.align === 'left') {
        return 'ltr:origin-top-left rtl:origin-top-right start-0';
    } else if (props.align === 'right') {
        return 'ltr:origin-top-right rtl:origin-top-left end-0';
    } else {
        return 'origin-top';
    }
});
</script>

<template>
    <div class="relative">
        <div ref="trigger" @click="toggle">
            <slot name="trigger" />
        </div>

        <Teleport v-if="teleport" to="body">
            <div
                v-show="open"
                class="fixed inset-0 z-40"
                @click="open = false"
            ></div>

            <Transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    v-show="open"
                    class="z-50 rounded-md shadow-lg"
                    :class="alignmentClasses"
                    :style="menuStyle"
                    @click="open = false"
                >
                    <div
                        class="rounded-md ring-1 ring-black ring-opacity-5"
                        :class="contentClasses"
                    >
                        <slot name="content" />
                    </div>
                </div>
            </Transition>
        </Teleport>

        <template v-else>
            <!-- Full Screen Dropdown Overlay -->
            <div
                v-show="open"
                class="fixed inset-0 z-40"
                @click="open = false"
            ></div>

            <Transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    v-show="open"
                    class="absolute z-50 mt-2 rounded-md shadow-lg"
                    :class="[widthClass, alignmentClasses]"
                    style="display: none"
                    @click="open = false"
                >
                    <div
                        class="rounded-md ring-1 ring-black ring-opacity-5"
                        :class="contentClasses"
                    >
                        <slot name="content" />
                    </div>
                </div>
            </Transition>
        </template>
    </div>
</template>
