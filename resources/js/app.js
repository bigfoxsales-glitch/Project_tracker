import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('ui', {
    sidebarOpen: false,
    dark: localStorage.getItem('bigfox-theme') === 'dark',

    init() {
        this.applyTheme();
    },

    toggleSidebar() {
        this.sidebarOpen = ! this.sidebarOpen;
    },

    toggleDark() {
        this.dark = ! this.dark;
        localStorage.setItem('bigfox-theme', this.dark ? 'dark' : 'light');
        this.applyTheme();
    },

    applyTheme() {
        document.documentElement.classList.toggle('dark', this.dark);
    },
});

Alpine.start();
