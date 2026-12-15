import './bootstrap';
import 'bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';
import * as lucide from 'lucide';
import Chart from 'chart.js/auto';

window.lucide = lucide;
document.documentElement.classList.remove('no-js');
AOS.init({
    duration: 650,
    easing: 'ease-out-cubic',
    once: true,
    offset: 48,
    disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches,
});

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.querySelectorAll('input[type="password"]:not([data-password-toggle="false"])').forEach((input, index) => {
    const wrapper = document.createElement('div');
    wrapper.className = 'password-input-wrapper';

    if (input.classList.contains('w-3/4')) {
        input.classList.remove('w-3/4');
        input.classList.add('w-full');
        wrapper.classList.add('password-input-wrapper--compact');
    }

    input.parentNode.insertBefore(wrapper, input);
    wrapper.append(input);

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'password-visibility-toggle';
    toggle.setAttribute('aria-label', 'Tampilkan password');
    toggle.setAttribute('aria-pressed', 'false');
    toggle.setAttribute('aria-controls', input.id || `password-field-${index}`);
    if (!input.id) input.id = `password-field-${index}`;
    toggle.innerHTML = '<i class="bi bi-eye" aria-hidden="true"></i>';

    toggle.addEventListener('click', () => {
        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        toggle.setAttribute('aria-label', reveal ? 'Sembunyikan password' : 'Tampilkan password');
        toggle.setAttribute('aria-pressed', String(reveal));
        toggle.innerHTML = `<i class="bi ${reveal ? 'bi-eye-slash' : 'bi-eye'}" aria-hidden="true"></i>`;
    });

    wrapper.append(toggle);
});

const adminChartElement = document.getElementById('adminChart');
if (adminChartElement) {
    const labels = ['Pengguna', 'Siswa', 'Instruktur', 'Kursus'];
    const values = [
        Number(adminChartElement.dataset.users || 0),
        Number(adminChartElement.dataset.students || 0),
        Number(adminChartElement.dataset.instructors || 0),
        Number(adminChartElement.dataset.courses || 0),
    ];

    new Chart(adminChartElement, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Jumlah',
                data: values,
                backgroundColor: 'rgba(57, 255, 20, 0.65)',
                borderColor: '#39FF14',
                borderWidth: 1,
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#9CA3AF' }, grid: { color: '#26322B' } },
                y: { beginAtZero: true, ticks: { color: '#9CA3AF', precision: 0 }, grid: { color: '#26322B' } },
            },
        },
    });
}
