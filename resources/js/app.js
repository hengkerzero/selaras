

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Helper global untuk memicu toast Alpine.js dari skrip mana saja tanpa memakai alert()
window.selarasToast = (message, type = 'info') => {
    window.dispatchEvent(new CustomEvent('selaras-toast', {
        detail: { message, type },
    }));
};

Alpine.start();
