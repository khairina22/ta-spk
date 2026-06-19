# Sequence Diagram PlantUML Sistem AHP-TOPSIS

Dokumen ini dibuat berdasarkan source code Laravel yang ada pada project. Diagram memakai pola MVC Laravel, tidak menambahkan participant Database, dan tidak memasukkan factory, seeder, migration, config, middleware bawaan, vendor, session, cache, atau file teknis Laravel lain.

## Daftar Artefak yang Ditemukan

Controller:

- `SiswaController`
- `RekomendasiController`
- `AuthController`
- `DashboardController`
- `ProdiController`
- `MapelController`
- `KuesionerController`
- `PreferensiController`
- `HasilRekomendasiController`
- `ProfileController`
- `SetupController`

Model:

- `User`
- `Siswa`
- `NilaiRapor`
- `NilaiMapel`
- `Mapel`
- `Prodi`
- `PertanyaanKuesioner`
- `JawabanKuesioner`
- `Preferensi`
- `HasilRekomendasi`

Service:

- `AhpService`
- `TopsisService`

Request:

- `StoreSiswaRequest`

View:

- `admin.auth.login`
- `admin.dashboard`
- `admin.hasil.index`
- `admin.kuesioner.create`
- `admin.kuesioner.edit`
- `admin.kuesioner.index`
- `admin.mapel.create`
- `admin.mapel.edit`
- `admin.mapel.index`
- `admin.preferensi.edit`
- `admin.preferensi.index`
- `admin.profile.edit`
- `admin.profile.password`
- `admin.profile.show`
- `admin.prodi.create`
- `admin.prodi.edit`
- `admin.prodi.index`
- `admin.setup.index`
- `layouts.admin`
- `layouts.public`
- `public.form`
- `public.home`
- `public.result`
- `public.partials.topsis-matrix-table`
- `welcome`

Catatan: Pada source code, `PreferensiController` tidak memiliki method `store()` dan `destroy()`. Pengelolaan preferensi AHP dilakukan melalui `index()`, `edit()`, dan `update()`. Method `update()` menghitung bobot dengan `AhpService`, lalu menyimpan ulang data `Preferensi` jika nilai CR konsisten.

## Catatan Implementasi Sequence ke Kode

Bagian ini untuk menjelaskan hubungan setiap sequence diagram dengan implementasi kode

1. Admin Login
   Implementasi ada di `AuthController`. Form login ditampilkan oleh `showLogin()` pada `app/Http/Controllers/Admin/AuthController.php:12`. Validasi input login memakai `$request->validate()` pada baris 19. Percabangan `alt` login berhasil/gagal berasal dari `if (Auth::attempt(...))` pada baris 24. Jika berhasil diarahkan ke dashboard pada baris 26, jika gagal kembali dengan error pada baris 29.

2. Admin Logout
   Implementasi ada di `AuthController::logout()` pada `app/Http/Controllers/Admin/AuthController.php:32`. Proses logout dilakukan pada method tersebut, lalu redirect ke `admin.login` pada baris 37. Diagram tidak memasukkan session sebagai participant karena session termasuk teknis Laravel yang tidak diminta masuk diagram.

3. Admin Menambah Data Prodi
   Implementasi form tambah ada di `ProdiController::create()` pada `app/Http/Controllers/Admin/ProdiController.php:17`. Data `Mapel` untuk pilihan mapel pendukung diambil sebelum view `admin.prodi.create` ditampilkan pada baris 20. Penyimpanan ada di `store()` baris 23, validasi pada baris 25, `Prodi::create()` pada baris 35, relasi mapel disimpan dengan `mapel()->sync()` pada baris 37, lalu redirect pada baris 38. `alt` validasi berhasil/gagal mengikuti mekanisme `$request->validate()`.

4. Admin Mengedit Data Prodi
   Implementasi ada di `ProdiController::edit()` dan `update()`. Form edit dimulai pada `app/Http/Controllers/Admin/ProdiController.php:41`, relasi mapel dimuat dengan `$prodi->load('mapel')` pada baris 44, lalu view `admin.prodi.edit` pada baris 45. Update ada pada baris 48, validasi pada baris 50, perubahan nama prodi pada baris 60, sinkronisasi mapel pada baris 62, dan redirect pada baris 63.

5. Admin Menghapus Data Prodi
   Implementasi ada di `ProdiController::destroy()` pada `app/Http/Controllers/Admin/ProdiController.php:66`. Proses hapus memakai `$prodi->delete()` pada baris 68. Tidak ada `alt` gagal eksplisit di diagram karena kode tidak membuat branch gagal manual.

6. Admin Menambah Data Mapel
   Implementasi form tambah ada di `MapelController::create()` pada `app/Http/Controllers/Admin/MapelController.php:17`, lalu view `admin.mapel.create` pada baris 19. Penyimpanan ada di `store()` baris 22, validasi pada baris 24, `Mapel::create()` pada baris 25, dan redirect pada baris 26.

7. Admin Mengedit Data Mapel
   Implementasi ada di `MapelController::edit()` pada `app/Http/Controllers/Admin/MapelController.php:29` dan `update()` pada baris 34. View edit ditampilkan pada baris 31. Validasi update pada baris 36, perubahan data mapel pada baris 37, lalu redirect pada baris 38.

8. Admin Menghapus Data Mapel
   Implementasi ada di `MapelController::destroy()` pada `app/Http/Controllers/Admin/MapelController.php:41`. Proses hapus memakai `$mapel->delete()` pada baris 43. Tidak ada `alt` gagal eksplisit karena branch tersebut tidak ada di kode.

9. Admin Menambah Kuesioner
   Implementasi form tambah ada di `KuesionerController::create()` pada `app/Http/Controllers/Admin/KuesionerController.php:18`. Daftar prodi diambil dengan `Prodi::all()` pada baris 20, lalu view `admin.kuesioner.create` pada baris 21. Penyimpanan ada di `store()` baris 24, validasi pada baris 26, `PertanyaanKuesioner::create()` pada baris 30, dan redirect pada baris 31.

10. Admin Mengedit Kuesioner
   Implementasi ada di `KuesionerController::edit()` pada `app/Http/Controllers/Admin/KuesionerController.php:34` dan `update()` pada baris 40. Daftar prodi untuk pilihan edit diambil pada baris 36, view edit pada baris 37, validasi pada baris 42, update pertanyaan pada baris 46, dan redirect pada baris 47.

11. Admin Menghapus Kuesioner
   Implementasi ada di `KuesionerController::destroy()` pada `app/Http/Controllers/Admin/KuesionerController.php:50`. Proses hapus memakai `$kuesioner->delete()` pada baris 52. Sama seperti hapus prodi/mapel, tidak ada branch gagal manual di kode.

12. Admin Melihat Preferensi AHP
   Implementasi ada di `PreferensiController::index()` pada `app/Http/Controllers/Admin/PreferensiController.php:12`. Data preferensi diambil dari `Preferensi::all()`, lalu view `admin.preferensi.index` ditampilkan pada baris 15.

13. Admin Membuka Form Edit Preferensi AHP
   Implementasi ada di `PreferensiController::edit()` pada `app/Http/Controllers/Admin/PreferensiController.php:18`. Data preferensi dan daftar kriteria disiapkan, lalu view `admin.preferensi.edit` ditampilkan pada baris 22.

14. Admin Menyimpan Preferensi AHP
   Implementasi ada di `PreferensiController::update()` pada `app/Http/Controllers/Admin/PreferensiController.php:25`. Validasi matriks dilakukan pada baris 27. Perhitungan bobot AHP memakai `AhpService::computeWeights()` pada baris 45. `alt` konsisten/tidak konsisten berasal dari `if ($res['cr'] <= 0.1)` pada baris 48. Jika konsisten, data lama dikosongkan dengan `Preferensi::truncate()` pada baris 49, lalu `loop` penyimpanan bobot setiap kriteria berasal dari `foreach ($criteria as $i => $k)` pada baris 51 dan `Preferensi::create()` pada baris 52. Jika tidak konsisten, controller kembali dengan error pada baris 57.

15. Admin Melihat Dashboard
   Implementasi ada di `DashboardController::index()` pada `app/Http/Controllers/Admin/DashboardController.php:15`. Total siswa, hasil, prodi, dan mapel dihitung pada baris 17 sampai 20. Data prodi paling direkomendasikan diambil pada baris 22, dan `alt` ada karena kode mengecek `if ($topProdiData)` pada baris 28. Jika ada data, prodi dicari dengan `Prodi::find()` pada baris 29. Data grafik/rekap diambil pada baris 32 sampai 38, lalu view `admin.dashboard` ditampilkan pada baris 40.

16. Admin Melihat Hasil Rekomendasi
   Implementasi ada di `HasilRekomendasiController::index()` pada `app/Http/Controllers/Admin/HasilRekomendasiController.php:12`. Daftar siswa hasil terbaru diambil pada baris 14 sampai 19. Data hasil beserta relasi siswa dan prodi diambil pada baris 21 sampai 26. Pengelompokan data untuk tampilan dilakukan dengan `setCollection()` pada baris 28, lalu view `admin.hasil.index` ditampilkan pada baris 34.

17. Admin Menghapus Hasil Rekomendasi
   Implementasi ada di beberapa method `HasilRekomendasiController`. Hapus per siswa ada di `destroy(Siswa $siswa)` pada `app/Http/Controllers/Admin/HasilRekomendasiController.php:37`, dengan proses delete pada baris 39. Hapus minggu ini ada di `destroyWeek()` baris 45 dan delete pada baris 50. Hapus bulan ini ada di `destroyMonth()` baris 56 dan delete pada baris 60 sampai 62. Hapus tahun ini ada di `destroyYear()` baris 68 dan delete pada baris 72 sampai 73. Hapus semua hasil ada di `destroyAll()` baris 79 dan `query()->delete()` pada baris 81. `alt` pada diagram mewakili pilihan aksi hapus yang memang tersedia sebagai route berbeda.

18. Admin Melihat dan Mengedit Profil
   Implementasi ada di `ProfileController`. Profil ditampilkan oleh `show()` pada `app/Http/Controllers/Admin/ProfileController.php:12`, form edit oleh `edit()` pada baris 19, dan penyimpanan profil oleh `update()` pada baris 26. Validasi memakai `$request->validate()` pada baris 29 sampai 44. Data admin login diambil dari `$request->user()` pada baris 28, lalu disimpan dengan `$admin->update($data)` pada baris 47.

19. Admin Mengubah Password
   Implementasi ada di `ProfileController::editPassword()` pada `app/Http/Controllers/Admin/ProfileController.php:55` dan `updatePassword()` pada baris 60. Validasi password dilakukan pada baris 62 sampai 70. Percabangan `alt` berasal dari pengecekan `Hash::check()` pada baris 74. Jika password lama salah, controller kembali dengan error pada baris 75 sampai 78. Jika benar, password baru dienkripsi dengan `Hash::make()` dan disimpan pada baris 81 sampai 83.

20. Siswa Mengisi Form Rekomendasi
   Implementasi form ada di `SiswaController::create()` pada `app/Http/Controllers/SiswaController.php:30`. Penyimpanan ada di `SiswaController::store(StoreSiswaRequest $request)` pada baris 35. Validasi memakai `StoreSiswaRequest`, dengan `rules()` pada `app/Http/Requests/StoreSiswaRequest.php:15` dan validasi kelengkapan jawaban pada `withValidator()` baris 51 sampai 59. Jika valid, data diambil dengan `$request->validated()` pada `SiswaController.php:37`. Data siswa disimpan dengan `Siswa::updateOrCreate()` pada baris 40, nilai rapor pada baris 50, `loop` nilai mapel berasal dari `foreach ($mapelInput...)` pada baris 63, dan `NilaiMapel::updateOrCreate()` pada baris 67. Pertanyaan kuesioner diambil pada baris 74, `loop` jawaban berasal dari `foreach ($data['jawaban']...)` pada baris 75, pengecekan pertanyaan ada pada baris 76, dan jawaban disimpan pada baris 80. Setelah itu redirect ke hasil rekomendasi pada baris 86.

21. Siswa Melihat Hasil Rekomendasi
   Implementasi ada di `RekomendasiController::show($id, TopsisService $topsis)` pada `app/Http/Controllers/RekomendasiController.php:15`. Data siswa dicari dengan `findOrFail()` pada baris 17, sehingga `alt` ditemukan/tidak ditemukan berasal dari perilaku method tersebut. Bobot preferensi diambil pada baris 18. Matriks keputusan dibuat dengan `TopsisService::buildDecisionMatrixForStudent()` pada baris 27, lalu perhitungan TOPSIS detail memakai `runWithDetails()` pada baris 28. Hasil lama dihapus pada baris 32. `loop` simpan ranking berasal dari `foreach ($results as $r)` pada baris 33 dan `HasilRekomendasi::create()` pada baris 34. Data prodi untuk tampilan diambil pada baris 43, lalu view `public.result` ditampilkan pada baris 45. Detail `loop` per prodi dan per kriteria juga ada di `TopsisService`, terutama `foreach ($prodis as $prodi)` pada `app/Services/TopsisService.php:120`, `foreach ($mapelIds as $mpId)` pada baris 126, dan loop perhitungan TOPSIS pada baris 28 sampai 86.

## 1. Admin Login

```plantuml
@startuml
title 1. Admin Login

actor Admin
participant AuthController
participant Request
participant User
participant "admin.auth.login" as LoginView
participant "admin.dashboard" as DashboardView

Admin -> AuthController: 1. Akses showLogin()
AuthController -> LoginView: 2. render view login
LoginView -->> Admin: 3. tampilkan form login

Admin -> AuthController: 4. kirim username dan password
AuthController -> Request: 5. validate(username, password)

alt 6. Validasi berhasil
    Request -->> AuthController: 7. data login valid
    AuthController -> User: 8. periksa kredensial admin
    alt 9. Kredensial benar
        User -->> AuthController: 10. autentikasi berhasil
        AuthController -> DashboardView: 11. redirect ke admin.dashboard
        DashboardView -->> Admin: 12. tampilkan dashboard admin
    else 13. Kredensial salah
        User -->> AuthController: 14. autentikasi gagal
        AuthController -->> Admin: 15. kembali ke form login dengan error
    end
else 16. Validasi gagal
    Request -->> AuthController: 17. pesan error validasi
    AuthController -->> Admin: 18. kembali ke form login
end

@enduml
```

## 2. Admin Logout

```plantuml
@startuml
title 2. Admin Logout

actor Admin
participant AuthController
participant "admin.auth.login" as LoginView

Admin -> AuthController: 1. kirim request logout()
AuthController -> AuthController: 2. proses logout admin
AuthController -> LoginView: 3. redirect ke admin.login
LoginView -->> Admin: 4. tampilkan form login

@enduml
```

## 3. Admin Menambah Data Prodi

```plantuml
@startuml
title 3. Admin Menambah Data Prodi

actor Admin
participant ProdiController
participant Request
participant Prodi
participant Mapel
participant "admin.prodi.create" as CreateView
participant "admin.prodi.index" as IndexView

Admin -> ProdiController: 1. akses create()
ProdiController -> Mapel: 2. all()
Mapel -->> ProdiController: 3. daftar mapel
ProdiController -> CreateView: 4. render form tambah prodi
CreateView -->> Admin: 5. tampilkan form tambah prodi

Admin -> ProdiController: 6. kirim data store()
ProdiController -> Request: 7. validate(nama_prodi, mapel_id)

alt 8. Validasi berhasil
    Request -->> ProdiController: 9. data prodi valid
    ProdiController -> Prodi: 10. create(nama_prodi)
    Prodi -->> ProdiController: 11. prodi tersimpan
    ProdiController -> Prodi: 12. mapel()->sync(mapel_id)
    Prodi -->> ProdiController: 13. relasi mapel pendukung tersimpan
    ProdiController -> IndexView: 14. redirect ke admin.prodi.index
    IndexView -->> Admin: 15. tampilkan daftar prodi
else 16. Validasi gagal
    Request -->> ProdiController: 17. pesan error validasi
    ProdiController -->> Admin: 18. kembali ke form tambah prodi
end

@enduml
```

## 4. Admin Mengedit Data Prodi

```plantuml
@startuml
title 4. Admin Mengedit Data Prodi

actor Admin
participant ProdiController
participant Request
participant Prodi
participant Mapel
participant "admin.prodi.edit" as EditView
participant "admin.prodi.index" as IndexView

Admin -> ProdiController: 1. akses edit(Prodi)
ProdiController -> Mapel: 2. all()
Mapel -->> ProdiController: 3. daftar mapel
ProdiController -> Prodi: 4. load('mapel')
Prodi -->> ProdiController: 5. data prodi dan relasi mapel
ProdiController -> EditView: 6. render form edit prodi
EditView -->> Admin: 7. tampilkan form edit prodi

Admin -> ProdiController: 8. kirim data update()
ProdiController -> Request: 9. validate(nama_prodi, mapel_id)

alt 10. Validasi berhasil
    Request -->> ProdiController: 11. data update valid
    ProdiController -> Prodi: 12. update(nama_prodi)
    Prodi -->> ProdiController: 13. prodi diperbarui
    ProdiController -> Prodi: 14. mapel()->sync(mapel_id)
    Prodi -->> ProdiController: 15. relasi mapel pendukung diperbarui
    ProdiController -> IndexView: 16. redirect ke admin.prodi.index
    IndexView -->> Admin: 17. tampilkan daftar prodi
else 18. Validasi gagal
    Request -->> ProdiController: 19. pesan error validasi
    ProdiController -->> Admin: 20. kembali ke form edit prodi
end

@enduml
```

## 5. Admin Menghapus Data Prodi

```plantuml
@startuml
title 5. Admin Menghapus Data Prodi

actor Admin
participant ProdiController
participant Prodi
participant "admin.prodi.index" as IndexView

Admin -> ProdiController: 1. kirim destroy(Prodi)
ProdiController -> Prodi: 2. delete()
Prodi -->> ProdiController: 3. prodi dihapus
ProdiController -> IndexView: 4. kembali ke halaman daftar prodi
IndexView -->> Admin: 5. tampilkan pesan sukses

@enduml
```

## 6. Admin Menambah Data Mapel

```plantuml
@startuml
title 6. Admin Menambah Data Mapel

actor Admin
participant MapelController
participant Request
participant Mapel
participant "admin.mapel.create" as CreateView
participant "admin.mapel.index" as IndexView

Admin -> MapelController: 1. akses create()
MapelController -> CreateView: 2. render form tambah mapel
CreateView -->> Admin: 3. tampilkan form tambah mapel

Admin -> MapelController: 4. kirim data store()
MapelController -> Request: 5. validate(nama_mapel)

alt 6. Validasi berhasil
    Request -->> MapelController: 7. data mapel valid
    MapelController -> Mapel: 8. create(data)
    Mapel -->> MapelController: 9. mapel tersimpan
    MapelController -> IndexView: 10. redirect ke admin.mapel.index
    IndexView -->> Admin: 11. tampilkan daftar mapel
else 12. Validasi gagal
    Request -->> MapelController: 13. pesan error validasi
    MapelController -->> Admin: 14. kembali ke form tambah mapel
end

@enduml
```

## 7. Admin Mengedit Data Mapel

```plantuml
@startuml
title 7. Admin Mengedit Data Mapel

actor Admin
participant MapelController
participant Request
participant Mapel
participant "admin.mapel.edit" as EditView
participant "admin.mapel.index" as IndexView

Admin -> MapelController: 1. akses edit(Mapel)
MapelController -> EditView: 2. render form edit mapel
EditView -->> Admin: 3. tampilkan form edit mapel

Admin -> MapelController: 4. kirim data update()
MapelController -> Request: 5. validate(nama_mapel)

alt 6. Validasi berhasil
    Request -->> MapelController: 7. data update valid
    MapelController -> Mapel: 8. update(data)
    Mapel -->> MapelController: 9. mapel diperbarui
    MapelController -> IndexView: 10. redirect ke admin.mapel.index
    IndexView -->> Admin: 11. tampilkan daftar mapel
else 12. Validasi gagal
    Request -->> MapelController: 13. pesan error validasi
    MapelController -->> Admin: 14. kembali ke form edit mapel
end

@enduml
```

## 8. Admin Menghapus Data Mapel

```plantuml
@startuml
title 8. Admin Menghapus Data Mapel

actor Admin
participant MapelController
participant Mapel
participant "admin.mapel.index" as IndexView

Admin -> MapelController: 1. kirim destroy(Mapel)
MapelController -> Mapel: 2. delete()
Mapel -->> MapelController: 3. mapel dihapus
MapelController -> IndexView: 4. kembali ke halaman daftar mapel
IndexView -->> Admin: 5. tampilkan pesan sukses

@enduml
```

## 9. Admin Menambah Kuesioner

```plantuml
@startuml
title 9. Admin Menambah Kuesioner

actor Admin
participant KuesionerController
participant Request
participant PertanyaanKuesioner
participant Prodi
participant "admin.kuesioner.create" as CreateView
participant "admin.kuesioner.index" as IndexView

Admin -> KuesionerController: 1. akses create()
KuesionerController -> Prodi: 2. all()
Prodi -->> KuesionerController: 3. daftar prodi
KuesionerController -> CreateView: 4. render form tambah pertanyaan
CreateView -->> Admin: 5. tampilkan form tambah kuesioner

Admin -> KuesionerController: 6. kirim data store()
KuesionerController -> Request: 7. validate(prodi_id, pertanyaan)

alt 8. Validasi berhasil
    Request -->> KuesionerController: 9. data pertanyaan valid
    KuesionerController -> PertanyaanKuesioner: 10. create(data)
    PertanyaanKuesioner -->> KuesionerController: 11. pertanyaan tersimpan
    KuesionerController -> IndexView: 12. redirect ke admin.kuesioner.index
    IndexView -->> Admin: 13. tampilkan daftar kuesioner
else 14. Validasi gagal
    Request -->> KuesionerController: 15. pesan error validasi
    KuesionerController -->> Admin: 16. kembali ke form tambah kuesioner
end

@enduml
```

## 10. Admin Mengedit Kuesioner

```plantuml
@startuml
title 10. Admin Mengedit Kuesioner

actor Admin
participant KuesionerController
participant Request
participant PertanyaanKuesioner
participant Prodi
participant "admin.kuesioner.edit" as EditView
participant "admin.kuesioner.index" as IndexView

Admin -> KuesionerController: 1. akses edit(PertanyaanKuesioner)
KuesionerController -> Prodi: 2. all()
Prodi -->> KuesionerController: 3. daftar prodi
KuesionerController -> EditView: 4. render form edit pertanyaan
EditView -->> Admin: 5. tampilkan form edit kuesioner

Admin -> KuesionerController: 6. kirim data update()
KuesionerController -> Request: 7. validate(prodi_id, pertanyaan)

alt 8. Validasi berhasil
    Request -->> KuesionerController: 9. data update valid
    KuesionerController -> PertanyaanKuesioner: 10. update(data)
    PertanyaanKuesioner -->> KuesionerController: 11. pertanyaan diperbarui
    KuesionerController -> IndexView: 12. redirect ke admin.kuesioner.index
    IndexView -->> Admin: 13. tampilkan daftar kuesioner
else 14. Validasi gagal
    Request -->> KuesionerController: 15. pesan error validasi
    KuesionerController -->> Admin: 16. kembali ke form edit kuesioner
end

@enduml
```

## 11. Admin Menghapus Kuesioner

```plantuml
@startuml
title 11. Admin Menghapus Kuesioner

actor Admin
participant KuesionerController
participant PertanyaanKuesioner
participant "admin.kuesioner.index" as IndexView

Admin -> KuesionerController: 1. kirim destroy(PertanyaanKuesioner)
KuesionerController -> PertanyaanKuesioner: 2. delete()
PertanyaanKuesioner -->> KuesionerController: 3. pertanyaan dihapus
KuesionerController -> IndexView: 4. kembali ke halaman daftar kuesioner
IndexView -->> Admin: 5. tampilkan pesan sukses

@enduml
```

## 12. Admin Melihat Preferensi AHP

```plantuml
@startuml
title 12. Admin Melihat Preferensi AHP

actor Admin
participant PreferensiController
participant Preferensi
participant "admin.preferensi.index" as IndexView

Admin -> PreferensiController: 1. akses index()
PreferensiController -> Preferensi: 2. all()
Preferensi -->> PreferensiController: 3. daftar preferensi
PreferensiController -> IndexView: 4. render view daftar preferensi
IndexView -->> Admin: 5. tampilkan bobot preferensi AHP

@enduml
```

## 13. Admin Membuka Form Edit Preferensi AHP

```plantuml
@startuml
title 13. Admin Membuka Form Edit Preferensi AHP

actor Admin
participant PreferensiController
participant Preferensi
participant "admin.preferensi.edit" as EditView

Admin -> PreferensiController: 1. akses edit()
PreferensiController -> Preferensi: 2. all()
Preferensi -->> PreferensiController: 3. daftar preferensi
PreferensiController -> EditView: 4. render form matriks perbandingan
EditView -->> Admin: 5. tampilkan form edit preferensi AHP

@enduml
```

## 14. Admin Menyimpan Preferensi AHP

```plantuml
@startuml
title 14. Admin Menyimpan Preferensi AHP

actor Admin
participant PreferensiController
participant Request
participant AhpService
participant Preferensi
participant "admin.preferensi.edit" as EditView

Admin -> PreferensiController: 1. kirim data update()
PreferensiController -> Request: 2. validate(matrix.0.1, matrix.0.2, matrix.1.2)

alt 3. Validasi input berhasil
    Request -->> PreferensiController: 4. data matriks valid
    PreferensiController -> AhpService: 5. computeWeights(matrix)
    AhpService -->> PreferensiController: 6. hasil bobot, lambda_max, CI, RI, CR
    alt 7. CR <= 0.1
        PreferensiController -> Preferensi: 8. truncate()
        Preferensi -->> PreferensiController: 9. preferensi lama dikosongkan
        loop 10. setiap kriteria
            PreferensiController -> Preferensi: 11. create(kriteria, bobot)
            Preferensi -->> PreferensiController: 12. bobot kriteria tersimpan
        end
        PreferensiController -> EditView: 13. redirect kembali dengan success dan ahp_result
        EditView -->> Admin: 14. tampilkan status Konsisten
    else 15. CR > 0.1
        PreferensiController -> EditView: 16. redirect kembali dengan error dan ahp_result
        EditView -->> Admin: 17. tampilkan status Tidak Konsisten
    end
else 18. Validasi input gagal
    Request -->> PreferensiController: 19. pesan error validasi
    PreferensiController -> EditView: 20. kembali ke form edit preferensi
    EditView -->> Admin: 21. tampilkan error validasi
end

@enduml
```

## 15. Admin Melihat Dashboard

```plantuml
@startuml
title 15. Admin Melihat Dashboard

actor Admin
participant DashboardController
participant Siswa
participant HasilRekomendasi
participant Prodi
participant Mapel
participant "admin.dashboard" as DashboardView

Admin -> DashboardController: 1. akses index()
DashboardController -> Siswa: 2. count()
Siswa -->> DashboardController: 3. total siswa
DashboardController -> HasilRekomendasi: 4. count()
HasilRekomendasi -->> DashboardController: 5. total hasil rekomendasi
DashboardController -> Prodi: 6. count()
Prodi -->> DashboardController: 7. total prodi
DashboardController -> Mapel: 8. count()
Mapel -->> DashboardController: 9. total mapel
DashboardController -> HasilRekomendasi: 10. ambil prodi paling banyak direkomendasikan
HasilRekomendasi -->> DashboardController: 11. data prodi teratas

alt 12. Data prodi teratas tersedia
    DashboardController -> Prodi: 13. find(prodi_id)
    Prodi -->> DashboardController: 14. data mostRecommendedProdi
else 15. Data prodi teratas tidak tersedia
    DashboardController -->> DashboardController: 16. mostRecommendedProdi bernilai null
end

DashboardController -> HasilRekomendasi: 17. ambil jumlah rekomendasi per prodi
HasilRekomendasi -->> DashboardController: 18. recommendedCounts
DashboardController -> Prodi: 19. with('mapel')->orderBy('nama_prodi')->get()
Prodi -->> DashboardController: 20. daftar prodi dan mapel
DashboardController -> DashboardView: 21. render view dashboard
DashboardView -->> Admin: 22. tampilkan dashboard

@enduml
```

## 16. Admin Melihat Hasil Rekomendasi

```plantuml
@startuml
title 16. Admin Melihat Hasil Rekomendasi

actor Admin
participant HasilRekomendasiController
participant HasilRekomendasi
participant "admin.hasil.index" as HasilView

Admin -> HasilRekomendasiController: 1. akses index()
HasilRekomendasiController -> HasilRekomendasi: 2. ambil siswa_id hasil terbaru dengan ranking <= 3
HasilRekomendasi -->> HasilRekomendasiController: 3. daftar siswa hasil rekomendasi
HasilRekomendasiController -> HasilRekomendasi: 4. with('siswa','prodi') untuk ranking <= 3
HasilRekomendasi -->> HasilRekomendasiController: 5. data hasil rekomendasi lengkap

loop 6. setiap siswa pada halaman hasil
    HasilRekomendasiController -> HasilRekomendasiController: 7. kelompokkan hasil berdasarkan siswa_id
    HasilRekomendasiController -->> HasilRekomendasiController: 8. hasil per siswa siap ditampilkan
end

HasilRekomendasiController -> HasilView: 9. render view hasil rekomendasi
HasilView -->> Admin: 10. tampilkan daftar hasil rekomendasi

@enduml
```

## 17. Admin Menghapus Hasil Rekomendasi

```plantuml
@startuml
title 17. Admin Menghapus Hasil Rekomendasi

actor Admin
participant HasilRekomendasiController
participant Siswa
participant HasilRekomendasi
participant "admin.hasil.index" as HasilView

Admin -> HasilRekomendasiController: 1. pilih aksi hapus hasil rekomendasi

alt 2. Hapus hasil per siswa
    HasilRekomendasiController -> Siswa: 3. terima model Siswa dari route
    Siswa -->> HasilRekomendasiController: 4. data siswa
    HasilRekomendasiController -> HasilRekomendasi: 5. hapus hasil berdasarkan siswa_id
    HasilRekomendasi -->> HasilRekomendasiController: 6. hasil siswa terhapus
else 7. Hapus hasil minggu ini
    HasilRekomendasiController -> HasilRekomendasi: 8. hapus hasil pada rentang minggu ini
    HasilRekomendasi -->> HasilRekomendasiController: 9. hasil minggu ini terhapus
else 10. Hapus hasil bulan ini
    HasilRekomendasiController -> HasilRekomendasi: 11. hapus hasil pada bulan dan tahun berjalan
    HasilRekomendasi -->> HasilRekomendasiController: 12. hasil bulan ini terhapus
else 13. Hapus hasil tahun ini
    HasilRekomendasiController -> HasilRekomendasi: 14. hapus hasil pada tahun berjalan
    HasilRekomendasi -->> HasilRekomendasiController: 15. hasil tahun ini terhapus
else 16. Hapus semua hasil
    HasilRekomendasiController -> HasilRekomendasi: 17. query()->delete()
    HasilRekomendasi -->> HasilRekomendasiController: 18. semua hasil terhapus
end

HasilRekomendasiController -> HasilView: 19. redirect ke admin.hasil.index
HasilView -->> Admin: 20. tampilkan pesan sukses

@enduml
```

## 18. Admin Melihat dan Mengedit Profil

```plantuml
@startuml
title 18. Admin Melihat dan Mengedit Profil

actor Admin
participant ProfileController
participant Request
participant User
participant "admin.profile.show" as ShowView
participant "admin.profile.edit" as EditView

Admin -> ProfileController: 1. akses show()
ProfileController -> Request: 2. user()
Request -->> ProfileController: 3. data admin login
ProfileController -> ShowView: 4. render view profil
ShowView -->> Admin: 5. tampilkan profil admin

Admin -> ProfileController: 6. akses edit()
ProfileController -> Request: 7. user()
Request -->> ProfileController: 8. data admin login
ProfileController -> EditView: 9. render form edit profil
EditView -->> Admin: 10. tampilkan form edit profil

Admin -> ProfileController: 11. kirim data update()
ProfileController -> Request: 12. validate(name, username, email)

alt 13. Validasi berhasil
    Request -->> ProfileController: 14. data profil valid
    ProfileController -> Request: 15. user()
    Request -->> ProfileController: 16. data admin login
    ProfileController -> User: 17. update(data profil)
    User -->> ProfileController: 18. profil diperbarui
    ProfileController -> ShowView: 19. redirect ke admin.profile.show
    ShowView -->> Admin: 20. tampilkan pesan sukses
else 21. Validasi gagal
    Request -->> ProfileController: 22. pesan error validasi
    ProfileController -> EditView: 23. kembali ke form edit profil
    EditView -->> Admin: 24. tampilkan error validasi
end

@enduml
```

## 19. Admin Mengubah Password

```plantuml
@startuml
title 19. Admin Mengubah Password

actor Admin
participant ProfileController
participant Request
participant Hash
participant User
participant "admin.profile.password" as PasswordView
participant "admin.profile.show" as ShowView

Admin -> ProfileController: 1. akses editPassword()
ProfileController -> PasswordView: 2. render form ubah password
PasswordView -->> Admin: 3. tampilkan form ubah password

Admin -> ProfileController: 4. kirim data updatePassword()
ProfileController -> Request: 5. validate(current_password, password, confirmation)

alt 6. Validasi berhasil
    Request -->> ProfileController: 7. data password valid
    ProfileController -> Request: 8. user()
    Request -->> ProfileController: 9. data admin login
    ProfileController -> Hash: 10. check(current_password, admin.password)
    alt 11. Password lama sesuai
        Hash -->> ProfileController: 12. true
        ProfileController -> Hash: 13. make(password baru)
        Hash -->> ProfileController: 14. password terenkripsi
        ProfileController -> User: 15. update(password)
        User -->> ProfileController: 16. password diperbarui
        ProfileController -> ShowView: 17. redirect ke admin.profile.show
        ShowView -->> Admin: 18. tampilkan pesan sukses
    else 19. Password lama tidak sesuai
        Hash -->> ProfileController: 20. false
        ProfileController -> PasswordView: 21. kembali ke form dengan error
        PasswordView -->> Admin: 22. tampilkan error password lama
    end
else 23. Validasi gagal
    Request -->> ProfileController: 24. pesan error validasi
    ProfileController -> PasswordView: 25. kembali ke form ubah password
    PasswordView -->> Admin: 26. tampilkan error validasi
end

@enduml
```

## 20. Siswa Mengisi Form Rekomendasi

```plantuml
@startuml
title 20. Siswa Mengisi Form Rekomendasi

actor "Siswa" as SiswaUser
participant SiswaController
participant StoreSiswaRequest
participant PertanyaanKuesioner
participant Siswa
participant NilaiRapor
participant NilaiMapel
participant JawabanKuesioner
participant "public.form" as FormView
participant "public.result" as ResultView

SiswaUser -> SiswaController: 1. akses create()
SiswaController -> FormView: 2. render form rekomendasi
FormView -->> SiswaUser: 3. tampilkan form rekomendasi

SiswaUser -> StoreSiswaRequest: 4. kirim data form rekomendasi
StoreSiswaRequest -> StoreSiswaRequest: 5. rules() dan messages()
StoreSiswaRequest -> PertanyaanKuesioner: 6. pluck('id') untuk validasi semua pertanyaan
PertanyaanKuesioner -->> StoreSiswaRequest: 7. daftar id pertanyaan

alt 8. Validasi berhasil
    StoreSiswaRequest -->> SiswaController: 9. validated()
    SiswaController -> Siswa: 10. updateOrCreate() berdasarkan nisn
    Siswa -->> SiswaController: 11. data siswa tersimpan
    SiswaController -> NilaiRapor: 12. updateOrCreate() nilai semester 1-5
    NilaiRapor -->> SiswaController: 13. nilai rapor tersimpan
    loop 14. setiap data mapel yang diisi
        SiswaController -> NilaiMapel: 15. updateOrCreate() nilai mapel semester 3-5
        NilaiMapel -->> SiswaController: 16. nilai mapel tersimpan
    end
    SiswaController -> PertanyaanKuesioner: 17. with('prodi')->get()->keyBy('id')
    PertanyaanKuesioner -->> SiswaController: 18. daftar pertanyaan beserta prodi
    loop 19. setiap jawaban kuesioner
        SiswaController -> JawabanKuesioner: 20. updateOrCreate() jawaban siswa
        JawabanKuesioner -->> SiswaController: 21. jawaban tersimpan
    end
    SiswaController -> ResultView: 22. redirect ke rekomendasi.show
    ResultView -->> SiswaUser: 23. lanjut ke halaman hasil rekomendasi
else 24. Validasi gagal
    StoreSiswaRequest -->> SiswaController: 25. pesan error validasi
    SiswaController -> FormView: 26. kembali ke form rekomendasi
    FormView -->> SiswaUser: 27. tampilkan error validasi
end

@enduml
```

## 21. Siswa Melihat Hasil Rekomendasi

```plantuml
@startuml
title 21. Siswa Melihat Hasil Rekomendasi

actor "Siswa" as SiswaUser
participant RekomendasiController
participant Siswa
participant Preferensi
participant TopsisService
participant Prodi
participant NilaiRapor
participant NilaiMapel
participant JawabanKuesioner
participant HasilRekomendasi
participant "public.result" as ResultView

SiswaUser -> RekomendasiController: 1. akses show(id)
RekomendasiController -> Siswa: 2. with(nilaiRapor, nilaiMapel, jawabanKuesioner)->findOrFail(id)

alt 3. Data siswa ditemukan
    Siswa -->> RekomendasiController: 4. data siswa lengkap
    RekomendasiController -> Preferensi: 5. pluck('bobot','kriteria')
    Preferensi -->> RekomendasiController: 6. bobot kriteria AHP
    RekomendasiController -> TopsisService: 7. buildDecisionMatrixForStudent(siswa)
    TopsisService -> Prodi: 8. with('mapel','pertanyaan')->get()
    Prodi -->> TopsisService: 9. daftar alternatif prodi
    TopsisService -> NilaiRapor: 10. average()
    NilaiRapor -->> TopsisService: 11. nilai rata-rata rapor
    loop 12. setiap prodi
        TopsisService -> NilaiMapel: 13. ambil nilai mapel pendukung siswa
        NilaiMapel -->> TopsisService: 14. nilai mapel pendukung
        TopsisService -> JawabanKuesioner: 15. ambil jawaban kuesioner sesuai prodi
        JawabanKuesioner -->> TopsisService: 16. nilai kuesioner
    end
    TopsisService -->> RekomendasiController: 17. decision matrix
    RekomendasiController -> TopsisService: 18. runWithDetails(matrix, weights)
    TopsisService -->> RekomendasiController: 19. hasil perhitungan TOPSIS dan ranking
    RekomendasiController -> HasilRekomendasi: 20. hapus hasil lama siswa
    HasilRekomendasi -->> RekomendasiController: 21. hasil lama terhapus
    loop 22. setiap hasil ranking
        RekomendasiController -> HasilRekomendasi: 23. create(hasil rekomendasi)
        HasilRekomendasi -->> RekomendasiController: 24. hasil rekomendasi tersimpan
    end
    RekomendasiController -> Prodi: 25. ambil data prodi berdasarkan matrix
    Prodi -->> RekomendasiController: 26. data prodi untuk tampilan
    RekomendasiController -> ResultView: 27. render view public.result
    ResultView -->> SiswaUser: 28. tampilkan hasil rekomendasi
else 29. Data siswa tidak ditemukan
    Siswa -->> RekomendasiController: 30. data tidak ditemukan
    RekomendasiController -->> SiswaUser: 31. tampilkan halaman error
end

@enduml
```
