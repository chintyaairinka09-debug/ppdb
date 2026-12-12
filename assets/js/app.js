(() => {
  'use strict';

  const form = document.getElementById('registrationForm');
  if (!form) return;

  const byId = (id) => document.getElementById(id);
  const modalElement = byId('confirmModal');
  const reviewGrid = byId('reviewGrid');
  const nisnInput = byId('nisn');
  const phoneInput = byId('no_hp');
  const nameInput = byId('nama_lengkap');
  const majorInput = byId('jurusan');
  const modal = window.bootstrap && modalElement ? new bootstrap.Modal(modalElement) : null;

  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[char]);

  // EVENT onkeyup: menampilkan jumlah digit NISN yang sudah diketik.
  if (nisnInput) {
    const updateNisnHint = () => {
      const digits = nisnInput.value.replace(/\D/g, '');
      byId('nisnHint').textContent = `${digits.length}/10 angka`;
      byId('nisnHint').classList.toggle('text-success', digits.length === 10);
    };
    nisnInput.addEventListener('keyup', updateNisnHint);
    nisnInput.addEventListener('input', () => {
      nisnInput.value = nisnInput.value.replace(/\D/g, '').slice(0, 10);
      updateNisnHint();
    });
    updateNisnHint();
  }

  // EVENT oninput: nama calon siswa diperiksa secara langsung.
  if (nameInput) {
    nameInput.addEventListener('input', () => {
      nameInput.classList.toggle('is-invalid', nameInput.value.trim().length === 0);
    });
  }

  // EVENT oninput: nomor HP hanya menerima karakter angka.
  if (phoneInput) {
    phoneInput.addEventListener('input', () => {
      phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 15);
    });
  }

  // EVENT onchange: pilihan jurusan menampilkan penjelasan singkat.
  if (majorInput) {
    majorInput.addEventListener('change', () => {
      const feedback = byId('majorFeedback');
      const descriptions = {
        RPL: 'RPL — Rekayasa Perangkat Lunak: pengembangan aplikasi, website, dan basis data.',
        TKJ: 'TKJ — Teknik Komputer dan Jaringan: komputer, jaringan, dan infrastruktur teknologi.'
      };
      feedback.textContent = descriptions[majorInput.value] || 'Pilih jurusan untuk melihat keterangan singkat.';
      feedback.classList.toggle('selected', Boolean(majorInput.value));
    });
  }

  const fieldLabels = [
    ['nama_lengkap', 'Nama lengkap'], ['nisn', 'NISN'], ['tempat_lahir', 'Tempat lahir'],
    ['tanggal_lahir', 'Tanggal lahir'], ['jenis_kelamin', 'Jenis kelamin'], ['alamat', 'Alamat'],
    ['asal_sekolah', 'Asal sekolah'], ['no_hp', 'Nomor HP'], ['jurusan', 'Pilihan jurusan']
  ];

  const getValue = (key) => {
    if (key === 'jenis_kelamin') return form.querySelector('input[name="jenis_kelamin"]:checked')?.value || '';
    const element = byId(key);
    return element ? element.value.trim() : '';
  };

  const showReview = () => {
    reviewGrid.innerHTML = fieldLabels.map(([key, label]) => {
      let value = getValue(key);
      if (key === 'jurusan') value = value === 'RPL' ? 'RPL — Rekayasa Perangkat Lunak' : value === 'TKJ' ? 'TKJ — Teknik Komputer dan Jaringan' : value;
      return `<div class="review-item"><small>${escapeHtml(label)}</small><strong>${escapeHtml(value || '—')}</strong></div>`;
    }).join('');
  };

  // EVENT onsubmit: validasi sisi klien lalu tampilkan Bootstrap Modal konfirmasi.
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    let valid = true;

    form.querySelectorAll('[required]').forEach((input) => {
      const isRadio = input.type === 'radio';
      const radioName = input.name;
      const fieldValid = isRadio
        ? Boolean(form.querySelector(`input[name="${radioName}"]:checked`))
        : input.checkValidity();
      if (!fieldValid) {
        valid = false;
        if (!isRadio) input.classList.add('is-invalid');
      } else if (!isRadio) {
        input.classList.remove('is-invalid');
      }
    });

    if (nisnInput && !/^\d{10}$/.test(nisnInput.value)) {
      valid = false;
      nisnInput.classList.add('is-invalid');
    }
    if (phoneInput && !/^\d{8,15}$/.test(phoneInput.value)) {
      valid = false;
      phoneInput.classList.add('is-invalid');
    }

    if (!valid) {
      const firstInvalid = form.querySelector('.is-invalid') || form.querySelector(':invalid');
      firstInvalid?.focus();
      firstInvalid?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    showReview();
    if (modal) {
      modal.show();
    } else {
      // Fallback ketika Bootstrap JS tidak tersedia.
      if (window.confirm('Kirim data pendaftaran sekarang?')) {
        byId('confirmed').value = '1';
        form.submit();
      }
    }
  });

  // EVENT onclick: persetujuan pada modal meneruskan data ke PHP untuk divalidasi ulang dan disimpan.
  const confirmButton = byId('confirmSubmit');
  if (confirmButton) {
    confirmButton.addEventListener('click', () => {
      byId('confirmed').value = '1';
      confirmButton.disabled = true;
      confirmButton.innerHTML = 'Mengirim data…';
      form.submit();
    });
  }
})();
