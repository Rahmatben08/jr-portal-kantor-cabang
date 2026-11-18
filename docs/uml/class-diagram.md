# Class Diagram: Model, Service, Action, dan Policy Utama (`class-diagram`)

Diagram kelas berikut menggambarkan struktur arsitektur utama aplikasi Laravel 13 sesuai Bagian 8 dan 9 `docs/00-rancangan-sistem.md`.

```mermaid
classDiagram
  class Office {
    +int id
    +int? parent_id
    +OfficeType type
    +string name
    +string slug
    +string city
    +string province
    +bool handles_claims
    +bool is_active
    +Carbon? verified_at
    +parent() BelongsTo
    +children() HasMany
    +hours() HasMany
    +consultations() HasMany
  }

  class OfficeHour {
    +int id
    +int office_id
    +int day_of_week
    +string? open_time
    +string? close_time
    +bool is_closed
  }

  class User {
    +int id
    +string name
    +string email
    +UserRole role
    +int? office_id
    +bool is_active
    +Carbon? last_login_at
    +canAccessPanel(Panel) bool
    +office() BelongsTo
  }

  class Regulation {
    +int id
    +string code
    +string title
    +string type
    +int year
    +string status
    +bool needs_verification
    +Carbon? verified_at
  }

  class BenefitRule {
    +int id
    +string code
    +CoverageType coverage_type
    +string? transport_mode
    +string kind
    +int? amount
    +int regulation_id
    +bool needs_verification
  }

  class ClaimRule {
    +int id
    +string code
    +int? value_number
    +string? value_unit
    +int regulation_id
    +bool needs_verification
  }

  class ClaimScenario {
    +int id
    +string code
    +string name
    +bool is_active
    +documents() BelongsToMany
    +benefits() BelongsToMany
  }

  class Document {
    +int id
    +string name
    +bool is_original_required
    +bool is_conditional
  }

  class Consultation {
    +int id
    +string ticket_code
    +string pin_hash
    +int office_id
    +int? original_office_id
    +int? claim_scenario_id
    +ConsultationTopic topic
    +string requester_name_encrypted
    +string? requester_email_encrypted
    +string? requester_phone_encrypted
    +string subject_encrypted
    +ConsultationStatus status
    +int? assigned_to
    +Carbon? first_response_at
    +Carbon? closed_at
    +Carbon? sla_breached_at
    +Carbon? anonymized_at
    +messages() HasMany
    +statusHistories() HasMany
    +feedback() HasOne
  }

  class ConsultationMessage {
    +int id
    +int consultation_id
    +SenderType sender_type
    +int? user_id
    +string body_encrypted
    +bool is_internal
    +attachments() HasMany
  }

  class OfficeSearch {
    +search(string? query, array filters, int perPage) LengthAwarePaginator
  }

  class GuideResolver {
    +resolve(string scenarioCode, CoverageType coverage, string? city) GuideResult
  }

  class BusinessHours {
    +getStatus(Office office, Carbon? now) string
  }

  class TicketCodeGenerator {
    +generate() string
  }

  class PinService {
    +generate() array
    +verify(Consultation consultation, string pin, string ipHash) bool
  }

  class Sla {
    +isBreached(Consultation consultation, Carbon? now) bool
    +calculateFirstResponseDeadline(Carbon createdAt) Carbon
    +calculateResolutionDeadline(Consultation consultation) Carbon
  }

  class ConsultationPolicy {
    +viewAny(User user) bool
    +view(User user, Consultation consultation) bool
    +reply(User user, Consultation consultation) bool
    +assign(User user, Consultation consultation) bool
    +escalate(User user, Consultation consultation) bool
    +anonymize(User user, Consultation consultation) bool
  }

  class OfficePolicy {
    +viewAny(User user) bool
    +update(User user, Office office) bool
    +create(User user) bool
    +verify(User user, Office office) bool
  }

  Office "1" --> "*" OfficeHour : has
  Office "1" --> "*" User : employs
  Office "1" --> "*" Consultation : receives
  ClaimScenario "*" --> "*" Document : requires
  ClaimScenario "*" --> "*" BenefitRule : covers
  Regulation "1" --> "*" BenefitRule : defines
  Regulation "1" --> "*" ClaimRule : defines
  Consultation "1" --> "*" ConsultationMessage : contains
  GuideResolver ..> ClaimScenario : reads
  GuideResolver ..> BenefitRule : reads
  GuideResolver ..> ClaimRule : reads
  OfficeSearch ..> Office : queries
  ConsultationPolicy ..> Consultation : authorizes
  OfficePolicy ..> Office : authorizes
```
