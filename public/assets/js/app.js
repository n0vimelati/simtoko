(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var rp = function (n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); };
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; };

  // tampil/sembunyi password
  var pwt = $('#pw-t');
  if (pwt) pwt.addEventListener('click', function () {
    var i = $('#pw'); i.type = i.type === 'password' ? 'text' : 'password';
  });

  // modal helper
  function open(id) { var m = $(id); if (m) { m.hidden = false; document.body.style.overflow = 'hidden'; var f = m.querySelector('input:not([type=hidden]),select,textarea'); if (f && window.innerWidth > 768) setTimeout(function () { f.focus(); }, 30); } }
  function closeAll() { $$('.modal').forEach(function (m) { m.hidden = true; }); document.body.style.overflow = ''; }
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-close]')) { closeAll(); return; }
    if (e.target.classList && e.target.classList.contains('modal')) closeAll();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(); });

  // flash auto-hide
  $$('[data-autohide]').forEach(function (f) { setTimeout(function () { f.style.display = 'none'; }, 6000); });

  // ---- detail produk ----
  function showDetail(p) {
    $('#d-nama').textContent = p.nama;
    $('#d-kat').textContent = p.kategori;
    $('#d-harga').textContent = p.harga_fmt;
    $('#d-stok').textContent = p.stok + ' Pcs';
    $('#d-sku').textContent = p.sku;
    $('#d-desk').textContent = p.deskripsi || 'Belum ada deskripsi.';
    $('#d-badge').innerHTML = '<span class="badge ' + p.warna + '"><i></i>' + esc(p.status) + '</span>';
    $('#d-foto').innerHTML = p.foto ? '<img src="' + esc(p.foto) + '" alt="">' : '<div class="ph" style="--h:210"><span>' + esc((p.nama || '?').charAt(0).toUpperCase()) + '</span></div>';
    open('#m-detail');
  }
  $$('[data-detail]').forEach(function (c) {
    var go = function () { showDetail(JSON.parse(c.getAttribute('data-detail'))); };
    c.addEventListener('click', go);
    c.addEventListener('keydown', function (e) { if (e.key === 'Enter') go(); });
  });

  // ---- form produk (tambah / edit) ----
  function fillForm(p) {
    p = p || {};
    $('#f-id').value = p.id || '';
    $('#f-nama').value = p.nama || '';
    $('#f-kat').value = p.kategori_id || $('#f-kat').options[0].value;
    $('#f-sku').value = p.sku || '';
    $('#f-harga').value = p.harga != null ? p.harga : '';
    $('#f-stok').value = p.stok != null ? p.stok : '';
    $('#f-desk').value = p.deskripsi || '';
    $('#f-foto').value = '';
    $('#f-prev').hidden = true;
    var edit = !!p.id;
    $('#f-judul').textContent = edit ? 'Edit Produk' : 'Tambah Produk Baru';
    $('#f-stok-lbl').textContent = edit ? 'Jumlah Stok' : 'Jumlah Stok Awal';
  }
  $$('[data-add]').forEach(function (b) { b.addEventListener('click', function () { fillForm(); open('#m-produk'); }); });
  $$('[data-edit]').forEach(function (b) { b.addEventListener('click', function () { fillForm(JSON.parse(b.getAttribute('data-edit'))); open('#m-produk'); }); });
  if (window.SIMTOKO_OLD && $('#m-produk')) { fillForm(window.SIMTOKO_OLD); open('#m-produk'); }
  var foto = $('#f-foto');
  if (foto) foto.addEventListener('change', function () {
    var f = foto.files[0], pv = $('#f-prev');
    if (!f) { pv.hidden = true; return; }
    if (f.size > 2 * 1024 * 1024) { alert('Ukuran foto maksimal 2MB.'); foto.value = ''; pv.hidden = true; return; }
    pv.src = URL.createObjectURL(f); pv.hidden = false;
  });

  // ---- hapus ----
  $$('[data-hapus]').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = JSON.parse(b.getAttribute('data-hapus'));
      $('#h-id').value = p.id; $('#h-nama').textContent = '"' + p.nama + '"';
      open('#m-hapus');
    });
  });

  // ---- restock ----
  $$('[data-restock]').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = JSON.parse(b.getAttribute('data-restock'));
      $('#r-id').value = p.id; $('#r-nama').textContent = p.nama; $('#r-jumlah').value = '';
      open('#m-restock');
    });
  });

  // ---- tab admin (mobile) ----
  var tabs = $('#admin-tabs');
  if (tabs) {
    var setTab = function (t) {
      $$('button', tabs).forEach(function (b) { b.classList.toggle('on', b.dataset.tab === t); });
      $('#tab-produk').classList.toggle('off', t !== 'produk');
      $('#tab-riwayat').classList.toggle('off', t !== 'riwayat');
    };
    $$('button', tabs).forEach(function (b) { b.addEventListener('click', function () { setTab(b.dataset.tab); }); });
    setTab(location.hash === '#riwayat' ? 'riwayat' : 'produk');
  }

  // ---- detail transaksi ----
  $$('[data-trx]').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = JSON.parse(b.getAttribute('data-trx'));
      $('#td-id').value = t.id; $('#td-kode').textContent = t.kode; $('#td-tgl').textContent = t.tanggal;
      $('#td-pel').textContent = t.pelanggan; $('#td-status').textContent = t.status; $('#td-total').textContent = t.total;
      $('#td-items').innerHTML = t.items.map(function (i) {
        return '<tr><td>' + esc(i.nama) + '</td><td class="c">' + i.qty + '</td><td class="r">' + esc(i.harga) + '</td></tr>';
      }).join('');
      $('#td-batal').hidden = t.status === 'Batal';
      open('#m-trx-d');
    });
  });

  // ---- catat penjualan ----
  var btnTrx = $('#btn-trx');
  if (btnTrx && window.SIMTOKO) {
    var produk = window.SIMTOKO.produk, rows = $('#rows');
    var hitung = function () {
      var tot = 0;
      $$('.trow', rows).forEach(function (r) {
        var p = produk.find(function (x) { return String(x.id) === r.querySelector('select').value; });
        var q = parseInt(r.querySelector('input').value, 10) || 0;
        if (p) { r.querySelector('input').max = p.stok; tot += p.harga * q; }
      });
      $('#t-total').textContent = rp(tot);
    };
    var tambah = function () {
      var d = document.createElement('div'); d.className = 'trow';
      d.innerHTML = '<label>Barang<select name="produk_id[]" required>' +
        produk.map(function (p) { return '<option value="' + p.id + '">' + esc(p.nama) + ' - ' + rp(p.harga) + ' (stok ' + p.stok + ')</option>'; }).join('') +
        '</select></label><label>Qty<input type="number" name="qty[]" min="1" value="1" required></label>' +
        '<button type="button" class="ib red" title="Hapus baris"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg></button>';
      d.querySelector('button').addEventListener('click', function () { if ($$('.trow', rows).length > 1) { d.remove(); hitung(); } });
      d.addEventListener('input', hitung); d.addEventListener('change', hitung);
      rows.appendChild(d); hitung();
    };
    btnTrx.addEventListener('click', function () {
      if (!produk.length) { alert('Belum ada produk dengan stok tersedia.'); return; }
      rows.innerHTML = ''; tambah(); open('#m-trx');
    });
    $('#add-row').addEventListener('click', tambah);
  }
})();
