# Sequence Diagram Sistem Rekomendasi AHP-TOPSIS

Dokumen ini disusun berdasarkan route, controller, request, service, model, dan view yang ada pada source code project Laravel. Diagram tidak memasukkan factory, seeder, migration, config, middleware bawaan, vendor, session, cache, maupun detail query SQL.

## 1. Menampilkan Halaman Home

```mermaid
sequenceDiagram
    actor Pengunjung
    participant SiswaController
    participant Siswa
    participant Prodi
    participant Mapel
    participant PertanyaanKuesioner
    participant HomeView as public.home

    Pengunjung->>SiswaController: 1. Akses route home()
    SiswaController->>Siswa: 2. count()
    Siswa-->>SiswaController: 3. total siswa
    SiswaController->>Prodi: 4. count()
    Prodi-->>SiswaController: 5. total prodi
    SiswaController->>Mapel: 6. count()
    Mapel-->>SiswaController: 7. total mapel
    SiswaController->>PertanyaanKuesioner: 8. count()
    PertanyaanKuesioner-->>SiswaController: 9. total pertanyaan
    SiswaController->>HomeView: 10. render view dengan summary
    HomeView-->>Pengunjung: 11. tampilkan halaman home
```

## 2. Menampilkan Form Pendaftaran Siswa

```mermaid
sequenceDiagram
    actor Pengunjung
    participant SiswaController
    participant FormView as public.form

    Pengunjung->>SiswaController: 1. Akses route siswa.create
    SiswaController->>FormView: 2. render view public.form
    FormView-->>Pengunjung: 3. tampilkan form pendaftaran
```

## 3. Menyimpan Data Siswa dan Jawaban Kuesioner

```mermaid
sequenceDiagram
    actor Pengunjung
    participant StoreSiswaRequest
    participant PertanyaanKuesioner
    participant SiswaController
    participant Siswa
    participant NilaiRapor
    participant NilaiMapel
    participant JawabanKuesioner

    Pengunjung->>StoreSiswaRequest: 1. Kirim form pendaftaran
    StoreSiswaRequest->>StoreSiswaRequest: 2. rules() dan messages()
    StoreSiswaRequest->>PertanyaanKuesioner: 3. pluck('id') untuk validasi semua pertanyaan
    PertanyaanKuesioner-->>StoreSiswaRequest: 4. daftar id pertanyaan
    StoreSiswaRequest-->>SiswaController: 5. validated()
    SiswaController->>Siswa: 6. updateOrCreate() berdasarkan nisn
    Siswa-->>SiswaController: 7. data siswa tersimpan
    SiswaController->>NilaiRapor: 8. updateOrCreate() nilai semester 1-5
    NilaiRapor-->>SiswaController: 9. nilai rapor tersimpan
    SiswaController->>NilaiMapel: 10. updateOrCreate() nilai mapel semester 3-5
    NilaiMapel-->>SiswaController: 11. nilai mapel tersimpan
    SiswaController->>PertanyaanKuesioner: 12. with('prodi')->get()->keyBy('id')
    PertanyaanKuesioner-->>SiswaController: 13. daftar pertanyaan beserta prodi
    SiswaController->>JawabanKuesioner: 14. updateOrCreate() jawaban setiap pertanyaan
    JawabanKuesioner-->>SiswaController: 15. jawaban kuesioner tersimpan
    SiswaController-->>Pengunjung: 16. redirect ke rekomendasi.show
```

## 4. Menghitung dan Menampilkan Rekomendasi Program Studi

```mermaid
sequenceDiagram
    actor Pengunjung
    participant RekomendasiController
    participant Siswa
    participant Preferensi
    participant TopsisService
    participant Prodi
    participant NilaiRapor
    participant NilaiMapel
    participant JawabanKuesioner
    participant HasilRekomendasi
    participant ResultView as public.result

    Pengunjung->>RekomendasiController: 1. Akses rekomendasi.show(id)
    RekomendasiController->>Siswa: 2. with(nilaiRapor, nilaiMapel, jawabanKuesioner)->findOrFail(id)
    Siswa-->>RekomendasiController: 3. data siswa lengkap
    RekomendasiController->>Preferensi: 4. pluck('bobot','kriteria')
    Preferensi-->>RekomendasiController: 5. bobot kriteria AHP
    RekomendasiController->>TopsisService: 6. buildDecisionMatrixForStudent(siswa)
    TopsisService->>Prodi: 7. with('mapel','pertanyaan')->get()
    Prodi-->>TopsisService: 8. daftar alternatif prodi
    TopsisService->>NilaiRapor: 9. average() dari relasi nilaiRapor
    NilaiRapor-->>TopsisService: 10. nilai rata-rata rapor
    TopsisService->>NilaiMapel: 11. nilaiMapel()->whereIn(...)->get()
    NilaiMapel-->>TopsisService: 12. nilai mapel pendukung
    TopsisService->>JawabanKuesioner: 13. jawabanKuesioner()->whereIn(...)->get()
    JawabanKuesioner-->>TopsisService: 14. nilai kuesioner per prodi
    TopsisService-->>RekomendasiController: 15. decision matrix
    RekomendasiController->>TopsisService: 16. runWithDetails(matrix, weights)
    TopsisService-->>RekomendasiController: 17. hasil perhitungan TOPSIS dan ranking
    RekomendasiController->>HasilRekomendasi: 18. hapus hasil lama siswa
    HasilRekomendasi-->>RekomendasiController: 19. hasil lama terhapus
    RekomendasiController->>HasilRekomendasi: 20. create() hasil ranking baru
    HasilRekomendasi-->>RekomendasiController: 21. hasil rekomendasi tersimpan
    RekomendasiController->>Prodi: 22. whereIn(id, array_keys(matrix))->get()->keyBy('id')
    Prodi-->>RekomendasiController: 23. data prodi untuk tampilan
    RekomendasiController->>ResultView: 24. render view public.result
    ResultView-->>Pengunjung: 25. tampilkan rekomendasi
```

## 5. Login Admin

```mermaid
sequenceDiagram
    actor Admin
    participant AuthController
    participant Request
    participant User
    participant LoginView as admin.auth.login

    Admin->>AuthController: 1. Akses showLogin()
    AuthController->>LoginView: 2. render view admin.auth.login
    LoginView-->>Admin: 3. tampilkan form login
    Admin->>AuthController: 4. Kirim username dan password
    AuthController->>Request: 5. validate(username, password)
    Request-->>AuthController: 6. data login valid
    AuthController->>User: 7. autentikasi berdasarkan username dan password
    User-->>AuthController: 8. status autentikasi
    AuthController-->>Admin: 9. redirect ke admin.dashboard atau kembali dengan error
```

## 6. Logout Admin

```mermaid
sequenceDiagram
    actor Admin
    participant AuthController

    Admin->>AuthController: 1. Kirim request logout()
    AuthController->>AuthController: 2. proses logout admin
    AuthController-->>Admin: 3. redirect ke admin.login
```

## 7. Menampilkan Dashboard Admin

```mermaid
sequenceDiagram
    actor Admin
    participant DashboardController
    participant Siswa
    participant HasilRekomendasi
    participant Prodi
    participant Mapel
    participant DashboardView as admin.dashboard

    Admin->>DashboardController: 1. Akses index()
    DashboardController->>Siswa: 2. count()
    Siswa-->>DashboardController: 3. total siswa
    DashboardController->>HasilRekomendasi: 4. count()
    HasilRekomendasi-->>DashboardController: 5. total hasil rekomendasi
    DashboardController->>Prodi: 6. count()
    Prodi-->>DashboardController: 7. total prodi
    DashboardController->>Mapel: 8. count()
    Mapel-->>DashboardController: 9. total mapel
    DashboardController->>HasilRekomendasi: 10. ambil prodi paling banyak direkomendasikan
    HasilRekomendasi-->>DashboardController: 11. data prodi teratas
    DashboardController->>Prodi: 12. find(prodi_id)
    Prodi-->>DashboardController: 13. data mostRecommendedProdi
    DashboardController->>HasilRekomendasi: 14. ambil jumlah rekomendasi per prodi
    HasilRekomendasi-->>DashboardController: 15. recommendedCounts
    DashboardController->>Prodi: 16. with('mapel')->orderBy('nama_prodi')->get()
    Prodi-->>DashboardController: 17. daftar prodi dan mapel
    DashboardController->>DashboardView: 18. render view admin.dashboard
    DashboardView-->>Admin: 19. tampilkan dashboard
```

## 8. Mengelola Data Prodi

```mermaid
sequenceDiagram
    actor Admin
    participant ProdiController
    participant Request
    participant Prodi
    participant Mapel
    participant IndexView as admin.prodi.index
    participant CreateView as admin.prodi.create
    participant EditView as admin.prodi.edit

    Admin->>ProdiController: 1. Akses index()
    ProdiController->>Prodi: 2. paginate(20)
    Prodi-->>ProdiController: 3. daftar prodi
    ProdiController->>IndexView: 4. render view admin.prodi.index
    IndexView-->>Admin: 5. tampilkan daftar prodi
    Admin->>ProdiController: 6. Akses create()
    ProdiController->>Mapel: 7. all()
    Mapel-->>ProdiController: 8. daftar mapel
    ProdiController->>CreateView: 9. render view admin.prodi.create
    CreateView-->>Admin: 10. tampilkan form tambah prodi
    Admin->>ProdiController: 11. Kirim data store()
    ProdiController->>Request: 12. validate(nama_prodi, mapel_id)
    Request-->>ProdiController: 13. data prodi valid
    ProdiController->>Prodi: 14. create(nama_prodi)
    Prodi-->>ProdiController: 15. prodi tersimpan
    ProdiController->>Prodi: 16. mapel()->sync(mapel_id)
    Prodi-->>ProdiController: 17. relasi mapel tersimpan
    ProdiController-->>Admin: 18. redirect ke admin.prodi.index
    Admin->>ProdiController: 19. Akses edit(Prodi)
    ProdiController->>Mapel: 20. all()
    Mapel-->>ProdiController: 21. daftar mapel
    ProdiController->>Prodi: 22. load('mapel')
    Prodi-->>ProdiController: 23. data prodi dan mapel terkait
    ProdiController->>EditView: 24. render view admin.prodi.edit
    EditView-->>Admin: 25. tampilkan form edit prodi
    Admin->>ProdiController: 26. Kirim data update()
    ProdiController->>Request: 27. validate(nama_prodi, mapel_id)
    Request-->>ProdiController: 28. data update valid
    ProdiController->>Prodi: 29. update(nama_prodi)
    Prodi-->>ProdiController: 30. prodi diperbarui
    ProdiController->>Prodi: 31. mapel()->sync(mapel_id)
    Prodi-->>ProdiController: 32. relasi mapel diperbarui
    ProdiController-->>Admin: 33. redirect ke admin.prodi.index
    Admin->>ProdiController: 34. Kirim destroy(Prodi)
    ProdiController->>Prodi: 35. delete()
    Prodi-->>ProdiController: 36. prodi dihapus
    ProdiController-->>Admin: 37. kembali dengan pesan sukses
```

## 9. Mengelola Data Mapel

```mermaid
sequenceDiagram
    actor Admin
    participant MapelController
    participant Request
    participant Mapel
    participant IndexView as admin.mapel.index
    participant CreateView as admin.mapel.create
    participant EditView as admin.mapel.edit

    Admin->>MapelController: 1. Akses index()
    MapelController->>Mapel: 2. paginate(20)
    Mapel-->>MapelController: 3. daftar mapel
    MapelController->>IndexView: 4. render view admin.mapel.index
    IndexView-->>Admin: 5. tampilkan daftar mapel
    Admin->>MapelController: 6. Akses create()
    MapelController->>CreateView: 7. render view admin.mapel.create
    CreateView-->>Admin: 8. tampilkan form tambah mapel
    Admin->>MapelController: 9. Kirim data store()
    MapelController->>Request: 10. validate(nama_mapel)
    Request-->>MapelController: 11. data mapel valid
    MapelController->>Mapel: 12. create(data)
    Mapel-->>MapelController: 13. mapel tersimpan
    MapelController-->>Admin: 14. redirect ke admin.mapel.index
    Admin->>MapelController: 15. Akses edit(Mapel)
    MapelController->>EditView: 16. render view admin.mapel.edit
    EditView-->>Admin: 17. tampilkan form edit mapel
    Admin->>MapelController: 18. Kirim data update()
    MapelController->>Request: 19. validate(nama_mapel)
    Request-->>MapelController: 20. data update valid
    MapelController->>Mapel: 21. update(data)
    Mapel-->>MapelController: 22. mapel diperbarui
    MapelController-->>Admin: 23. redirect ke admin.mapel.index
    Admin->>MapelController: 24. Kirim destroy(Mapel)
    MapelController->>Mapel: 25. delete()
    Mapel-->>MapelController: 26. mapel dihapus
    MapelController-->>Admin: 27. kembali dengan pesan sukses
```

## 10. Mengelola Pertanyaan Kuesioner

```mermaid
sequenceDiagram
    actor Admin
    participant KuesionerController
    participant Request
    participant PertanyaanKuesioner
    participant Prodi
    participant IndexView as admin.kuesioner.index
    participant CreateView as admin.kuesioner.create
    participant EditView as admin.kuesioner.edit

    Admin->>KuesionerController: 1. Akses index()
    KuesionerController->>PertanyaanKuesioner: 2. with('prodi')->paginate(20)
    PertanyaanKuesioner-->>KuesionerController: 3. daftar pertanyaan
    KuesionerController->>IndexView: 4. render view admin.kuesioner.index
    IndexView-->>Admin: 5. tampilkan daftar pertanyaan
    Admin->>KuesionerController: 6. Akses create()
    KuesionerController->>Prodi: 7. all()
    Prodi-->>KuesionerController: 8. daftar prodi
    KuesionerController->>CreateView: 9. render view admin.kuesioner.create
    CreateView-->>Admin: 10. tampilkan form pertanyaan
    Admin->>KuesionerController: 11. Kirim data store()
    KuesionerController->>Request: 12. validate(prodi_id, pertanyaan)
    Request-->>KuesionerController: 13. data pertanyaan valid
    KuesionerController->>PertanyaanKuesioner: 14. create(data)
    PertanyaanKuesioner-->>KuesionerController: 15. pertanyaan tersimpan
    KuesionerController-->>Admin: 16. redirect ke admin.kuesioner.index
    Admin->>KuesionerController: 17. Akses edit(PertanyaanKuesioner)
    KuesionerController->>Prodi: 18. all()
    Prodi-->>KuesionerController: 19. daftar prodi
    KuesionerController->>EditView: 20. render view admin.kuesioner.edit
    EditView-->>Admin: 21. tampilkan form edit pertanyaan
    Admin->>KuesionerController: 22. Kirim data update()
    KuesionerController->>Request: 23. validate(prodi_id, pertanyaan)
    Request-->>KuesionerController: 24. data update valid
    KuesionerController->>PertanyaanKuesioner: 25. update(data)
    PertanyaanKuesioner-->>KuesionerController: 26. pertanyaan diperbarui
    KuesionerController-->>Admin: 27. redirect ke admin.kuesioner.index
    Admin->>KuesionerController: 28. Kirim destroy(PertanyaanKuesioner)
    KuesionerController->>PertanyaanKuesioner: 29. delete()
    PertanyaanKuesioner-->>KuesionerController: 30. pertanyaan dihapus
    KuesionerController-->>Admin: 31. kembali dengan pesan sukses
```

## 11. Mengelola Preferensi Bobot AHP

```mermaid
sequenceDiagram
    actor Admin
    participant PreferensiController
    participant Request
    participant Preferensi
    participant AhpService
    participant IndexView as admin.preferensi.index
    participant EditView as admin.preferensi.edit

    Admin->>PreferensiController: 1. Akses index()
    PreferensiController->>Preferensi: 2. all()
    Preferensi-->>PreferensiController: 3. daftar preferensi
    PreferensiController->>IndexView: 4. render view admin.preferensi.index
    IndexView-->>Admin: 5. tampilkan bobot preferensi
    Admin->>PreferensiController: 6. Akses edit()
    PreferensiController->>Preferensi: 7. all()
    Preferensi-->>PreferensiController: 8. daftar preferensi
    PreferensiController->>EditView: 9. render view admin.preferensi.edit
    EditView-->>Admin: 10. tampilkan form matriks perbandingan
    Admin->>PreferensiController: 11. Kirim data update()
    PreferensiController->>Request: 12. validate(matrix.0.1, matrix.0.2, matrix.1.2)
    Request-->>PreferensiController: 13. data matriks valid
    PreferensiController->>AhpService: 14. computeWeights(matrix)
    AhpService-->>PreferensiController: 15. hasil bobot, lambda_max, CI, RI, CR
    alt CR <= 0.1
        PreferensiController->>Preferensi: 16. truncate()
        Preferensi-->>PreferensiController: 17. preferensi lama dikosongkan
        PreferensiController->>Preferensi: 18. create(kriteria, bobot)
        Preferensi-->>PreferensiController: 19. bobot preferensi tersimpan
        PreferensiController-->>Admin: 20. redirect kembali dengan success dan ahp_result
    else CR > 0.1
        PreferensiController-->>Admin: 21. redirect kembali dengan error dan ahp_result
    end
```

## 12. Menampilkan Data Hasil Rekomendasi Admin

```mermaid
sequenceDiagram
    actor Admin
    participant HasilRekomendasiController
    participant HasilRekomendasi
    participant HasilView as admin.hasil.index

    Admin->>HasilRekomendasiController: 1. Akses index()
    HasilRekomendasiController->>HasilRekomendasi: 2. ambil siswa_id hasil terbaru ranking <= 3
    HasilRekomendasi-->>HasilRekomendasiController: 3. daftar siswa hasil terbaru
    HasilRekomendasiController->>HasilRekomendasi: 4. with('siswa','prodi') untuk ranking <= 3
    HasilRekomendasi-->>HasilRekomendasiController: 5. hasil rekomendasi dikelompokkan per siswa
    HasilRekomendasiController->>HasilView: 6. render view admin.hasil.index
    HasilView-->>Admin: 7. tampilkan daftar hasil rekomendasi
```

## 13. Menghapus Hasil Rekomendasi

```mermaid
sequenceDiagram
    actor Admin
    participant HasilRekomendasiController
    participant Siswa
    participant HasilRekomendasi

    Admin->>HasilRekomendasiController: 1. Kirim destroy(Siswa)
    HasilRekomendasiController->>Siswa: 2. terima model Siswa dari route
    Siswa-->>HasilRekomendasiController: 3. data siswa
    HasilRekomendasiController->>HasilRekomendasi: 4. where('siswa_id', siswa.id)->delete()
    HasilRekomendasi-->>HasilRekomendasiController: 5. hasil rekomendasi siswa terhapus
    HasilRekomendasiController-->>Admin: 6. redirect ke admin.hasil.index

    Admin->>HasilRekomendasiController: 7. Kirim destroyWeek()
    HasilRekomendasiController->>HasilRekomendasi: 8. hapus hasil rekomendasi minggu ini
    HasilRekomendasi-->>HasilRekomendasiController: 9. data minggu ini terhapus
    HasilRekomendasiController-->>Admin: 10. redirect ke admin.hasil.index

    Admin->>HasilRekomendasiController: 11. Kirim destroyMonth()
    HasilRekomendasiController->>HasilRekomendasi: 12. hapus hasil rekomendasi bulan ini
    HasilRekomendasi-->>HasilRekomendasiController: 13. data bulan ini terhapus
    HasilRekomendasiController-->>Admin: 14. redirect ke admin.hasil.index

    Admin->>HasilRekomendasiController: 15. Kirim destroyYear()
    HasilRekomendasiController->>HasilRekomendasi: 16. hapus hasil rekomendasi tahun ini
    HasilRekomendasi-->>HasilRekomendasiController: 17. data tahun ini terhapus
    HasilRekomendasiController-->>Admin: 18. redirect ke admin.hasil.index

    Admin->>HasilRekomendasiController: 19. Kirim destroyAll()
    HasilRekomendasiController->>HasilRekomendasi: 20. query()->delete()
    HasilRekomendasi-->>HasilRekomendasiController: 21. semua hasil rekomendasi terhapus
    HasilRekomendasiController-->>Admin: 22. redirect ke admin.hasil.index
```

## 14. Mengelola Profil Admin

```mermaid
sequenceDiagram
    actor Admin
    participant ProfileController
    participant Request
    participant User
    participant Hash
    participant ShowView as admin.profile.show
    participant EditView as admin.profile.edit
    participant PasswordView as admin.profile.password

    Admin->>ProfileController: 1. Akses show()
    ProfileController->>Request: 2. user()
    Request-->>ProfileController: 3. data admin login
    ProfileController->>ShowView: 4. render view profil
    ShowView-->>Admin: 5. tampilkan profil admin

    Admin->>ProfileController: 6. Akses edit()
    ProfileController->>Request: 7. user()
    Request-->>ProfileController: 8. data admin login
    ProfileController->>EditView: 9. render form edit profil
    EditView-->>Admin: 10. tampilkan form edit profil

    Admin->>ProfileController: 11. Kirim update()
    ProfileController->>Request: 12. validate(name, username, email)
    Request-->>ProfileController: 13. data profil valid
    ProfileController->>Request: 14. user()
    Request-->>ProfileController: 15. data admin login
    ProfileController->>User: 16. update(data profil)
    User-->>ProfileController: 17. profil diperbarui
    ProfileController-->>Admin: 18. redirect ke admin.profile.show

    Admin->>ProfileController: 19. Akses editPassword()
    ProfileController->>PasswordView: 20. render form ubah password
    PasswordView-->>Admin: 21. tampilkan form ubah password

    Admin->>ProfileController: 22. Kirim updatePassword()
    ProfileController->>Request: 23. validate(current_password, password)
    Request-->>ProfileController: 24. data password valid
    ProfileController->>Request: 25. user()
    Request-->>ProfileController: 26. data admin login
    ProfileController->>Hash: 27. check(current_password, admin.password)
    alt Password lama sesuai
        Hash-->>ProfileController: 28. true
        ProfileController->>Hash: 29. make(password baru)
        Hash-->>ProfileController: 30. password terenkripsi
        ProfileController->>User: 31. update(password)
        User-->>ProfileController: 32. password diperbarui
        ProfileController-->>Admin: 33. redirect ke admin.profile.show
    else Password lama tidak sesuai
        Hash-->>ProfileController: 34. false
        ProfileController-->>Admin: 35. kembali ke form dengan error
    end
```

## 15. Menampilkan dan Menjalankan Setup Data

```mermaid
sequenceDiagram
    actor Admin
    participant SetupController
    participant SetupView as admin.setup.index

    Admin->>SetupController: 1. Akses index()
    SetupController->>SetupView: 2. render view admin.setup.index
    SetupView-->>Admin: 3. tampilkan halaman setup
    Admin->>SetupController: 4. Kirim clearSeededData()
    SetupController->>SetupController: 5. kosongkan data aplikasi sesuai daftar tabel pada controller
    SetupController-->>Admin: 6. redirect ke admin.dashboard
```
