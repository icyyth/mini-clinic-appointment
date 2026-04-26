<?php

namespace App\Controllers;

use App\Support\Response;

class AppointmentController
{
    public function index(array $schedules): void
    {
        Response::json(200, [
            'message' => 'Clinic schedules list',
            'data' => $schedules
        ]);
    }

    public function head(): void
    {
        http_response_code(200);
        header('Content-Type: application/json; charset=UTF-8');
        exit;
    }
}