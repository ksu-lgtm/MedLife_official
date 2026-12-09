<?php
/**
 * book.php — обработчик записи на приём к врачу с проверкой занятости слота времени.
 */
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('doctors.php');
}
csrf_check();

$data = [
    'doctor_id'  => (int)($_POST['doctor_id'] ?? 0),
    'full_name'  => trim($_POST['full_name'] ?? ''),
    'phone'      => trim($_POST['phone'] ?? ''),
    'date'       => trim($_POST['date'] ?? ''),
    'time'       => substr(trim($_POST['time'] ?? ''), 0, 5),
    'complaints' => trim($_POST['complaints'] ?? ''),
];

if (empty($_SESSION['user_id'])) {
    $_SESSION['pending_booking'] = $data;
    flash('Войдите или зарегистрируйтесь — после этого заявка будет отправлена автоматически', 'ok');
    redirect('login.php');
}

if (is_admin()) {
    flash('Администратор не может записываться на приём', 'err');
    redirect('doctors.php');
}

$p = current_patient();
if (!$p) {
    flash('Запись доступна только пациентам', 'err');
    redirect('doctors.php');
}

$doc = db_one('SELECT id FROM doctors WHERE id=? AND is_active=1', 'i', [$data['doctor_id']]);
if (!$doc) {
    flash('Врач не найден', 'err');
    redirect('doctors.php');
}

$ts = strtotime($data['date']);
if (!$ts || $ts <= strtotime('today')) {
    flash('Выберите дату приёма не раньше завтрашнего дня', 'err');
    redirect('doctors.php');
}

if ($data['time'] === '') {
    flash('Пожалуйста, выберите свободное время приёма', 'err');
    redirect('doctors.php');
}

$formatted_date = date('Y-m-d', $ts);

// Проверяем, не занят ли этот слот у выбранного врача на указанную дату
$busy = db_one(
    "SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND LEFT(appointment_time, 5) = ? AND status != 'rejected'",
    'iss',
    [$doc['id'], $formatted_date, $data['time']]
);

if ($busy) {
    flash('К сожалению, выбранное время (' . $data['time'] . ') уже занято. Пожалуйста, выберите другое время.', 'err');
    redirect('doctors.php');
}

$phone = normalize_phone($data['phone']);
if ($data['full_name'] === '' || !$phone) {
    flash('Проверьте корректность ФИО и телефона', 'err');
    redirect('doctors.php');
}

// Обновляем зашифрованные ФИО и телефон пациента
$enc_n = encrypt_field($data['full_name']);
$enc_p = encrypt_field($phone);
db_exec('UPDATE patients SET full_name_enc=?, phone_enc=? WHERE id=?', 'ssi', [$enc_n, $enc_p, $p['id']]);

$enc_c = $data['complaints'] === '' ? null : encrypt_field($data['complaints']);

// Сохраняем запись на приём вместе с выбранным временем (appointment_time)
$ok = db_exec(
    "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, complaints_enc, status) VALUES (?, ?, ?, ?, ?, 'pending')",
    'iisss',
    [$p['id'], $doc['id'], $formatted_date, $data['time'], $enc_c]
);

if (!$ok) {
    flash('Не удалось создать запись. Попробуйте ещё раз.', 'err');
    redirect('doctors.php');
}

flash('Заявка на ' . fdate($formatted_date) . ' в ' . $data['time'] . ' отправлена. Статус можно отслеживать в личном кабинете.');
redirect('cabinet.php?tab=appointments');
