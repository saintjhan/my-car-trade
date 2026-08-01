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

document.addEventListener('DOMContentLoaded', () => {
    const heroWrapper = document.getElementById('hero-car-wrapper');
    const heroCarImage = document.getElementById('hero-car-image');
    if (!heroWrapper || !heroCarImage) return;

    heroWrapper.addEventListener('mousemove', (e) => {
        const rect = heroWrapper.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width;
        const y = (e.clientY - rect.top) / rect.height;

        const rotateY = (x - 0.5) * 20;
        const rotateX = (0.5 - y) * 12;

        heroCarImage.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
    });

    heroWrapper.addEventListener('mouseleave', () => {
        heroCarImage.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
    });
});