# Entity-Relationship Diagram (`erd`)

Diagram relasi entitas (ERD) berikut mencerminkan skema PostgreSQL pada Bagian 9 `docs/00-rancangan-sistem.md` (Versi 1.1).

```mermaid
erDiagram
  OFFICES ||--o{ OFFICES : "induk (parent_id)"
  OFFICES ||--o{ OFFICE_HOURS : "memiliki jam"
  OFFICES ||--o{ USERS : "menaungi staf"
  OFFICES ||--o{ CONSULTATIONS : "menerima tiket"
  OFFICES ||--o{ POSTS : "menerbitkan berita"
  OFFICES ||--o{ CANNED_RESPONSES : "memiliki templat"

  USERS ||--o{ CONSULTATIONS : "ditugaskan (assigned_to)"
  USERS ||--o{ CONSULTATION_MESSAGES : "menulis balasan"
  USERS ||--o{ CONSULTATION_STATUS_HISTORIES : "mengubah status"
  USERS ||--o{ AUDIT_LOGS : "mencatat aksi"

  CLAIM_SCENARIOS ||--o{ CONSULTATIONS : "skenario kondisi"
  CLAIM_SCENARIOS ||--o{ SCENARIO_DOCUMENTS : "membutuhkan"
  DOCUMENTS ||--o{ SCENARIO_DOCUMENTS : "digunakan pada"
  CLAIM_SCENARIOS ||--o{ SCENARIO_BENEFITS : "mencakup"
  BENEFIT_RULES ||--o{ SCENARIO_BENEFITS : "dirujuk oleh"

  REGULATIONS ||--o{ BENEFIT_RULES : "dasar hukum"
  REGULATIONS ||--o{ CLAIM_RULES : "dasar hukum"

  CONSULTATIONS ||--o{ CONSULTATION_MESSAGES : "berisi pesan"
  CONSULTATIONS ||--o{ CONSULTATION_STATUS_HISTORIES : "memiliki riwayat"
  CONSULTATIONS ||--o| CONSULTATION_FEEDBACKS : "memiliki penilaian"
  CONSULTATION_MESSAGES ||--o{ CONSULTATION_ATTACHMENTS : "melampirkan berkas"

  OFFICES {
    bigint id PK
    bigint parent_id FK
    varchar type
    varchar name
    varchar slug UK
    text address
    varchar city
    varchar province
    varchar postal_code
    varchar phone
    varchar email
    text service_area
    numeric latitude
    numeric longitude
    varchar maps_url
    varchar photo_path
    varchar head_position
    boolean handles_claims
    boolean is_active
    varchar source_url
    timestamptz verified_at
    tsvector search_vector
    timestamptz deleted_at
  }

  OFFICE_HOURS {
    bigint id PK
    bigint office_id FK
    smallint day_of_week
    time open_time
    time close_time
    boolean is_closed
  }

  USERS {
    bigint id PK
    varchar name
    varchar email UK
    varchar password
    varchar role
    bigint office_id FK
    boolean is_active
    timestamptz last_login_at
    text app_authentication_secret
    text app_authentication_recovery_codes
  }

  REGULATIONS {
    bigint id PK
    varchar code UK
    varchar title
    varchar type
    varchar number
    smallint year
    varchar source_url
    date effective_from
    date effective_to
    varchar status
    timestamptz verified_at
    boolean needs_verification
  }

  BENEFIT_RULES {
    bigint id PK
    varchar code
    varchar name
    varchar coverage_type
    varchar transport_mode
    varchar kind
    bigint amount
    text unit_note
    bigint regulation_id FK
    varchar article_ref
    date effective_from
    date effective_to
    timestamptz verified_at
    boolean needs_verification
  }

  CLAIM_RULES {
    bigint id PK
    varchar code
    varchar title
    integer value_number
    varchar value_unit
    text description
    bigint regulation_id FK
    varchar article_ref
    date effective_from
    date effective_to
    timestamptz verified_at
    boolean needs_verification
  }

  CLAIM_SCENARIOS {
    bigint id PK
    varchar code UK
    varchar name
    text description
    smallint sort
    boolean is_active
  }

  DOCUMENTS {
    bigint id PK
    varchar code UK
    varchar name
    text description
    boolean is_original_required
    boolean is_conditional
    text condition_note
  }

  SCENARIO_DOCUMENTS {
    bigint scenario_id PK,FK
    bigint document_id PK,FK
    boolean is_required
    text note
    smallint sort
  }

  SCENARIO_BENEFITS {
    bigint scenario_id PK,FK
    bigint benefit_rule_id PK,FK
  }

  CONSULTATIONS {
    bigint id PK
    varchar ticket_code UK
    varchar pin_hash
    bigint office_id FK
    bigint original_office_id FK
    bigint claim_scenario_id FK
    varchar topic
    text requester_name
    text requester_email
    text requester_phone
    varchar email_hash
    text subject
    date accident_date
    varchar status
    bigint assigned_to FK
    timestamptz first_response_at
    timestamptz answered_at
    timestamptz closed_at
    timestamptz sla_breached_at
    varchar consent_version
    timestamptz consented_at
    varchar ip_hash
    timestamptz anonymized_at
  }

  CONSULTATION_MESSAGES {
    bigint id PK
    bigint consultation_id FK
    varchar sender_type
    bigint user_id FK
    text body
    boolean is_internal
    timestamptz created_at
  }

  CONSULTATION_ATTACHMENTS {
    bigint id PK
    bigint message_id FK
    varchar disk_path
    text original_name
    varchar mime
    bigint size_bytes
    varchar sha256
    timestamptz delete_after
  }

  CONSULTATION_STATUS_HISTORIES {
    bigint id PK
    bigint consultation_id FK
    varchar from_status
    varchar to_status
    bigint from_office_id FK
    bigint to_office_id FK
    bigint user_id FK
    text note
    timestamptz created_at
  }

  CONSULTATION_FEEDBACKS {
    bigint id PK
    bigint consultation_id UK,FK
    smallint rating
    text comment
  }

  FAQS {
    bigint id PK
    varchar category
    varchar question
    text answer
    smallint sort
    boolean is_published
    timestamptz deleted_at
  }

  POSTS {
    bigint id PK
    varchar type
    varchar title
    varchar slug
    text body
    bigint office_id FK
    timestamptz published_at
    timestamptz deleted_at
  }

  CANNED_RESPONSES {
    bigint id PK
    bigint office_id FK
    varchar title
    text body
  }

  SETTINGS {
    bigint id PK
    varchar key UK
    jsonb value
  }

  AUDIT_LOGS {
    bigint id PK
    bigint user_id FK
    varchar action
    varchar subject_type
    bigint subject_id
    jsonb changes
    varchar ip_hash
    timestamptz created_at
  }
```
