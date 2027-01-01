# Catatan Refactor Pertemuan 4

## Perbandingan Jumlah Baris

| File | Sebelum (Pertemuan 2) | Sesudah (Pertemuan 4) | Selisih |
| --- | --- | --- | --- |
| Mahasiswa.php | 33 baris | 45 baris | +12 baris |
| Produk.php | 25 baris | 31 baris | +6 baris |
| Total | 58 baris | 76 baris | +18 baris |

Selain itu ada 2 file baru: Semester.php dan Predikat.php untuk enum.

## Penjelasan

Jumlah baris bertambah bukan karena refactor gagal, tetapi karena ada
fitur baru yang ditambahkan sesuai tugas:

1. Constructor property promotion menghemat baris. Deklarasi properti
   terpisah dan pengisian $this->... di constructor tidak diperlukan lagi
   karena properti langsung ditulis di parameter constructor.
2. Ditambah const BATAS_SKS = 24 pada class Mahasiswa.
3. Ditambah counter static $jumlah dan method getJumlah() pada class
   Mahasiswa dan Produk untuk menghitung jumlah object yang dibuat.
4. Properti nim dijadikan readonly agar tidak bisa diubah setelah
   object dibuat.
5. Ditambah properti semester bertipe enum Semester, dan method
   predikat() sekarang mengembalikan enum Predikat, bukan string bebas.
6. Semua file memakai declare(strict_types=1) agar tipe data tidak
   dikonversi otomatis oleh PHP.

Kesimpulannya, kode menjadi sedikit lebih panjang karena fiturnya
bertambah, tetapi lebih ringkas pada bagian constructor, lebih aman
karena readonly dan strict_types, dan lebih rapi karena nilai tetap
memakai const dan enum, bukan string bebas.