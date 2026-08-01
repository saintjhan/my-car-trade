import './bootstrap';
import { createIcons,icons } from 'lucide';

document.addEventListener('DOMContentLoaded', () => {
    createIcons({icons});
});

window.toggleFavourite = function (event, carId, buttonEl) {
    event.preventDefault();
    event.stopPropagation();

    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    fetch(`/car/${carId}/favourite`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
        },
    })
        .then((response) => {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then((data) => {
            const heart = buttonEl.querySelector('.favourite-heart');
            if (!heart) return;

            if (data.favorited) {
                heart.classList.add('fill-accent-500', 'text-accent-500');
                heart.classList.remove('text-slate-400');
            } else {
                heart.classList.remove('fill-accent-500', 'text-accent-500');
                heart.classList.add('text-slate-400');
            }
        })
        .catch((error) => {
            console.error('Failed to toggle favourite:', error);
        });
};
