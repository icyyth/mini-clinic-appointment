<?php /** @var array $data */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['title']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f8ff; padding: 20px; line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .clinic-info { background: #e8f4f8; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #667eea; }
        .schedule { background: white; margin-bottom: 20px; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .schedule:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
        .doctor-name { color: #667eea; margin-bottom: 10px; font-size: 1.3em; }
        .specialty { display: inline-block; background: #e8f4f8; padding: 3px 10px; border-radius: 15px; font-size: 0.9em; margin: 5px 0; }
        .status-open { color: #28a745; font-weight: bold; }
        .status-full { color: #dc3545; font-weight: bold; }
        .slots { font-size: 0.9em; margin: 10px 0; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 0.85em; }
        .badge-open { background: #d4edda; color: #155724; }
        .badge-full { background: #f8d7da; color: #721c24; }
        .endpoint { font-family: 'Courier New', monospace; background: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-size: 0.9em; }
        pre { background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 8px; overflow-x: auto; font-size: 0.85em; }
        h2 { margin-top: 30px; margin-bottom: 15px; color: #333; }
        h3 { margin-bottom: 10px; }
        .footer { text-align: center; margin-top: 40px; padding: 20px; background: #333; color: white; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏥 <?= htmlspecialchars($data['title']) ?></h1>
        </div>

        <div class="clinic-info">
            <h2>📋 Clinic Information</h2>
            <ul>
                <li><strong>Clinic Name:</strong> <?= htmlspecialchars($data['clinic_name']) ?></li>
                <li><strong>Application:</strong> <?= htmlspecialchars($data['app_name']) ?></li>
                <li><strong>Environment:</strong> <?= htmlspecialchars($data['app_env']) ?></li>
                <li><strong>Debug Mode:</strong> <?= htmlspecialchars($data['app_debug']) ?></li>
            </ul>
        </div>

        <h2>📅 Available Schedules</h2>
        <?php foreach ($data['schedules'] as $schedule): ?>
            <div class="schedule">
                <div class="doctor-name">👨‍⚕️ <?= htmlspecialchars($schedule['doctor_name']) ?></div>
                <div class="specialty"><?= htmlspecialchars($schedule['specialty']) ?></div>
                <p><strong>Date:</strong> <?= htmlspecialchars($schedule['date']) ?></p>
                <p><strong>Time:</strong> <?= htmlspecialchars($schedule['time_slot']) ?></p>
                <p class="slots"><strong>Available Slots:</strong> <?= htmlspecialchars((string)$schedule['available_slots']) ?> / <?= htmlspecialchars((string)$schedule['total_slots']) ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge <?= $schedule['available_slots'] > 0 ? 'badge-open' : 'badge-full' ?>">
                        <?= $schedule['available_slots'] > 0 ? '✅ Available' : '❌ Fully Booked' ?>
                    </span>
                </p>
            </div>
        <?php endforeach; ?>

        <h2>🔗 API Endpoints</h2>
        <ul>
            <li><span class="endpoint">GET /schedules</span> - Get all clinic schedules (JSON)</li>
            <li><span class="endpoint">HEAD /schedules</span> - Check schedules headers</li>
            <li><span class="endpoint">POST /bookings</span> - Book an appointment</li>
            <li><span class="endpoint">OPTIONS /bookings</span> - Check allowed methods</li>
            <li><span class="endpoint">GET /health</span> - Health check</li>
        </ul>

        <h2>📝 Example: Book an Appointment</h2>
        <pre>curl -X POST http://localhost:8000/bookings \
  -H "Content-Type: application/json" \
  -d '{
    "schedule_id": 1,
    "patient_name": "Nguyen Van A",
    "phone": "0912345678",
    "email": "nguyenvana@example.com",
    "quantity": 1
  }'</pre>

        <div class="footer">
            <p>Mini Clinic Appointment Registration System | HTTP Methods Lab</p>
        </div>
    </div>
</body>
</html>