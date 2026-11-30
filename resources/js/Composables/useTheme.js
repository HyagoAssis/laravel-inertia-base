import { onMounted, ref } from 'vue';

const isDark = ref(false);

function apply(dark) {
    isDark.value = dark;
    document.documentElement.classList.toggle('dark', dark);
    localStorage.setItem('theme', dark ? 'dark' : 'light');
}

export function useTheme() {
    onMounted(() => {
        isDark.value = document.documentElement.classList.contains('dark');
    });

    function toggleTheme() {
        apply(!isDark.value);
    }

    return { isDark, toggleTheme };
}
