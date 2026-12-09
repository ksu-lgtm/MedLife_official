<?php
/**
 * get_available_slots.php — возвращает JSON со свободными временными слотами
 * выбранного врача на указанную дату (исключая уже занятые записи).
 */
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json; charset=utf-8');

$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;
$date = isset($_GET['date']) ? trim($_GET['date']) : '';

if (!$doctor_id || !$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode(['success' => false, 'slots' => []], JSON_UNESCAPED_UNICODE);
    exit;
}

// Стандартная сетка расписания приёма врача
$all_slots = [
    '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
    '12:00', '12:30', '13:00', '13:30', '14:00', '14:30',
    '15:00', '15:30', '16:00', '16:30'
];

// Выбираем все активные (не отклонённые) записи к этому врачу на выбранную дату
$sql = "SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status != 'rejected'";
$booked_raw = db_all($sql, 'is', [$doctor_id, $date]);

$booked_slots = [];
foreach ($booked_raw as $row) {
    if (!empty($row['appointment_time'])) {
        // Приводим к формату ЧЧ:ММ (на случай если в БД хранится ЧЧ:ММ:СС)
        $booked_slots[] = substr(trim($row['appointment_time']), 0, 5);
    }
}

$available_slots = array_values(array_diff($all_slots, $booked_slots));

echo json_encode([
    'success' => true,
    'slots'   => $available_slots
], JSON_UNESCAPED_UNICODE);
