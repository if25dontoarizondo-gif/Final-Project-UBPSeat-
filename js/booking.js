(function () {
  const form = document.getElementById('formBooking');
  if (!form) return;

  const max = parseInt(form.dataset.max, 10) || 6;
  const inp = document.getElementById('inpKursi');
  const sum = document.getElementById('sumSeats');
  const btn = document.getElementById('btnBook');
  const dipilih = new Set();

  function perbarui() {
    const arr = [...dipilih].sort();
    inp.value = arr.join(',');
    sum.textContent = arr.length ? 'Kursi: ' + arr.join(', ') : 'Belum ada kursi dipilih';
    if (btn) btn.disabled = arr.length === 0;
  }

  form.querySelectorAll('.seat:not(.booked)').forEach((el) => {
    el.addEventListener('click', () => {
      const kode = el.dataset.kode;
      if (dipilih.has(kode)) {
        dipilih.delete(kode);
        el.classList.remove('selected');
      } else if (dipilih.size >= max) {
        alert('Maksimal ' + max + ' kursi per pemesanan.');
        return;
      } else {
        dipilih.add(kode);
        el.classList.add('selected');
      }
      perbarui();
    });
  });
})();
