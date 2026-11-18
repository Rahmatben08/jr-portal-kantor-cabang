## Ringkasan Perubahan
<!-- Jelaskan secara singkat apa yang dikerjakan pada Pull Request ini -->

## Tahap / Issue Terkait
- Tahap: `Tahap ...`
- Issue: `#...`

## Cara Menguji
1. ...
2. ...

## Tangkapan Layar (Screenshot)
| Mobile (390px) | Desktop (1280px) |
|---|---|
| <!-- tempel screenshot mobile --> | <!-- tempel screenshot desktop --> |

## Checklist Kualitas & Keamanan
- [ ] `composer lint`, `composer test`, `composer analyse`, dan `npm run build` lulus
- [ ] Tidak ada `TODO:`, `dd(`, `dump(`, atau `console.log` baru yang tertinggal
- [ ] Seluruh elemen `<img>` memiliki atribut `alt` yang bermakna
- [ ] Tidak ada nominal santunan atau aturan hukum yang ditulis langsung (*hardcode*) di view/kode
- [ ] Tidak ada frasa terlarang (*"Anda berhak"*, *"pasti disetujui"*, *"pasti cair"*)
- [ ] **Ada migrasi database?** Sudah memiliki `down()` dan diuji rollback bolak-balik di PostgreSQL
- [ ] **Ada data pribadi baru?** Sudah dienkripsi (`encrypted` cast), tidak masuk log/email, dan masuk kebijakan retensi/anonimisasi
- [ ] **Ada perubahan akses data?** `Policy` dan tes matriks otorisasi (`peran x kantor`) sudah diperbarui
- [ ] Tidak ada kunci rahasia, kata sandi, atau `.env` yang ikut ter-commit
