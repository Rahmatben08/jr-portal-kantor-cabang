# Sequence Diagram: Job Terjadwal Retensi dan Anonimisasi (`sequence-anonimisasi`)

Diagram urutan berikut merinci proses otomatis penghapusan lampiran yang melewati masa simpan serta anonimisasi data pribadi tiket yang telah ditutup melewati masa retensi (`FR-C9`, `FR-C10`).

```mermaid
sequenceDiagram
  autonumber
  participant SCH as Laravel Scheduler (Cron)
  participant CMD as AnonymizeConsultationsCommand
  participant STG as Storage (Private Disk)
  participant DB as PostgreSQL

  SCH->>CMD: Jalankan harian (consultations:anonymize)
  CMD->>DB: Baca settings.anonymize_after_months (default 12 bulan)
  CMD->>DB: Cari tiket dengan status = 'closed', anonymized_at IS NULL, & closed_at < batas waktu
  DB-->>CMD: Daftar tiket yang melewati masa retensi

  loop Untuk setiap tiket yang memenuhi syarat
    CMD->>DB: BEGIN TRANSACTION
    CMD->>DB: Ambil seluruh consultation_attachments terkait tiket
    loop Untuk setiap lampiran
      CMD->>STG: Hapus berkas fisik dari disk privat
      CMD->>DB: DELETE baris consultation_attachments
    end
    CMD->>DB: UPDATE consultation_messages SET body = encrypt('[DIHAPUS SESUAI KEBIJAKAN RETENSI PRIVASI]')
    CMD->>DB: UPDATE consultation_feedbacks SET comment = null (rating tetap dipertahankan)
    CMD->>DB: UPDATE consultations SET requester_name = encrypt('[ANONIM]'), requester_email = null, requester_phone = null, subject = encrypt('[ANONIM]'), accident_date = null, email_hash = null, ip_hash = null, pin_hash = 'ANONYMIZED', anonymized_at = now()
    CMD->>DB: INSERT audit_logs (action = 'consultation.anonymized', subject_id = consultation.id, tanpa data pribadi)
    CMD->>DB: COMMIT
  end

  CMD-->>SCH: Catat ringkasan jumlah tiket yang dianonimkan ke log (tanpa data pribadi)
```
