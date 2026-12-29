# PBO PHP - Pertemuan 1

Nama: Muhamad Hadi Imam Alamsyah
NIM: 24.24.031235

## Program
- `prosedural.php` : menampilkan data 3 buku dengan array dan fungsi
- `oop.php` : menampilkan data 3 buku yang sama dengan class `Buku`

## 3 Perbedaan yang Saya Rasakan

1. Di prosedural, data buku disimpan sebagai array dan fungsi `tampilBuku()` terpisah dari datanya. Di OOP, data dan perilaku digabung di dalam class `Buku`, jadi setiap buku adalah objek yang bisa menampilkan dirinya sendiri dengan `$b->tampil()`.

2. Di prosedural, saya harus mengingat nama kunci array seperti `'judul'`, `'penulis'`, dan `'tahun'` setiap kali mengakses data, dan isinya bisa diubah bebas dari luar. Di OOP, properti dibuat `private`, jadi data lebih aman dan tidak bisa diubah sembarangan.

3. Di prosedural, menambah buku berarti menambah array baru. Di OOP, menambah buku terasa seperti membuat benda baru dari cetakan yang sama dengan `new Buku(...)`, jadi strukturnya lebih rapi kalau nanti datanya makin banyak.