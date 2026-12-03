# Retensi dan pencarian Audit Log

MojoPedia menampilkan catatan yang dibuat dalam **30 hari terakhir**, dihitung mundur dari waktu pencarian. Aplikasi menghapus catatan yang lebih lama dari 30 hari saat pembersihan berjalan.

## Mencari aktivitas

Buka menu **Audit Log** pada dashboard Super Admin, Admin Pusat, atau Admin. Gunakan **Dari tanggal** dan **Sampai tanggal** untuk mempersempit pencarian dalam masa retensi. Filter tanggal dan waktu yang ditampilkan menggunakan WIB.

Hasil dapat disaring menurut jenis aktivitas, nama atau email pelaku, serta hasil aktivitas. Tombol **Reset** menghapus filter dan menampilkan kembali riwayat 30 hari terakhir.

## Pembersihan otomatis

Scheduler Laravel menjadwalkan pembersihan Audit Log setiap hari melalui perintah `model:prune`. Jadwal harian ini berjalan jika scheduler aktif di server. Aplikasi juga membersihkan catatan kedaluwarsa ketika halaman Audit Log dibuka. Saat mencatat aktivitas baru, aplikasi memeriksa apakah pembersihan perlu dijalankan, dengan jeda enam jam yang diatur melalui cache.
