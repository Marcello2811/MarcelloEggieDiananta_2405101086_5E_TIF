/* Sisa JavaScript: hanya untuk tampilan kecil (toast & info pembayaran). Logika toko ada di PHP. */
const toast = document.getElementById('toast');
if (toast && toast.classList.contains('show')) setTimeout(() => toast.classList.remove('show'), 2800);

function pilihBayar(sel) { // tampilkan info QRIS / rekening sesuai metode
  document.querySelectorAll('[data-metode]').forEach(el => el.style.display = el.dataset.metode === sel.value ? 'block' : 'none');
}
function pratinjau(inp, id) { // pratinjau gambar sebelum diunggah
  const f = inp.files[0], img = document.getElementById(id);
  if (!f || !img) return;
  img.src = URL.createObjectURL(f); img.style.display = 'block';
}
document.querySelectorAll('select[name=m]').forEach(pilihBayar);
