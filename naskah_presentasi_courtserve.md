# Naskah Presentasi — CourtServe (Aplikasi Reservasi Lapangan Tenis)

Durasi total: ± 10-15 menit. Baca dengan santai, tidak perlu hafal kata demi kata — pahami alurnya.

---

## 1. Pembukaan (1 menit)

"Selamat pagi/siang, Bapak/Ibu. Perkenalkan, saya [nama], akan mempresentasikan project saya yang berjudul **CourtServe**, yaitu aplikasi reservasi lapangan tenis berbasis web."

"Latar belakang project ini adalah proses booking lapangan tenis yang masih dilakukan secara manual — melalui chat atau telepon — sering menyebabkan bentrok jadwal antar pemain dan sulit dilacak status pembayarannya. CourtServe hadir untuk menyelesaikan dua masalah ini."

---

## 2. Tujuan & Ruang Lingkup (1 menit)

"Tujuan aplikasi ini ada tiga:
1. Memungkinkan pemain memesan slot lapangan per jam secara online.
2. Mencegah terjadinya double-booking pada slot dan lapangan yang sama.
3. Memberikan admin kontrol untuk memverifikasi pembayaran dan mengelola data lapangan.

Aplikasi ini memiliki dua peran pengguna: **admin** (pengelola) dan **pemain** (pelanggan)."

---

## 3. Teknologi yang Digunakan (1 menit)

"Dari sisi teknis, aplikasi ini dibangun menggunakan:
- **CodeIgniter 4** sebagai framework backend, dengan arsitektur MVC — Model, View, Controller.
- **MySQL** sebagai basis data, dengan nama database `db_courtserve`.
- **Bootstrap 5** untuk tampilan antarmuka yang responsif.

Alurnya sederhana: pengguna mengakses browser, request diterima Controller, Controller memanggil Model untuk mengambil atau menyimpan data ke database, lalu hasilnya ditampilkan lewat View."

*(Tampilkan slide diagram: Browser → Controller → Model → Database)*

---

## 4. Demo Aplikasi (5-7 menit) — bagian paling penting

"Selanjutnya saya akan mendemokan aplikasinya secara langsung."

### A. Sisi Pemain
"Saya login sebagai pemain dengan akun dito@mail.com."
- Tunjukkan halaman daftar lapangan.
- Pilih satu lapangan, pilih tanggal, lalu pilih slot jam.
- "Di sini pengguna bisa memilih beberapa slot jam yang berurutan sesuai durasi bermain yang diinginkan."
- Sorot slot malam: "Perhatikan, untuk slot di atas jam 6 sore, sistem otomatis menerapkan **tarif malam** yang berbeda dari tarif siang — ini dihitung otomatis oleh sistem berdasarkan jam yang dipilih."
- Tambahkan item tambahan (sewa raket/bola) bila ada.
- Lanjutkan ke checkout, upload bukti pembayaran (screenshot transfer).
- "Setelah pemain mengunggah bukti bayar, status pemesanan menjadi 'menunggu verifikasi'."

### B. Sisi Admin
"Sekarang saya login sebagai admin."
- Tunjukkan daftar pemesanan yang masuk.
- Buka satu pesanan yang berstatus menunggu, lihat bukti bayarnya.
- Klik approve — "Admin bisa menyetujui pembayaran ini, sehingga statusnya berubah menjadi lunas," atau reject jika bukti tidak valid.
- (Opsional) Tunjukkan halaman kelola data lapangan.

---

## 5. Fitur Teknis Unggulan (2 menit) — nilai jual utama

"Ada satu hal teknis yang ingin saya soroti karena ini yang membedakan aplikasi saya dari aplikasi booking pada umumnya, yaitu **pencegahan double-booking**."

"Bayangkan skenario ini: dua pemain sama-sama mencoba memesan lapangan dan slot jam yang sama, pada waktu yang hampir bersamaan. Tanpa penanganan khusus, kedua transaksi bisa sama-sama berhasil disimpan ke database — padahal seharusnya hanya satu yang boleh berhasil."

"Untuk mencegah ini, saya menerapkan **pessimistic locking** pada level database. Saat proses booking dimulai, sistem mengunci baris data lapangan tersebut menggunakan perintah `SELECT ... FOR UPDATE` di dalam sebuah database transaction. Selama transaksi pertama belum selesai, transaksi kedua yang mencoba mengakses lapangan dan slot yang sama harus menunggu. Setelah transaksi pertama selesai, sistem melakukan pengecekan ulang slot yang sudah terpakai — jika slot yang diminta ternyata sudah dibooking oleh transaksi sebelumnya, transaksi kedua akan ditolak."

"Dengan cara ini, sistem menjamin **konsistensi data** meskipun ada banyak pengguna yang mengakses secara bersamaan."

*(Jika berani dan sempat: buka dua tab/browser berbeda, coba booking slot yang sama nyaris bersamaan, tunjukkan salah satu gagal.)*

---

## 6. Kendala & Rencana Pengembangan (1 menit)

"Tentu aplikasi ini masih memiliki keterbatasan yang jujur ingin saya sampaikan:
- Jam operasional lapangan saat ini masih **hardcode** dari jam 06:00 sampai 22:00, belum ada fitur bagi admin untuk mengatur jam operasional atau menutup slot untuk maintenance.
- Pembayaran masih manual melalui upload bukti transfer, belum terintegrasi dengan payment gateway seperti Midtrans atau Xendit.

Ke depannya, saya berencana menambahkan fitur pengaturan jadwal operasional oleh admin, serta integrasi payment gateway agar verifikasi pembayaran bisa otomatis."

---

## 7. Penutup (30 detik)

"Demikian presentasi project CourtServe dari saya. Intinya, aplikasi ini menyelesaikan masalah booking lapangan manual dengan sistem reservasi online yang aman dari bentrok jadwal berkat mekanisme locking pada database. Saya terbuka untuk pertanyaan dan masukan dari Bapak/Ibu."

---

## Antisipasi Pertanyaan Dosen

**Q: Bagaimana kalau dua orang booking bersamaan, apakah bisa bentrok?**
A: Tidak, karena saya menggunakan pessimistic locking (`SELECT ... FOR UPDATE`) dalam transaction database. Transaksi kedua akan menunggu transaksi pertama selesai, lalu sistem melakukan pengecekan ulang sebelum menyimpan.

**Q: Kenapa memilih CodeIgniter 4, bukan Laravel?**
A: CodeIgniter 4 lebih ringan, performanya cepat, dan strukturnya MVC sudah cukup jelas untuk kebutuhan aplikasi seukuran ini, sehingga cocok untuk fokus pada logika bisnis tanpa overhead framework yang berat.

**Q: Bagaimana keamanan aplikasinya?**
A: Password pengguna disimpan dalam bentuk hash, ada validasi input pada setiap form, dan sistem otentikasi berbasis session yang membedakan hak akses admin dan pemain.

**Q: Kenapa pembayaran manual, bukan payment gateway?**
A: Ini sesuai ruang lingkup tugas yang saya tentukan di awal; integrasi payment gateway seperti Midtrans sudah masuk dalam rencana pengembangan selanjutnya.

**Q: Bagaimana relasi antar tabel di database?**
A: Satu pemesanan (`pemesanan`) bisa memiliki banyak detail slot jam (`detail_pemesanan`) — relasi one-to-many. Ada juga tabel `tambahan` untuk item sewa tambahan dan `pemesanan_tambahan` sebagai tabel penghubung (many-to-many) antara pemesanan dan item tambahan.

---

## Tips Sebelum Presentasi

1. Siapkan data dummy di database sebelum presentasi (misal satu pesanan berstatus "menunggu verifikasi") agar tidak perlu mengetik ulang saat demo.
2. Rekam video demo sebagai cadangan jika XAMPP/server bermasalah saat hari-H.
3. Pahami betul alur kode `Booking::store()` — kemungkinan besar akan ditanya untuk menjelaskan baris kodenya.
4. Buka phpMyAdmin di tab terpisah untuk menunjukkan perubahan data secara langsung setelah booking/approval.
5. Latihan sekali dengan stopwatch supaya tidak melebihi waktu yang diberikan.
