# State Diagram: Siklus Status Tiket Konsultasi (`state-tiket`)

Diagram *state* berikut mendefinisikan seluruh status tiket yang sah beserta pemicu transisinya sesuai Bagian 6.3 `docs/00-rancangan-sistem.md`. Transisi di luar panah yang tercantum di bawah ini wajib ditolak oleh `Action` dengan *exception* khusus.

```mermaid
stateDiagram-v2
  [*] --> new : Penanya mengirim konsultasi (CreateConsultation)

  new --> in_progress : Petugas mengambil / ditugaskan (AssignConsultation)
  new --> answered : Petugas langsung menjawab (AddOfficerMessage)
  new --> waiting_requester : Petugas meminta info tambahan (AddOfficerMessage)
  new --> spam : Petugas menandai spam (MarkAsSpam)

  in_progress --> waiting_requester : Petugas meminta info tambahan (AddOfficerMessage)
  in_progress --> answered : Petugas mengirim jawaban (AddOfficerMessage)
  in_progress --> closed : Petugas menutup tiket (CloseConsultation)
  in_progress --> spam : Petugas menandai spam (MarkAsSpam)

  waiting_requester --> in_progress : Penanya mengirim balasan (AddRequesterMessage)
  waiting_requester --> answered : Petugas mengirim jawaban lanjutan (AddOfficerMessage)
  waiting_requester --> closed : Lewat batas auto_close_days (consultations:close-stale) atau ditutup petugas

  answered --> in_progress : Penanya mengirim balasan baru (AddRequesterMessage)
  answered --> closed : Ditutup petugas atau lewat batas auto_close_days (consultations:close-stale)

  closed --> [*] : Selesai (setelah 12 bulan dianonimkan oleh consultations:anonymize)
  spam --> [*] : Diabaikan dari kotak masuk utama
```

## Aturan Tambahan pada Transisi Status
1. **Eskalasi Antar Kantor (`EscalateConsultation`):** Dapat dilakukan pada status `new`, `in_progress`, `waiting_requester`, atau `answered`. Saat dieskalasi, `office_id` berpindah ke kantor tujuan baru, `assigned_to` diatur ulang menjadi `null`, dan status disetel ke `new` (atau tetap `in_progress` dengan riwayat perpindahan kantor tercatat di `consultation_status_histories`).
2. **Jeda SLA:** Selama tiket berada pada state `waiting_requester`, perhitungan waktu penyelesaian SLA (`Sla` service) dihentikan sementara (*paused*).
3. **State Terminal (`closed` dan `spam`):** Tiket pada state `closed` atau `spam` tidak dapat menerima balasan baru dari penanya.
