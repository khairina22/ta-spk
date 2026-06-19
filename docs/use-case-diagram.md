# Use Case Diagram Sistem Rekomendasi AHP-TOPSIS

Dokumen ini disusun berdasarkan route, controller, service, model, dan view pada source code project Laravel. Sistem digunakan untuk membantu calon siswa memperoleh rekomendasi program studi berdasarkan metode AHP dan TOPSIS, serta membantu admin mengelola data pendukung sistem.

## 1. Aktor

| Aktor | Deskripsi |
| --- | --- |
| Pengunjung/Siswa | Pengguna umum yang mengakses halaman publik, mengisi data diri, nilai rapor, nilai mapel pendukung, kuesioner, dan melihat hasil rekomendasi program studi. |
| Admin | Pengelola sistem yang melakukan login untuk mengelola data master, bobot preferensi AHP, hasil rekomendasi, profil, dan setup data. |

## 2. Use Case Diagram

```mermaid
flowchart LR
    Siswa([Pengunjung/Siswa])
    Admin([Admin])

    subgraph Public["Sistem Rekomendasi AHP-TOPSIS - Public"]
        UC01((Melihat Halaman Home))
        UC02((Mengisi Form Data Siswa))
        UC03((Mengisi Nilai Rapor))
        UC04((Mengisi Nilai Mapel Pendukung))
        UC05((Mengisi Kuesioner))
        UC06((Melihat Hasil Rekomendasi))
        UC07((Menghitung Rekomendasi TOPSIS))
        UC08((Menyimpan Hasil Rekomendasi))
    end

    subgraph AdminArea["Sistem Rekomendasi AHP-TOPSIS - Admin"]
        UC09((Login Admin))
        UC10((Logout Admin))
        UC11((Melihat Dashboard))
        UC12((Mengelola Data Prodi))
        UC12A((Melihat Data Prodi))
        UC12B((Menambah Data Prodi))
        UC12C((Mengubah Data Prodi))
        UC12D((Menghapus Data Prodi))
        UC13((Mengelola Data Mapel))
        UC13A((Melihat Data Mapel))
        UC13B((Menambah Data Mapel))
        UC13C((Mengubah Data Mapel))
        UC13D((Menghapus Data Mapel))
        UC14((Mengelola Pertanyaan Kuesioner))
        UC14A((Melihat Pertanyaan Kuesioner))
        UC14B((Menambah Pertanyaan Kuesioner))
        UC14C((Mengubah Pertanyaan Kuesioner))
        UC14D((Menghapus Pertanyaan Kuesioner))
        UC15((Mengelola Preferensi Bobot AHP))
        UC16((Melihat Data Hasil Rekomendasi))
        UC17((Menghapus Data Hasil Rekomendasi))
        UC18((Mengelola Profil Admin))
        UC19((Mengganti Password Admin))
        UC20((Melakukan Setup/Clear Data))
    end

    Siswa --> UC01
    Siswa --> UC02
    Siswa --> UC06

    UC02 -. include .-> UC03
    UC02 -. include .-> UC04
    UC02 -. include .-> UC05
    UC06 -. include .-> UC07
    UC06 -. include .-> UC08

    Admin --> UC09
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
    Admin --> UC17
    Admin --> UC18
    Admin --> UC20

    UC18 -. include .-> UC19
    UC12 -. include .-> UC12A
    UC12 -. include .-> UC12B
    UC12 -. include .-> UC12C
    UC12 -. include .-> UC12D
    UC13 -. include .-> UC13A
    UC13 -. include .-> UC13B
    UC13 -. include .-> UC13C
    UC13 -. include .-> UC13D
    UC14 -. include .-> UC14A
    UC14 -. include .-> UC14B
    UC14 -. include .-> UC14C
    UC14 -. include .-> UC14D
```

## 3. Daftar Use Case

| ID | Use Case | Aktor | Tujuan |
| --- | --- | --- | --- |
| UC01 | Melihat Halaman Home | Pengunjung/Siswa | Melihat ringkasan sistem dan data jumlah siswa, prodi, mapel, serta pertanyaan. |
| UC02 | Mengisi Form Data Siswa | Pengunjung/Siswa | Mengirim data diri siswa sebagai dasar proses rekomendasi. |
| UC03 | Mengisi Nilai Rapor | Pengunjung/Siswa | Memasukkan nilai rapor semester 1 sampai 5. |
| UC04 | Mengisi Nilai Mapel Pendukung | Pengunjung/Siswa | Memasukkan nilai mata pelajaran pendukung untuk setiap mapel. |
| UC05 | Mengisi Kuesioner | Pengunjung/Siswa | Menjawab pertanyaan kuesioner yang berkaitan dengan prodi. |
| UC06 | Melihat Hasil Rekomendasi | Pengunjung/Siswa | Melihat ranking rekomendasi program studi. |
| UC07 | Menghitung Rekomendasi TOPSIS | Sistem | Mengolah data siswa, bobot AHP, dan alternatif prodi menggunakan TOPSIS. |
| UC08 | Menyimpan Hasil Rekomendasi | Sistem | Menyimpan nilai preferensi dan ranking ke database. |
| UC09 | Login Admin | Admin | Masuk ke halaman administrasi sistem. |
| UC10 | Logout Admin | Admin | Keluar dari sesi admin. |
| UC11 | Melihat Dashboard | Admin | Melihat statistik siswa, hasil rekomendasi, prodi, mapel, dan prodi paling direkomendasikan. |
| UC12 | Mengelola Data Prodi | Admin | Menambah, melihat, mengubah, dan menghapus data program studi beserta mapel pendukung. |
| UC12A | Melihat Data Prodi | Admin | Melihat daftar program studi yang tersimpan. |
| UC12B | Menambah Data Prodi | Admin | Menambahkan program studi baru dan memilih mapel pendukung. |
| UC12C | Mengubah Data Prodi | Admin | Mengubah nama program studi dan relasi mapel pendukung. |
| UC12D | Menghapus Data Prodi | Admin | Menghapus data program studi. |
| UC13 | Mengelola Data Mapel | Admin | Menambah, melihat, mengubah, dan menghapus data mata pelajaran. |
| UC13A | Melihat Data Mapel | Admin | Melihat daftar mata pelajaran yang tersimpan. |
| UC13B | Menambah Data Mapel | Admin | Menambahkan data mata pelajaran baru. |
| UC13C | Mengubah Data Mapel | Admin | Mengubah nama mata pelajaran. |
| UC13D | Menghapus Data Mapel | Admin | Menghapus data mata pelajaran. |
| UC14 | Mengelola Pertanyaan Kuesioner | Admin | Menambah, melihat, mengubah, dan menghapus pertanyaan kuesioner per prodi. |
| UC14A | Melihat Pertanyaan Kuesioner | Admin | Melihat daftar pertanyaan kuesioner beserta prodi terkait. |
| UC14B | Menambah Pertanyaan Kuesioner | Admin | Menambahkan pertanyaan kuesioner untuk prodi tertentu. |
| UC14C | Mengubah Pertanyaan Kuesioner | Admin | Mengubah isi pertanyaan atau prodi terkait. |
| UC14D | Menghapus Pertanyaan Kuesioner | Admin | Menghapus pertanyaan kuesioner. |
| UC15 | Mengelola Preferensi Bobot AHP | Admin | Mengatur bobot kriteria melalui matriks perbandingan AHP. |
| UC16 | Melihat Data Hasil Rekomendasi | Admin | Melihat daftar hasil rekomendasi siswa. |
| UC17 | Menghapus Data Hasil Rekomendasi | Admin | Menghapus hasil rekomendasi per siswa, minggu ini, bulan ini, tahun ini, atau seluruh data. |
| UC18 | Mengelola Profil Admin | Admin | Melihat dan memperbarui nama, username, dan email admin. |
| UC19 | Mengganti Password Admin | Admin | Mengganti password akun admin. |
| UC20 | Melakukan Setup/Clear Data | Admin | Mengosongkan data aplikasi tertentu untuk memulai input data baru. |

## 4. Spesifikasi Use Case

### UC01 - Melihat Halaman Home

| Elemen | Keterangan |
| --- | --- |
| Aktor | Pengunjung/Siswa |
| Precondition | Sistem dapat diakses. |
| Alur Utama | Pengunjung membuka halaman utama. Sistem menghitung jumlah siswa, prodi, mapel, dan pertanyaan kuesioner. Sistem menampilkan halaman home beserta ringkasan data. |
| Alur Alternatif | Jika data belum tersedia, sistem tetap menampilkan halaman home dengan ringkasan bernilai 0. |
| Postcondition | Pengunjung melihat informasi awal sistem. |

### UC02 - Mengisi Form Data Siswa

| Elemen | Keterangan |
| --- | --- |
| Aktor | Pengunjung/Siswa |
| Precondition | Form pendaftaran dapat diakses. |
| Alur Utama | Pengunjung membuka halaman daftar. Pengunjung mengisi data diri, nilai rapor, nilai mapel pendukung, dan jawaban kuesioner. Sistem memvalidasi input. Sistem menyimpan atau memperbarui data siswa berdasarkan NISN. Sistem mengarahkan pengguna ke halaman rekomendasi. |
| Alur Alternatif | Jika input tidak valid atau ada pertanyaan yang belum dijawab, sistem menampilkan pesan validasi dan meminta pengguna memperbaiki data. |
| Postcondition | Data siswa, nilai rapor, nilai mapel, dan jawaban kuesioner tersimpan. |

### UC06 - Melihat Hasil Rekomendasi

| Elemen | Keterangan |
| --- | --- |
| Aktor | Pengunjung/Siswa |
| Precondition | Data siswa sudah tersimpan. |
| Alur Utama | Sistem mengambil data siswa, nilai, dan jawaban kuesioner. Sistem mengambil bobot preferensi AHP. Sistem membentuk decision matrix untuk setiap alternatif prodi. Sistem menghitung ranking menggunakan TOPSIS. Sistem menyimpan hasil rekomendasi. Sistem menampilkan top 3 rekomendasi dan detail hasil. |
| Alur Alternatif | Jika bobot preferensi belum tersedia, sistem menggunakan bobot default. Jika ID siswa tidak ditemukan, sistem menampilkan halaman tidak ditemukan. |
| Postcondition | Hasil rekomendasi tersimpan dan ditampilkan kepada siswa. |

### UC09 - Login Admin

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin memiliki akun yang terdaftar. |
| Alur Utama | Admin membuka halaman login. Admin mengisi username dan password. Sistem memvalidasi input dan melakukan autentikasi. Jika berhasil, sistem membuat sesi login dan mengarahkan admin ke dashboard. |
| Alur Alternatif | Jika username atau password salah, sistem menampilkan pesan login gagal. |
| Postcondition | Admin berhasil masuk ke halaman administrasi. |

### UC11 - Melihat Dashboard

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka dashboard. Sistem menghitung total siswa, hasil rekomendasi, prodi, dan mapel. Sistem mengambil data prodi yang paling banyak direkomendasikan. Sistem menampilkan ringkasan statistik dan daftar prodi. |
| Alur Alternatif | Jika belum ada hasil rekomendasi, sistem menampilkan dashboard tanpa prodi teratas. |
| Postcondition | Admin melihat kondisi ringkas data pada sistem. |

### UC12 - Mengelola Data Prodi

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka menu data prodi. Sistem menampilkan daftar prodi. Admin dapat memilih aksi tambah, edit, atau hapus prodi. Sistem memproses aksi sesuai pilihan admin. |
| Alur Alternatif | Jika nama prodi kosong atau mapel pendukung tidak dipilih, sistem menampilkan pesan validasi. |
| Postcondition | Data prodi dan relasi mapel pendukung berhasil diperbarui. |

#### Rincian UC12 - Mengelola Data Prodi

| ID | Use Case Turunan | Alur Utama |
| --- | --- | --- |
| UC12A | Melihat Data Prodi | Admin membuka menu prodi. Sistem mengambil data prodi dengan pagination dan menampilkan daftar prodi. |
| UC12B | Menambah Data Prodi | Admin membuka form tambah prodi. Sistem menampilkan daftar mapel. Admin mengisi nama prodi dan memilih minimal satu mapel pendukung. Sistem memvalidasi input, menyimpan prodi baru, dan menyimpan relasi mapel pendukung. |
| UC12C | Mengubah Data Prodi | Admin memilih data prodi yang akan diedit. Sistem menampilkan form edit beserta mapel yang tersedia dan mapel yang sudah terhubung. Admin mengubah data. Sistem memvalidasi input, memperbarui prodi, dan memperbarui relasi mapel pendukung. |
| UC12D | Menghapus Data Prodi | Admin memilih aksi hapus pada data prodi. Sistem menghapus data prodi dan menampilkan pesan sukses. |

### UC13 - Mengelola Data Mapel

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka menu data mapel. Sistem menampilkan daftar mapel. Admin dapat memilih aksi tambah, edit, atau hapus mapel. Sistem memproses aksi sesuai pilihan admin. |
| Alur Alternatif | Jika nama mapel kosong, sistem menampilkan pesan validasi. |
| Postcondition | Data mapel berhasil diperbarui. |

#### Rincian UC13 - Mengelola Data Mapel

| ID | Use Case Turunan | Alur Utama |
| --- | --- | --- |
| UC13A | Melihat Data Mapel | Admin membuka menu mapel. Sistem mengambil data mapel dengan pagination dan menampilkan daftar mapel. |
| UC13B | Menambah Data Mapel | Admin membuka form tambah mapel. Admin mengisi nama mapel. Sistem memvalidasi input dan menyimpan data mapel baru. |
| UC13C | Mengubah Data Mapel | Admin memilih data mapel yang akan diedit. Sistem menampilkan form edit. Admin mengubah nama mapel. Sistem memvalidasi input dan memperbarui data mapel. |
| UC13D | Menghapus Data Mapel | Admin memilih aksi hapus pada data mapel. Sistem menghapus data mapel dan menampilkan pesan sukses. |

### UC14 - Mengelola Pertanyaan Kuesioner

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login dan data prodi tersedia. |
| Alur Utama | Admin membuka menu pertanyaan kuesioner. Sistem menampilkan daftar pertanyaan. Admin dapat memilih aksi tambah, edit, atau hapus pertanyaan. Sistem memproses aksi sesuai pilihan admin. |
| Alur Alternatif | Jika prodi tidak dipilih atau pertanyaan kosong, sistem menampilkan pesan validasi. |
| Postcondition | Data pertanyaan kuesioner berhasil diperbarui. |

#### Rincian UC14 - Mengelola Pertanyaan Kuesioner

| ID | Use Case Turunan | Alur Utama |
| --- | --- | --- |
| UC14A | Melihat Pertanyaan Kuesioner | Admin membuka menu kuesioner. Sistem mengambil pertanyaan beserta data prodi dengan pagination dan menampilkan daftar pertanyaan. |
| UC14B | Menambah Pertanyaan Kuesioner | Admin membuka form tambah pertanyaan. Sistem menampilkan daftar prodi. Admin memilih prodi dan mengisi pertanyaan. Sistem memvalidasi input dan menyimpan pertanyaan baru. |
| UC14C | Mengubah Pertanyaan Kuesioner | Admin memilih pertanyaan yang akan diedit. Sistem menampilkan form edit dan daftar prodi. Admin mengubah prodi atau isi pertanyaan. Sistem memvalidasi input dan memperbarui pertanyaan. |
| UC14D | Menghapus Pertanyaan Kuesioner | Admin memilih aksi hapus pada data pertanyaan. Sistem menghapus pertanyaan dan menampilkan pesan sukses. |

### UC15 - Mengelola Preferensi Bobot AHP

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka halaman preferensi. Admin mengisi nilai perbandingan antar kriteria Nilai Rapor, Mapel Pendukung, dan Kuesioner. Sistem menghitung bobot AHP, lambda max, CI, RI, dan CR. Jika CR <= 0,1, sistem menyimpan bobot preferensi. |
| Alur Alternatif | Jika nilai perbandingan tidak valid, sistem menampilkan pesan validasi. Jika CR > 0,1, sistem menolak penyimpanan dan meminta admin memperbaiki perbandingan. |
| Postcondition | Bobot kriteria AHP berhasil tersimpan jika matriks konsisten. |

### UC16 - Melihat Data Hasil Rekomendasi

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka halaman hasil rekomendasi. Sistem mengambil hasil rekomendasi terbaru dengan ranking 1 sampai 3 per siswa. Sistem menampilkan hasil yang dikelompokkan berdasarkan siswa. |
| Alur Alternatif | Jika belum ada hasil rekomendasi, sistem menampilkan daftar kosong. |
| Postcondition | Admin melihat daftar hasil rekomendasi siswa. |

### UC17 - Menghapus Data Hasil Rekomendasi

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login dan data hasil rekomendasi tersedia. |
| Alur Utama | Admin memilih aksi hapus hasil. Sistem menghapus hasil berdasarkan pilihan admin, yaitu per siswa, minggu ini, bulan ini, tahun ini, atau seluruh data. Sistem menampilkan pesan sukses. |
| Alur Alternatif | Jika data yang dipilih tidak tersedia, sistem tetap kembali ke halaman hasil dengan kondisi data terbaru. |
| Postcondition | Data hasil rekomendasi sesuai pilihan berhasil dihapus. |

### UC18 - Mengelola Profil Admin

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka halaman profil. Admin mengubah nama, username, atau email. Sistem memvalidasi input dan memastikan username/email tidak digunakan akun lain. Sistem menyimpan perubahan profil. |
| Alur Alternatif | Jika input tidak valid atau username/email sudah digunakan, sistem menampilkan pesan validasi. |
| Postcondition | Profil admin berhasil diperbarui. |

### UC19 - Mengganti Password Admin

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka form ubah password. Admin mengisi password lama, password baru, dan konfirmasi password. Sistem memvalidasi input dan mencocokkan password lama. Sistem menyimpan password baru dalam bentuk hash. |
| Alur Alternatif | Jika password lama salah atau konfirmasi password tidak sesuai, sistem menampilkan pesan error. |
| Postcondition | Password admin berhasil diganti. |

### UC20 - Melakukan Setup/Clear Data

| Elemen | Keterangan |
| --- | --- |
| Aktor | Admin |
| Precondition | Admin sudah login. |
| Alur Utama | Admin membuka halaman setup. Admin menjalankan aksi clear data. Sistem mengosongkan tabel hasil rekomendasi, preferensi, jawaban kuesioner, pertanyaan kuesioner, nilai mapel, nilai rapor, relasi prodi-mapel, prodi, mapel, dan siswa. Sistem mengarahkan admin ke dashboard dengan pesan sukses. |
| Alur Alternatif | Jika proses database gagal, perubahan tidak selesai dan perlu ditangani oleh administrator sistem. |
| Postcondition | Data aplikasi tertentu berhasil dikosongkan. |

## 5. Relasi Include

| Use Case Utama | Include | Keterangan |
| --- | --- | --- |
| Mengisi Form Data Siswa | Mengisi Nilai Rapor | Nilai rapor menjadi bagian dari form pendaftaran siswa. |
| Mengisi Form Data Siswa | Mengisi Nilai Mapel Pendukung | Nilai mapel pendukung menjadi input untuk kriteria TOPSIS. |
| Mengisi Form Data Siswa | Mengisi Kuesioner | Jawaban kuesioner menjadi input untuk kriteria TOPSIS. |
| Melihat Hasil Rekomendasi | Menghitung Rekomendasi TOPSIS | Hasil rekomendasi diperoleh melalui perhitungan TOPSIS. |
| Melihat Hasil Rekomendasi | Menyimpan Hasil Rekomendasi | Setelah dihitung, ranking disimpan sebagai riwayat hasil. |
| Mengelola Profil Admin | Mengganti Password Admin | Penggantian password merupakan bagian dari pengelolaan akun admin. |
| Mengelola Data Prodi | Melihat Data Prodi | Daftar prodi menjadi dasar sebelum admin menambah, mengubah, atau menghapus data. |
| Mengelola Data Prodi | Menambah Data Prodi | Admin dapat membuat data prodi baru. |
| Mengelola Data Prodi | Mengubah Data Prodi | Admin dapat memperbarui data prodi yang sudah ada. |
| Mengelola Data Prodi | Menghapus Data Prodi | Admin dapat menghapus data prodi yang tidak digunakan. |
| Mengelola Data Mapel | Melihat Data Mapel | Daftar mapel menjadi dasar sebelum admin menambah, mengubah, atau menghapus data. |
| Mengelola Data Mapel | Menambah Data Mapel | Admin dapat membuat data mapel baru. |
| Mengelola Data Mapel | Mengubah Data Mapel | Admin dapat memperbarui nama mapel yang sudah ada. |
| Mengelola Data Mapel | Menghapus Data Mapel | Admin dapat menghapus data mapel yang tidak digunakan. |
| Mengelola Pertanyaan Kuesioner | Melihat Pertanyaan Kuesioner | Daftar pertanyaan menjadi dasar sebelum admin menambah, mengubah, atau menghapus data. |
| Mengelola Pertanyaan Kuesioner | Menambah Pertanyaan Kuesioner | Admin dapat membuat pertanyaan baru untuk prodi tertentu. |
| Mengelola Pertanyaan Kuesioner | Mengubah Pertanyaan Kuesioner | Admin dapat memperbarui isi pertanyaan atau prodi terkait. |
| Mengelola Pertanyaan Kuesioner | Menghapus Pertanyaan Kuesioner | Admin dapat menghapus pertanyaan yang tidak digunakan. |
