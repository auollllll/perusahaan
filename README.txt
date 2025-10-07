Project: CRUD Karyawan dengan Nomor Telepon dan Notifikasi API
------------------------------------------------------------
Cara pakai:
1. Ekstrak folder ini ke folder web server Anda (htdocs atau www).
2. Import file database.sql ke MySQL (phpMyAdmin atau CLI).
3. Sesuaikan koneksi di file config.php.
4. Ganti URL API dan API key di file config.php sesuai dengan penyedia layanan Anda.
5. Ubah nama perusahaan dan nama direktur di config.php sesuai kebutuhan.
6. Akses index.php lewat browser.

Fitur:
- Menambah, mengedit, menghapus data karyawan
- Menyimpan nomor telepon karyawan
- Mengirim notifikasi via API setelah setiap operasi CRUD dengan format:
  "Selamat anda telah diterima di perusahaan kami dengan identitas :
  nama : [nama karyawan]
  jabatan: [jabatan karyawan]
  alamat: [alamat karyawan]
  gaji: [gaji karyawan]
  di [nama perusahaan] dan nama direktur [nama direktur]"
- Tampilan yang lebih menarik dengan CSS

File:
- index.php   : Menampilkan semua data + link tambah/edit/hapus
- tambah.php  : Form tambah karyawan
- edit.php    : Form edit karyawan
- hapus.php   : Menghapus data
- config.php  : Koneksi database dan fungsi API
- database.sql: Script database + contoh data
- style.css   : File CSS untuk tampilan