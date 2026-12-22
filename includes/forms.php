<?php
/**
 * Contact and appointment requests. Used by the contact page (AJAX and no-JS).
 */
declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}

function honeypot_tripped(array $post): bool
{
    return trim((string) ($post['company_website'] ?? '')) !== '';
}

function process_contact(array $post): array
{
    if (!csrf_check($post['csrf_token'] ?? null)) {
        return ['ok' => false, 'message' => t('form.csrf'), 'errors' => []];
    }
    if (honeypot_tripped($post)) {
        return ['ok' => true, 'message' => t('form.contact_ok'), 'errors' => []];
    }
    if (!rate_limit_ok('contact', 6, 3600)) {
        return ['ok' => false, 'message' => t('form.rate'), 'errors' => []];
    }

    $name = clean_text((string) ($post['name'] ?? ''), 120);
    $phone = clean_text((string) ($post['phone'] ?? ''), 22);
    $email = clean_text((string) ($post['email'] ?? ''), 190);
    $animal = (string) ($post['animal_type'] ?? '');
    $message = clean_text((string) ($post['message'] ?? ''), 4000);
    $errors = [];

    if (mb_strlen($name) < 2) {
        $errors['name'] = t('form.err_name');
    }
    if (!valid_phone($phone)) {
        $errors['phone'] = t('form.err_phone');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = t('form.err_email');
    }
    if (!in_array($animal, animal_types(), true)) {
        $errors['animal_type'] = t('form.err_animal');
    }
    if (mb_strlen($message) < 10) {
        $errors['message'] = t('form.err_message');
    }
    if ($errors) {
        return ['ok' => false, 'message' => t('form.check'), 'errors' => $errors];
    }

    $stmt = db()->prepare(
        'INSERT INTO contact_messages (name, phone, email, animal_type, message, status, lang, ip_address)
         VALUES (?, ?, ?, ?, ?, "new", ?, ?)'
    );
    $stmt->execute([$name, $phone, $email, $animal, $message, current_lang(), client_ip()]);

    $body = "New message from the website\n"
        . 'Language: ' . current_lang() . "\n"
        . "Name: {$name}\n"
        . "Phone: {$phone}\n"
        . "Email: {$email}\n"
        . 'Animal: ' . t('animal.' . $animal) . "\n\n"
        . $message . "\n";
    send_clinic_email('Website message from ' . $name, $body);

    return ['ok' => true, 'message' => t('form.contact_ok'), 'errors' => []];
}

function process_appointment(array $post): array
{
    if (!csrf_check($post['csrf_token'] ?? null)) {
        return ['ok' => false, 'message' => t('form.csrf'), 'errors' => []];
    }
    if (honeypot_tripped($post)) {
        return ['ok' => true, 'message' => t('form.appointment_ok'), 'errors' => []];
    }
    if (!rate_limit_ok('appointment', 6, 3600)) {
        return ['ok' => false, 'message' => t('form.rate'), 'errors' => []];
    }

    $name = clean_text((string) ($post['owner_name'] ?? ''), 120);
    $phone = clean_text((string) ($post['phone'] ?? ''), 22);
    $animal = (string) ($post['animal_type'] ?? '');
    $serviceId = (int) ($post['service_id'] ?? 0);
    $date = clean_text((string) ($post['preferred_date'] ?? ''), 10);
    $notes = clean_text((string) ($post['notes'] ?? ''), 2000);
    $errors = [];

    if (mb_strlen($name) < 2) {
        $errors['owner_name'] = t('form.err_name');
    }
    if (!valid_phone($phone)) {
        $errors['phone'] = t('form.err_phone');
    }
    if (!in_array($animal, animal_types(), true)) {
        $errors['animal_type'] = t('form.err_animal');
    }

    $service = null;
    if ($serviceId > 0) {
        $stmt = db()->prepare('SELECT id, title_en, title_ar FROM services WHERE id = ? AND is_active = 1');
        $stmt->execute([$serviceId]);
        $service = $stmt->fetch() ?: null;
    }
    if (!$service) {
        $errors['service_id'] = t('form.err_service');
    }

    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    $today = new DateTime('today');
    $latest = (new DateTime('today'))->modify('+6 months');
    if (!$parsed || $parsed->format('Y-m-d') !== $date || $parsed < $today || $parsed > $latest) {
        $errors['preferred_date'] = t('form.err_date');
    }
    if ($errors) {
        return ['ok' => false, 'message' => t('form.check'), 'errors' => $errors];
    }

    $label = $service['title_en'] . ' / ' . $service['title_ar'];
    $stmt = db()->prepare(
        'INSERT INTO appointments (owner_name, phone, animal_type, service_id, service_label, preferred_date, notes, status, lang, ip_address)
         VALUES (?, ?, ?, ?, ?, ?, ?, "new", ?, ?)'
    );
    $stmt->execute([
        $name,
        $phone,
        $animal,
        (int) $service['id'],
        $label,
        $date,
        $notes !== '' ? $notes : null,
        current_lang(),
        client_ip(),
    ]);

    $body = "New appointment request\n"
        . 'Language: ' . current_lang() . "\n"
        . "Owner: {$name}\n"
        . "Phone: {$phone}\n"
        . 'Animal: ' . t('animal.' . $animal) . "\n"
        . "Service: {$label}\n"
        . "Preferred date: {$date}\n"
        . 'Notes: ' . ($notes !== '' ? $notes : '—') . "\n";
    send_clinic_email('Appointment request from ' . $name, $body);

    return ['ok' => true, 'message' => t('form.appointment_ok'), 'errors' => []];
}
