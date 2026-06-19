
## 1. Class Diagram Model dan Relasi Data

```mermaid
classDiagram
    direction LR

    %% Models
    class User {
        +int id
        +string name
        +string username
        +string password
        +datetime created_at
        +datetime updated_at
        +fillable name
        +fillable username
        +fillable password
        +hidden password
    }

    class Siswa {
        +int id
        +string nama
        +string nisn
        +string asal_sekolah
        +string asal_jurusan
        +datetime created_at
        +datetime updated_at
        +nilaiRapor()
        +nilaiMapel()
        +jawabanKuesioner()
        +hasilRekomendasi()
    }

    class NilaiRapor {
        +int id
        +int siswa_id
        +decimal semester_1
        +decimal semester_2
        +decimal semester_3
        +decimal semester_4
        +decimal semester_5
        +datetime created_at
        +datetime updated_at
        +siswa()
        +average()
    }

    class NilaiMapel {
        +int id
        +int siswa_id
        +int mapel_id
        +decimal semester_3
        +decimal semester_4
        +decimal semester_5
        +datetime created_at
        +datetime updated_at
        +siswa()
        +mapel()
    }

    class Mapel {
        +int id
        +string nama_mapel
        +datetime created_at
        +datetime updated_at
        +prodi()
        +nilai()
    }

    class Prodi {
        +int id
        +string nama_prodi
        +datetime created_at
        +datetime updated_at
        +mapel()
        +pertanyaan()
        +hasilRekomendasi()
    }

    class PertanyaanKuesioner {
        +int id
        +int prodi_id
        +text pertanyaan
        +datetime created_at
        +datetime updated_at
        +prodi()
        +jawaban()
    }

    class JawabanKuesioner {
        +int id
        +int siswa_id
        +int pertanyaan_id
        +int prodi_id
        +int nilai_jawaban
        +datetime created_at
        +datetime updated_at
        +siswa()
        +pertanyaan()
        +prodi()
    }

    class Preferensi {
        +int id
        +string kriteria
        +decimal bobot
        +datetime created_at
        +datetime updated_at
    }

    class HasilRekomendasi {
        +int id
        +int siswa_id
        +int prodi_id
        +decimal nilai_preferensi
        +int ranking
        +datetime created_at
        +datetime updated_at
        +siswa()
        +prodi()
    }

    %% Model Relationships
    Siswa "1" --> "0..1" NilaiRapor : hasOne
    NilaiRapor "0..1" --> "1" Siswa : belongsTo

    Siswa "1" --> "0..*" NilaiMapel : hasMany
    NilaiMapel "0..*" --> "1" Siswa : belongsTo
    Mapel "1" --> "0..*" NilaiMapel : hasMany
    NilaiMapel "0..*" --> "1" Mapel : belongsTo

    Prodi "0..*" --> "0..*" Mapel : belongsToMany prodi_mapel
    Mapel "0..*" --> "0..*" Prodi : belongsToMany prodi_mapel

    Prodi "1" --> "0..*" PertanyaanKuesioner : hasMany
    PertanyaanKuesioner "0..*" --> "1" Prodi : belongsTo

    Siswa "1" --> "0..*" JawabanKuesioner : hasMany
    PertanyaanKuesioner "1" --> "0..*" JawabanKuesioner : hasMany
    JawabanKuesioner "0..*" --> "1" Siswa : belongsTo
    JawabanKuesioner "0..*" --> "1" PertanyaanKuesioner : belongsTo
    JawabanKuesioner "0..*" --> "1" Prodi : belongsTo

    Siswa "1" --> "0..*" HasilRekomendasi : hasMany
    Prodi "1" --> "0..*" HasilRekomendasi : hasMany
    HasilRekomendasi "0..*" --> "1" Siswa : belongsTo
    HasilRekomendasi "0..*" --> "1" Prodi : belongsTo
```

## 2. Class Diagram Controller-Service dan Alur Proses

```mermaid
classDiagram
    direction LR

    %% Requests
    class StoreSiswaRequest {
        +authorize()
        +rules()
        +messages()
        +withValidator(validator)
    }

    %% Controllers
    class AuthController {
        +showLogin()
        +login(Request request)
        +logout(Request request)
    }

    class DashboardController {
        +index()
    }

    class SiswaController {
        +home()
        +create()
        +store(StoreSiswaRequest request)
    }

    class RekomendasiController {
        +show(id, TopsisService topsis)
    }

    class ProdiController {
        +index()
        +create()
        +store(Request request)
        +edit(Prodi prodi)
        +update(Request request, Prodi prodi)
        +destroy(Prodi prodi)
    }

    class MapelController {
        +index()
        +create()
        +store(Request request)
        +edit(Mapel mapel)
        +update(Request request, Mapel mapel)
        +destroy(Mapel mapel)
    }

    class KuesionerController {
        +index()
        +create()
        +store(Request request)
        +edit(PertanyaanKuesioner kuesioner)
        +update(Request request, PertanyaanKuesioner kuesioner)
        +destroy(PertanyaanKuesioner kuesioner)
    }

    class PreferensiController {
        +index()
        +edit()
        +update(Request request, AhpService ahp)
    }

    class HasilRekomendasiController {
        +index()
        +destroy(Siswa siswa)
        +destroyWeek()
        +destroyMonth()
        +destroyYear()
        +destroyAll()
    }

    class SetupController {
        +index()
        +clearSeededData()
    }

    %% Services
    class AhpService {
        +computeWeights(array matrix) array
        #randomIndex(n)
    }

    class TopsisService {
        +run(array decisionMatrix, array weights) array
        +runWithDetails(array decisionMatrix, array weights) array
        #calculate(array decisionMatrix, array weights) array
        +buildDecisionMatrixForStudent(siswa)
    }

    %% Controller Dependencies
    AuthController ..> User : login admin

    DashboardController ..> Siswa : count
    DashboardController ..> HasilRekomendasi : statistik rekomendasi
    DashboardController ..> Prodi : statistik dan daftar prodi
    DashboardController ..> Mapel : count

    SiswaController ..> StoreSiswaRequest : validasi input
    SiswaController ..> Siswa : input data siswa
    SiswaController ..> NilaiRapor : input nilai rapor
    SiswaController ..> NilaiMapel : input nilai mapel
    SiswaController ..> JawabanKuesioner : input jawaban kuesioner
    SiswaController ..> PertanyaanKuesioner : ambil daftar pertanyaan
    SiswaController ..> Prodi : ringkasan home
    SiswaController ..> Mapel : ringkasan home

    RekomendasiController ..> Siswa : ambil data siswa
    RekomendasiController ..> Preferensi : ambil bobot AHP
    RekomendasiController ..> TopsisService : perhitungan TOPSIS
    RekomendasiController ..> HasilRekomendasi : simpan hasil rekomendasi
    RekomendasiController ..> Prodi : tampilkan alternatif prodi

    ProdiController ..> Prodi : CRUD prodi
    ProdiController ..> Mapel : relasi mapel pendukung

    MapelController ..> Mapel : CRUD mapel

    KuesionerController ..> PertanyaanKuesioner : CRUD kuesioner
    KuesionerController ..> Prodi : pilihan prodi

    PreferensiController ..> Preferensi : tampil/simpan bobot
    PreferensiController ..> AhpService : perhitungan AHP

    HasilRekomendasiController ..> HasilRekomendasi : tampil/hapus hasil
    HasilRekomendasiController ..> Siswa : hapus hasil per siswa

    SetupController ..> HasilRekomendasi : reset data
    SetupController ..> Preferensi : reset data
    SetupController ..> JawabanKuesioner : reset data
    SetupController ..> PertanyaanKuesioner : reset data
    SetupController ..> NilaiMapel : reset data
    SetupController ..> NilaiRapor : reset data
    SetupController ..> Prodi : reset data
    SetupController ..> Mapel : reset data
    SetupController ..> Siswa : reset data

    StoreSiswaRequest ..> PertanyaanKuesioner : validasi semua pertanyaan dijawab
    TopsisService ..> Prodi : build decision matrix
```

## Ringkasan Class yang Dimasukkan

Class model:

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

Class controller:

- `AuthController`
- `DashboardController`
- `SiswaController`
- `RekomendasiController`
- `ProdiController`
- `MapelController`
- `KuesionerController`
- `PreferensiController`
- `HasilRekomendasiController`
- `SetupController`

Class service dan request:

- `AhpService`
- `TopsisService`
- `StoreSiswaRequest`

