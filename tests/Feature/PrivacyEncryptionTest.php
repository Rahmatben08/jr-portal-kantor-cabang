<?php

use App\Enums\ConsultationStatus;
use App\Enums\ConsultationTopic;
use App\Enums\MessageSenderType;
use App\Enums\OfficeType;
use App\Models\Consultation;
use App\Models\ConsultationFeedback;
use App\Models\ConsultationMessage;
use App\Models\Office;
use Illuminate\Support\Facades\DB;

test('kolom data pribadi pemohon pada konsultasi terenkripsi di database dan terdekripsi di model', function (): void {
    $office = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Uji Enkripsi',
        'slug' => 'kantor-cabang-uji-enkripsi',
        'address' => 'Jl. Enkripsi No. 1',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
    ]);

    $plainName = 'Ahmad Dahlan Santoso';
    $plainEmail = 'ahmad.santoso@example.test';
    $plainPhone = '081234567890';
    $plainSubject = 'Pertanyaan santunan meninggal dunia kecelakaan lalu lintas';

    $consultation = Consultation::query()->create([
        'ticket_code' => 'KS-20261121-ENCR',
        'pin_hash' => hash('sha256', '123456'),
        'office_id' => $office->id,
        'topic' => ConsultationTopic::Documents,
        'requester_name' => $plainName,
        'requester_email' => $plainEmail,
        'requester_phone' => $plainPhone,
        'subject' => $plainSubject,
        'status' => ConsultationStatus::New,
        'consent_version' => 'v1.0',
        'consented_at' => now(),
    ]);

    // Mengambil data mentah langsung dari tabel basis data tanpa melalui Eloquent
    $rawRow = DB::table('consultations')->where('id', $consultation->id)->first();

    // Memverifikasi teks asli sama sekali tidak tersimpan dalam bentuk plaintext di database
    expect($rawRow->requester_name)->not->toBe($plainName)
        ->and($rawRow->requester_name)->not->toContain($plainName)
        ->and($rawRow->requester_email)->not->toBe($plainEmail)
        ->and($rawRow->requester_email)->not->toContain($plainEmail)
        ->and($rawRow->requester_phone)->not->toBe($plainPhone)
        ->and($rawRow->requester_phone)->not->toContain($plainPhone)
        ->and($rawRow->subject)->not->toBe($plainSubject)
        ->and($rawRow->subject)->not->toContain($plainSubject);

    // Memverifikasi bahwa pengambilan lewat model Eloquent berhasil mendekripsi data
    $fresh = Consultation::query()->findOrFail($consultation->id);
    expect($fresh->requester_name)->toBe($plainName)
        ->and($fresh->requester_email)->toBe($plainEmail)
        ->and($fresh->requester_phone)->toBe($plainPhone)
        ->and($fresh->subject)->toBe($plainSubject);
});

test('isi pesan dan komentar umpan balik terenkripsi pada basis data saat diam', function (): void {
    $office = Office::query()->create([
        'type' => OfficeType::Branch,
        'name' => 'Kantor Cabang Uji Pesan',
        'slug' => 'kantor-cabang-uji-pesan',
        'address' => 'Jl. Pesan No. 2',
        'city' => 'Palembang',
        'province' => 'Sumatera Selatan',
    ]);

    $consultation = Consultation::query()->create([
        'ticket_code' => 'KS-20261121-MSGS',
        'pin_hash' => hash('sha256', '123456'),
        'office_id' => $office->id,
        'topic' => ConsultationTopic::Procedure,
        'requester_name' => 'Budi Setiawan',
        'requester_email' => 'budi@example.test',
        'subject' => 'Prosedur klaim santunan',
        'status' => ConsultationStatus::InProgress,
        'consent_version' => 'v1.0',
        'consented_at' => now(),
    ]);

    $plainBody = 'Ini adalah pesan sensitif dengan informasi pribadi keluarga korban.';
    $message = ConsultationMessage::query()->create([
        'consultation_id' => $consultation->id,
        'sender_type' => MessageSenderType::Requester,
        'body' => $plainBody,
        'is_internal' => false,
    ]);

    $rawMessage = DB::table('consultation_messages')->where('id', $message->id)->first();
    expect($rawMessage->body)->not->toBe($plainBody)
        ->and($rawMessage->body)->not->toContain($plainBody);

    $freshMessage = ConsultationMessage::query()->findOrFail($message->id);
    expect($freshMessage->body)->toBe($plainBody);

    $plainComment = 'Pelayanan sangat memuaskan dan petugas menjelaskan secara gamblang.';
    $feedback = ConsultationFeedback::query()->create([
        'consultation_id' => $consultation->id,
        'rating' => 5,
        'comment' => $plainComment,
    ]);

    $rawFeedback = DB::table('consultation_feedbacks')->where('id', $feedback->id)->first();
    expect($rawFeedback->comment)->not->toBe($plainComment)
        ->and($rawFeedback->comment)->not->toContain($plainComment);

    $freshFeedback = ConsultationFeedback::query()->findOrFail($feedback->id);
    expect($freshFeedback->comment)->toBe($plainComment);
});
