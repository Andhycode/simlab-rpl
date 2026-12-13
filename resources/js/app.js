

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


document.addEventListener('DOMContentLoaded', () => {
    const today = new Date();
    const minDate = [
        today.getFullYear(),
        String(today.getMonth() + 1).padStart(2, '0'),
        String(today.getDate()).padStart(2, '0')
    ].join('-');

    document.querySelectorAll('[data-loan-form]').forEach(form => {
        const tanggalPinjam = form.querySelector('[name="tanggal_pinjam"]');
        const tanggalKembali = form.querySelector('[name="tanggal_kembali_rencana"]');

        if (!tanggalPinjam || !tanggalKembali) return;

        tanggalPinjam.min = minDate;

        if (!tanggalPinjam.value || tanggalPinjam.value < minDate) {
            tanggalPinjam.value = '';
        }

        tanggalKembali.min = tanggalPinjam.value || minDate;

        if (tanggalKembali.value && tanggalKembali.value < tanggalKembali.min) {
            tanggalKembali.value = '';
        }

        tanggalPinjam.addEventListener('change', () => {
            tanggalKembali.min = tanggalPinjam.value || minDate;

            if (tanggalKembali.value && tanggalKembali.value < tanggalKembali.min) {
                tanggalKembali.value = '';
            }
        });
    });
});
