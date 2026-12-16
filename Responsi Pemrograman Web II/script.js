document.addEventListener('DOMContentLoaded', function () {

    const today = new Date().toISOString().split('T')[0];
    const checkinInput  = document.getElementById('tanggal_checkin');
    const checkoutInput = document.getElementById('tanggal_checkout');

    if (checkinInput)  checkinInput.setAttribute('min', today);
    if (checkoutInput) checkoutInput.setAttribute('min', today);

    if (checkinInput && checkoutInput) {
        checkinInput.addEventListener('change', function () {
            checkoutInput.setAttribute('min', this.value);
            if (checkoutInput.value && checkoutInput.value <= this.value) {
                checkoutInput.value = '';
            }
        });
    }

    const form = document.getElementById('bookingForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        let errors = [];

        const nama    = form.querySelector('#nama_lengkap');
        const email   = form.querySelector('#email');
        const telp    = form.querySelector('#nomor_telepon');
        const alamat  = form.querySelector('#alamat_lengkap');
        const idnum   = form.querySelector('#nomor_identitas');

        if (!nama.value.trim())   errors.push('Nama Lengkap wajib diisi.');
        if (!email.value.trim())  errors.push('Email wajib diisi.');
        if (email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
            errors.push('Format email tidak valid.');
        }
        if (!telp.value.trim())   errors.push('Nomor Telepon wajib diisi.');
        if (!alamat.value.trim()) errors.push('Alamat Lengkap wajib diisi.');
        if (!idnum.value.trim())  errors.push('Nomor Identitas wajib diisi.');

        const tipeKamar = form.querySelector('input[name="tipe_kamar"]:checked');
        if (!tipeKamar) errors.push('Tipe Kamar wajib dipilih.');

        const jumlahTamu = form.querySelector('#jumlah_tamu');
        if (!jumlahTamu.value) errors.push('Jumlah Tamu wajib dipilih.');

        const cin  = form.querySelector('#tanggal_checkin');
        const cout = form.querySelector('#tanggal_checkout');
        if (!cin.value)  errors.push('Tanggal Check-in wajib diisi.');
        if (!cout.value) errors.push('Tanggal Check-out wajib diisi.');
        if (cin.value && cout.value && cout.value <= cin.value) {
            errors.push('Tanggal Check-out harus setelah Check-in.');
        }

        const pembayaran = form.querySelector('input[name="metode_pembayaran"]:checked');
        if (!pembayaran) errors.push('Metode Pembayaran wajib dipilih.');

        if (errors.length > 0) {
            e.preventDefault();
            showAlert(errors);
        } else {
            const btn = form.querySelector('.btn-submit');
            if (btn) {
                btn.textContent = 'Mengirim...';
                btn.disabled = true;
            }
        }
    });

    function showAlert(errors) {
        const existing = document.querySelector('.js-alert');
        if (existing) existing.remove();

        const alertBox = document.createElement('div');
        alertBox.className = 'js-alert';
        alertBox.style.cssText = `
            background: #fdf0f0;
            border: 1.5px solid #e74c3c;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 24px;
            color: #9b2020;
            animation: fadeSlideIn 0.3s ease both;
        `;

        const title = document.createElement('strong');
        title.textContent = '⚠ Mohon lengkapi data berikut:';
        title.style.display = 'block';
        title.style.marginBottom = '10px';
        alertBox.appendChild(title);

        const ul = document.createElement('ul');
        ul.style.paddingLeft = '18px';
        errors.forEach(err => {
            const li = document.createElement('li');
            li.textContent = err;
            li.style.marginBottom = '4px';
            li.style.fontSize = '13px';
            ul.appendChild(li);
        });
        alertBox.appendChild(ul);

        const submitArea = document.querySelector('.submit-area');
        if (submitArea) {
            submitArea.insertBefore(alertBox, submitArea.firstChild);
        }

        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    const heroBtn = document.querySelector('.btn-hero');
    if (heroBtn) {
        heroBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector('#form-section');
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    }
});
