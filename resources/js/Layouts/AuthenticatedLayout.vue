<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import ApplicationMark from '@/Components/ApplicationMark.vue';
import { useTheme } from '@/Composables/useTheme';
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, LogOut, Moon, PanelLeftClose, PanelLeftOpen, Sun, User } from 'lucide-vue-next';
import { ref } from 'vue';

const { isDark, toggleTheme } = useTheme();

const stored = typeof localStorage !== 'undefined' ? localStorage.getItem('sidebar-collapsed') : null;
const collapsed = ref(stored !== null ? stored === 'true' : (typeof window !== 'undefined' && window.innerWidth < 1024));

function toggleCollapsed() {
    collapsed.value = !collapsed.value;
    localStorage.setItem('sidebar-collapsed', String(collapsed.value));
}

const navItems = [
    { label: 'Dashboard', icon: LayoutDashboard, to: 'dashboard', active: 'dashboard' },
];

const rowBase = 'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition';
const rowActive = 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200';
const rowIdle = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-gray-100';

function rowClass(active) {
    return [rowBase, active ? rowActive : rowIdle, collapsed.value ? 'justify-center' : ''];
}
</script>

<template>
    <div class="flex min-h-screen bg-gray-100 dark:bg-gray-900">
        <aside
            class="sticky top-0 flex h-screen shrink-0 flex-col border-r border-gray-200 bg-white transition-[width] duration-200 dark:border-gray-700 dark:bg-gray-800"
            :class="collapsed ? 'w-16' : 'w-64'"
        >
            <div class="flex h-16 items-center border-b border-gray-200 px-3 dark:border-gray-700" :class="collapsed ? 'justify-center' : 'justify-between'">
                <Link :href="route('dashboard')" class="flex items-center">
                    <ApplicationLogo v-if="!collapsed" class="text-xl" />
                    <ApplicationMark v-else class="h-7 w-7" />
                </Link>
                <button
                    v-if="!collapsed"
                    type="button"
                    class="rounded-md p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:text-gray-500 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Recolher menu"
                    @click="toggleCollapsed"
                >
                    <PanelLeftClose class="h-5 w-5" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-4">
                <button
                    v-if="collapsed"
                    type="button"
                    class="mb-1 flex w-full justify-center rounded-md px-3 py-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:text-gray-500 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                    title="Expandir menu"
                    @click="toggleCollapsed"
                >
                    <PanelLeftOpen class="h-5 w-5" />
                </button>

                <Link
                    v-for="item in navItems"
                    :key="item.to"
                    :href="route(item.to)"
                    :class="rowClass(route().current(item.active))"
                    :title="collapsed ? item.label : null"
                >
                    <component :is="item.icon" class="h-5 w-5 shrink-0" />
                    <span v-if="!collapsed" class="truncate">{{ item.label }}</span>
                </Link>
            </nav>

            <div class="space-y-1 border-t border-gray-200 px-2 py-3 dark:border-gray-700">
                <div v-if="!collapsed" class="px-3 pb-1">
                    <p class="truncate text-sm font-medium text-gray-800 dark:text-gray-200">{{ $page.props.auth.user.name }}</p>
                    <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $page.props.auth.user.email }}</p>
                </div>

                <button
                    type="button"
                    :class="[rowBase, rowIdle, collapsed ? 'justify-center' : '', 'w-full']"
                    :title="collapsed ? (isDark ? 'Modo claro' : 'Modo escuro') : null"
                    @click="toggleTheme"
                >
                    <Sun v-if="isDark" class="h-5 w-5 shrink-0" />
                    <Moon v-else class="h-5 w-5 shrink-0" />
                    <span v-if="!collapsed" class="truncate">{{ isDark ? 'Modo claro' : 'Modo escuro' }}</span>
                </button>

                <Link
                    :href="route('profile.edit')"
                    :class="rowClass(route().current('profile.edit'))"
                    :title="collapsed ? 'Perfil' : null"
                >
                    <User class="h-5 w-5 shrink-0" />
                    <span v-if="!collapsed" class="truncate">Perfil</span>
                </Link>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    :class="[rowBase, rowIdle, collapsed ? 'justify-center' : '', 'w-full']"
                    :title="collapsed ? 'Sair' : null"
                >
                    <LogOut class="h-5 w-5 shrink-0" />
                    <span v-if="!collapsed" class="truncate">Sair</span>
                </Link>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="bg-white shadow dark:bg-gray-800" v-if="$slots.header">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <main class="flex-1">
                <slot />
            </main>
        </div>
    </div>
</template>
