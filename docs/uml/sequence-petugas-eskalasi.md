# Sequence Diagram: Penanganan Petugas dan Eskalasi Tiket (`sequence-petugas-eskalasi`)

Diagram urutan berikut merinci proses pemeriksaan otorisasi (`ConsultationPolicy`), pencatatan audit saat petugas melihat detail tiket, pengiriman balasan publik/internal, serta eskalasi tiket ke kantor lain (`FR-C5`, `FR-C6`, `FR-E2`, `FR-E3`).

```mermaid
sequenceDiagram
  autonumber
  actor O as Petugas / Admin Kantor
  participant FIL as ConsultationResource (Filament)
  participant POL as ConsultationPolicy
  participant ACT_R as AddOfficerMessage (Action)
  participant ACT_E as EscalateConsultation (Action)
  participant DB as PostgreSQL
  participant QM as Queue (Database)

  O->>FIL: Buka halaman detail tiket (/admin/consultations/{id})
  FIL->>POL: view(user, consultation)
  alt user.office_id != consultation.office_id (dan bukan super_admin)
    POL-->>FIL: false
    FIL-->>O: HTTP 403 Forbidden
  else Otorisasi diizinkan
    POL-->>FIL: true
    FIL->>DB: INSERT audit_logs (action = 'consultation.viewed', tanpa data pribadi)
    FIL-->>O: Tampilkan detail tiket, percakapan, & catatan internal

    alt Petugas membalas penanya
      O->>FIL: Pilih templat balasan (opsional), isi pesan, & pilih status (answered / waiting_requester)
      FIL->>ACT_R: execute(user, consultation, body, targetStatus)
      ACT_R->>POL: reply(user, consultation)
      ACT_R->>DB: BEGIN TRANSACTION
      ACT_R->>DB: INSERT consultation_messages (sender_type = 'officer', is_internal = false, body terenkripsi)
      ACT_R->>DB: UPDATE consultations (status = targetStatus, first_response_at = COALESCE(first_response_at, now()))
      ACT_R->>DB: INSERT consultation_status_histories
      ACT_R->>DB: COMMIT
      opt Penanya memiliki requester_email
        ACT_R->>QM: Antrekan email "Ada balasan baru" (hanya kode tiket & tautan, tanpa isi pesan)
      end
      ACT_R-->>FIL: Berhasil
      FIL-->>O: Notifikasi sukses

    else Petugas melakukan eskalasi ke kantor induk / kantor lain
      O->>FIL: Pilih kantor tujuan baru & isi catatan alasan wajib
      FIL->>ACT_E: execute(user, consultation, targetOfficeId, note)
      ACT_E->>POL: escalate(user, consultation)
      ACT_E->>DB: BEGIN TRANSACTION
      ACT_E->>DB: UPDATE consultations SET original_office_id = COALESCE(original_office_id, office_id), office_id = targetOfficeId, assigned_to = null
      ACT_E->>DB: INSERT consultation_status_histories (from_office_id, to_office_id, note)
      ACT_E->>DB: INSERT audit_logs (action = 'consultation.escalated')
      ACT_E->>DB: COMMIT
      ACT_E->>QM: Antrekan email notifikasi ke petugas kantor tujuan baru
      ACT_E-->>FIL: Berhasil (tiket berpindah dari kotak masuk kantor asal)
      FIL-->>O: Arahkan kembali ke daftar kotak masuk kantor
    end
  end
```
