# Sequence Diagram: Pelacakan, Balasan Penanya, dan Penilaian (`sequence-lacak-balas`)

Diagram urutan berikut merinci proses verifikasi kode tiket + PIN, perlindungan anti-enumerasi, pengiriman balasan oleh penanya, serta pemberian penilaian kepuasan (`FR-C3`, `FR-C8`).

```mermaid
sequenceDiagram
  autonumber
  actor Q as Penanya
  participant LW as TrackConsultation (Livewire)
  participant PIN as PinService
  participant RL as RateLimiter (Cache)
  participant ACT as AddRequesterMessage (Action)
  participant DB as PostgreSQL
  participant QM as Queue (Database)

  Q->>LW: Masukkan Kode Tiket + PIN 6 digit
  LW->>PIN: verifyTicketAccess(ticketCode, inputPin, ipHash)
  PIN->>RL: Cek kunci percobaan gagal (maks 5x / 15 menit per kode+IP)
  alt Sudah terkunci (>= 5 gagal)
    PIN-->>LW: Terkunci
    LW-->>Q: Tampilkan pesan umum + waktu tunggu coba lagi
  else Belum terkunci
    PIN->>DB: Cari tiket berdasarkan ticket_code
    alt Kode tidak ditemukan ATAU Hash::check(inputPin, pin_hash) salah
      PIN->>RL: Tambah hitungan gagal (hit)
      PIN-->>LW: Gagal verifikasi
      LW-->>Q: Tampilkan pesan galat identik: "Kode tiket atau PIN tidak sesuai"
    else Tiket sudah dianonimkan (anonymized_at IS NOT NULL)
      PIN-->>LW: Status Anonim
      LW-->>Q: Tampilkan pesan bahwa data pribadi telah dihapus sesuai kebijakan retensi
    else Kode & PIN cocok
      PIN->>RL: Bersihkan hitungan gagal
      LW->>LW: Simpan izin akses tiket di Session (berlaku 30 menit, tanpa menyimpan PIN)
      LW->>DB: Ambil tiket, riwayat status, & pesan publik (WHERE is_internal = false)
      DB-->>LW: Data percakapan publik (dekripsi otomatis oleh Eloquent)
      LW-->>Q: Tampilkan percakapan & timeline status
      opt Penanya mengirim balasan baru (saat status != closed)
        Q->>LW: Kirim teks balasan
        LW->>ACT: execute(consultation, messageBody)
        ACT->>DB: BEGIN TRANSACTION
        ACT->>DB: INSERT consultation_messages (sender_type = 'requester', body terenkripsi)
        ACT->>DB: UPDATE consultations SET status = 'in_progress'
        ACT->>DB: INSERT consultation_status_histories
        ACT->>DB: COMMIT
        ACT->>QM: Antrekan email notifikasi ke petugas kantor
        ACT-->>LW: Berhasil
        LW-->>Q: Perbarui tampilan percakapan
      end
      opt Penanya mengirim penilaian (saat status answered/closed & belum dinilai)
        Q->>LW: Kirim rating (1..5) & komentar opsional
        LW->>DB: INSERT consultation_feedbacks (rating, comment terenkripsi)
        LW-->>Q: Tampilkan ucapan terima kasih
      end
    end
  end
```
