// Interaksi panel admin: pesan konfirmasi (simpan / hapus / logout), pilih foto, pilih jenis data program.
(function () {
  var box = document.getElementById('confirmBox');
  var title = document.getElementById('confirmTitle');
  var msg = document.getElementById('confirmMsg');
  var yes = document.getElementById('confirmYes');
  var no = document.getElementById('confirmNo');
  var pending = null;

  function ask(form) {
    var message = form.dataset.confirmMessage || 'Apakah Anda yakin?';
    if (!box) {
      if (window.confirm(message)) { form.dataset.confirmed = '1'; form.submit(); }
      return;
    }
    pending = form;
    title.textContent = form.dataset.confirmTitle || 'Pesan konfirmasi';
    msg.textContent = message;
    box.classList.toggle('danger', form.dataset.confirmTone === 'danger');
    box.hidden = false;
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    yes.focus();
  }

  function close() { if (box) box.hidden = true; pending = null; }

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches || !form.matches('form[data-confirm]') || form.dataset.confirmed) return;
    e.preventDefault();
    ask(form);
  });

  if (yes) yes.addEventListener('click', function () {
    if (!pending) return;
    var form = pending;
    form.dataset.confirmed = '1';
    close();
    form.submit();
  });
  if (no) no.addEventListener('click', close);
  document.addEventListener('keydown', function (e) {
    // Esc menutup pesan konfirmasi lebih dulu (popup form tetap terbuka)
    if (e.key === 'Escape' && box && !box.hidden) { close(); e.stopImmediatePropagation(); }
  });

  // nama berkas yang dipilih
  document.querySelectorAll('.file-pick input[type=file]').forEach(function (input) {
    var label = input.closest('.file-pick').querySelector('.file-name');
    var awal = label.textContent;
    // pratinjau kecil foto yang baru dipilih (dipakai di Foto Halaman Beranda)
    var item = input.closest('.foto-beranda-item');
    var pratinjau = item ? item.querySelector('.preview-lebar') : null;
    var srcAwal = pratinjau ? pratinjau.getAttribute('src') : '';
    input.addEventListener('change', function () {
      label.textContent = input.files.length ? input.files[0].name : awal;
      if (!pratinjau) return;
      if (input.files.length) {
        pratinjau.src = URL.createObjectURL(input.files[0]);
        pratinjau.hidden = false;
      } else {
        pratinjau.src = srcAwal;
        pratinjau.hidden = !srcAwal;
      }
    });
  });

  // Program Sekolah: pilih data yang dikelola (program / tenaga pengajar)
  var pilih = document.getElementById('pilihData');
  if (pilih) {
    var tampil = function () {
      document.querySelectorAll('[data-tipe-form]').forEach(function (f) {
        f.hidden = f.dataset.tipeForm !== pilih.value;
      });
    };
    pilih.addEventListener('change', tampil);
    tampil();
  }

  // Popup form: dibuka tombol "+ Tambah Data" / "Ubah"; ditutup lewat X, Batal, klik latar gelap, atau Esc.
  // Saat mode ubah (alamat ada ?ubah=...), menutup popup membuka kembali halaman tanpa ?ubah.
  var modal = document.getElementById('form');
  if (modal) {
    var batal = modal.querySelector('a.btn-gray');
    var bukaModal = function (tipe) {
      if (tipe && pilih && !pilih.disabled) { pilih.value = tipe; pilih.dispatchEvent(new Event('change')); }
      modal.classList.add('open');
      document.body.classList.add('modal-open');
      var isian = modal.querySelector('form:not([hidden]) input[type=text], form:not([hidden]) textarea');
      if (isian) setTimeout(function () { isian.focus(); }, 50);
    };
    var tutupModal = function () {
      if (modal.dataset.edit && batal) { window.location.href = batal.href; return; }
      modal.classList.remove('open');
      document.body.classList.remove('modal-open');
    };
    document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
      btn.addEventListener('click', function () { bukaModal(btn.dataset.modalTipe); });
    });
    modal.querySelectorAll('[data-modal-close]').forEach(function (btn) { btn.addEventListener('click', tutupModal); });
    modal.addEventListener('click', function (e) { if (e.target === modal) tutupModal(); });
    modal.querySelectorAll('a.btn-gray').forEach(function (a) {
      a.addEventListener('click', function (e) { e.preventDefault(); tutupModal(); });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('open')) tutupModal();
    });
    if (modal.classList.contains('open')) document.body.classList.add('modal-open'); // terbuka otomatis (mode ubah / ada error)
  }

  // Popup "Akun Saya" (layar penuh): dibuka dari menu samping; ditutup lewat X, Batal, atau Esc.
  var akun = document.getElementById('akunModal');
  if (akun) {
    var akunForm = akun.querySelector('form');
    var akunPembuka = null;
    var bukaAkun = function () {
      akun.classList.add('open');
      document.body.classList.add('modal-open');
      var isian = akun.querySelector('.err') ? akun.querySelector('.err').parentNode.querySelector('input') : akun.querySelector('input[type=text]');
      if (isian) setTimeout(function () { isian.focus(); }, 50);
    };
    var tutupAkun = function () {
      akun.classList.remove('open');
      document.body.classList.remove('modal-open');
      akunForm.reset(); // isian yang batal disimpan (termasuk password) dikosongkan lagi
      if (akunPembuka) akunPembuka.focus();
    };
    document.querySelectorAll('[data-akun-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        akunPembuka = btn;
        document.getElementById('sidebar').classList.remove('open');
        bukaAkun();
      });
    });
    akun.querySelectorAll('[data-akun-close]').forEach(function (btn) { btn.addEventListener('click', tutupAkun); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && akun.classList.contains('open')) tutupAkun();
    });
    if (akun.classList.contains('open')) bukaAkun(); // terbuka otomatis bila ada isian yang salah
  }

  // menu di layar kecil
  var burger = document.getElementById('burger');
  var sidebar = document.getElementById('sidebar');
  if (burger && sidebar) burger.addEventListener('click', function () { sidebar.classList.toggle('open'); });

  // Sesi admin: kirim tanda aktif tiap menit selama halaman admin terbuka.
  // Bila browser ditutup, tanda berhenti dan saat dibuka lagi admin wajib login ulang.
  var cekSesi = function () {
    fetch('/admin/ping', { credentials: 'same-origin', redirect: 'manual', headers: { 'Accept': 'application/json' } })
      .then(function (res) {
        if (res.status === 401 || res.type === 'opaqueredirect') window.location.href = '/login';
      })
      .catch(function () {});
  };
  setInterval(cekSesi, 60 * 1000);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) cekSesi(); });

  // notifikasi hilang sendiri
  var flash = document.querySelector('.alert-success');
  if (flash) setTimeout(function () { flash.style.display = 'none'; }, 5000);
})();
