<?php

namespace App\Controllers;

use App\Support\Response;

class BookingController
{
    public function store(array $schedules, array $config): void
    {
        // Kiểm tra Content-Type
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $contentType = $headers['Content-Type'] ?? $headers['content-type'] ?? ($_SERVER['CONTENT_TYPE'] ?? '');

        if (!str_contains(strtolower($contentType), 'application/json')) {
            Response::json(415, [
                'error' => 'Unsupported Media Type',
                'message' => 'Content-Type must be application/json'
            ]);
        }

        // Đọc và parse JSON body
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            Response::json(400, [
                'error' => 'Bad Request',
                'message' => 'Invalid JSON body'
            ]);
        }

        // Lấy và validate dữ liệu
        $scheduleId = $payload['schedule_id'] ?? null;
        $patientName = trim($payload['patient_name'] ?? '');
        $phone = trim($payload['phone'] ?? '');
        $email = trim($payload['email'] ?? '');
        $quantity = (int) ($payload['quantity'] ?? 0);

        // Kiểm tra required fields
        if (!$scheduleId || $patientName === '' || $phone === '' || $email === '' || $quantity <= 0) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'schedule_id, patient_name, phone, email, quantity are required and must be valid'
            ]);
        }

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Invalid email format'
            ]);
        }

        // Validate phone number (basic validation)
        if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Invalid phone number format (must be 10-11 digits)'
            ]);
        }

        // Kiểm tra giới hạn số lượng đặt lịch
        if ($quantity > $config['app']['max_bookings_per_request']) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Booking quantity exceeds allowed limit per request'
            ]);
        }

        // Tìm lịch khám
        $selectedSchedule = null;
        foreach ($schedules as $schedule) {
            if ($schedule['id'] === (int) $scheduleId) {
                $selectedSchedule = $schedule;
                break;
            }
        }

        // Kiểm tra lịch khám tồn tại
        if (!$selectedSchedule) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Selected schedule does not exist'
            ]);
        }

        // Kiểm tra còn chỗ
        if ($selectedSchedule['available_slots'] < $quantity) {
            Response::json(422, [
                'error' => 'Unprocessable Content',
                'message' => 'Not enough available slots. Only ' . $selectedSchedule['available_slots'] . ' slots left'
            ]);
        }

        // Đặt lịch thành công
        $bookingId = uniqid('BK_');

        Response::json(201, [
            'message' => 'Appointment booked successfully',
            'data' => [
                'booking_id' => $bookingId,
                'patient_name' => $patientName,
                'phone' => $phone,
                'email' => $email,
                'schedule_id' => (int) $scheduleId,
                'doctor_name' => $selectedSchedule['doctor_name'],
                'specialty' => $selectedSchedule['specialty'],
                'appointment_date' => $selectedSchedule['date'],
                'time_slot' => $selectedSchedule['time_slot'],
                'quantity' => $quantity
            ]
        ], [
            'Location' => '/appointments/' . $bookingId
        ]);
    }

    public function options(): void
    {
        http_response_code(204);
        header('Allow: POST, OPTIONS');
        exit;
    }
}