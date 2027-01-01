# Diagram Hierarki Pertemuan 5

```mermaid
classDiagram
    Pegawai <|-- Guru
    Pegawai <|-- Staf
    Pegawai <|-- Honorer
    Sekolah o-- Pegawai

    class Pegawai {
        #string nama
        #float gajiPokok
        +hitungGaji() float
        +info() string [final]
    }
    class Guru {
        -int jamMengajar
        +hitungGaji() float
    }
    class Staf {
        -string bagian
        +hitungGaji() float
    }
    class Honorer {
        -int jamKerja
        -float gajiPerJam
        +hitungGaji() float
    }
    class Sekolah {
        -array daftarPegawai
        +tambahPegawai()
        +totalGaji() float
    }
```

## Catatan

- Guru, Staf, dan Honorer adalah turunan Pegawai (inheritance, relasi "is-a").
- Sekolah memiliki daftar Pegawai (komposisi, relasi "has-a").
- Percobaan override `info()` di Guru menghasilkan error:
  `Fatal error: Cannot override final method Pegawai::info()`
  karena `info()` di Pegawai ditandai `final`.