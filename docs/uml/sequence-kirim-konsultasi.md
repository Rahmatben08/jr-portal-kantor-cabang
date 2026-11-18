# Sequence Diagram: Pengiriman Tiket Konsultasi (`sequence-kirim-konsultasi`)

Diagram urutan berikut merinci proses pengiriman formulir konsultasi oleh penanya (`FR-C1`, `FR-C2`, `FR-C4`).

```mermaid
sequenceDiagram
  autonumber
  actor Q as Penanya
  participant LW as ConsultationForm (Livewire)
  participant ACT as CreateConsultation (Action)
  participant GEN as TicketCodeGenerator
  participant PIN as PinService
  participant DB as PostgreSQL
  participant QM as Queue (Database)

  Q->>LW: Isi form, centang persetujuan (consent_version), & kirim
  LW->>LW: Cek honeypot, RateLimiter (IP + email_hash), & validasi input
  alt Validasi gagal atau terkena throttle
    LW-->>Q: Tampilkan pesan galat Bahasa Indonesia (role="alert")
  else Validasi berhasil
    LW->>ACT: execute(validatedData)
    ACT->>ACT: Normalisasi kontak kosong ("" -> null) & hitung email_hash / ip_hash (HMAC)
    ACT->>GEN: generateUniqueCode()
    GEN->>DB: Cek keunikan ticket_code (KS-YYYYMMDD-XXXX)
    DB-->>GEN: Unik
    GEN-->>ACT: ticketCode
    ACT->>PIN: generatePin()
    PIN-->>ACT: plainPin (6 digit) + pinHash (bcrypt)
    ACT->>DB: BEGIN TRANSACTION
    ACT->>DB: INSERT consultations (requester_*, subject terenkripsi, status = 'new')
    ACT->>DB: INSERT consultation_messages (sender_type = 'requester', body terenkripsi)
    ACT->>DB: INSERT consultation_status_histories (from = null, to = 'new')
    ACT->>DB: COMMIT
    ACT->>QM: Antrekan notifikasi ke petugas kantor tujuan
    opt Penanya mengisi alamat email
      ACT->>QM: Antrekan email konfirmasi ke penanya (kode tiket + tautan lacak, TANPA PIN & TANPA isi pesan)
    end
    ACT-->>LW: ConsultationResult (ticketCode, plainPin sekali tampil)
    LW-->>Q: Tampilkan halaman konfirmasi (Cache-Control: no-store) berisi Kode Tiket & PIN 6 digit
  end
```
