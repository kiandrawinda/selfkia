import './bootstrap';
import '../css/app.css';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.start();

// Motivasi Popup
document.addEventListener('DOMContentLoaded', function() {
    const quotes = [
        "You are capable of amazing things! 🌸",
        "Every small step is progress, darling! ✨",
        "Bloom where you are planted 🌷",
        "Your potential is endless, keep going! 💕",
        "You got this, beautiful soul! 🌺",
        "Small progress is still progress! 🌸",
        "Believe in your magic ✨",
        "Today is a fresh start! 🌅",
        "You are stronger than you think 💪🌸",
        "Chase your dreams with love! 💖"
    ];

    // Show motivation popup on dashboard
    if (document.getElementById('motivation-popup')) {
        setTimeout(() => {
            const popup = document.getElementById('motivation-popup');
            const quoteEl = document.getElementById('popup-quote');
            if (popup && quoteEl) {
                quoteEl.textContent = quotes[Math.floor(Math.random() * quotes.length)];
                popup.classList.remove('hidden');
            }
        }, 1500);
    }

    // Close popup
    document.getElementById('close-popup')?.addEventListener('click', () => {
        document.getElementById('motivation-popup')?.classList.add('hidden');
    });

    // Progress ring animation
    const rings = document.querySelectorAll('.progress-ring__circle');
    rings.forEach(ring => {
        const radius = ring.r?.baseVal?.value || 45;
        const circumference = 2 * Math.PI * radius;
        const progress = parseFloat(ring.dataset.progress || 0) / 100;
        ring.style.strokeDasharray = `${circumference} ${circumference}`;
        ring.style.strokeDashoffset = circumference - progress * circumference;
    });

    // Mood chart
    const moodCanvas = document.getElementById('mood-chart');
    if (moodCanvas) {
        const moodData = JSON.parse(moodCanvas.dataset.moods || '[]');
        new Chart(moodCanvas, {
            type: 'line',
            data: {
                labels: moodData.map(d => d.date),
                datasets: [{
                    label: 'Mood',
                    data: moodData.map(d => d.score),
                    borderColor: '#f472b6',
                    backgroundColor: 'rgba(244, 114, 182, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#f472b6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#f9a8d4', font: { size: 11 } }
                    },
                    y: {
                        min: 1, max: 5,
                        grid: { color: 'rgba(249,168,212,0.2)' },
                        ticks: { color: '#f9a8d4', font: { size: 11 }, stepSize: 1 }
                    }
                }
            }
        });
    }

    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert-auto-hide');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 3000);
    });

    // Smooth task completion animation
    document.querySelectorAll('.task-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const taskRow = this.closest('.task-item');
            if (taskRow) {
                if (this.checked) {
                    taskRow.querySelector('.task-title')?.classList.add('line-through', 'text-gray-400');
                } else {
                    taskRow.querySelector('.task-title')?.classList.remove('line-through', 'text-gray-400');
                }
            }
        });
    });
});