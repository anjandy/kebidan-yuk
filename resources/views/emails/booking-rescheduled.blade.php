<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Booking Diperbarui</title>
</head>
<body style="margin:0;padding:0;background:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <div style="max-width:640px;margin:0 auto;padding:32px 16px;">
        <div style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,.08);">
            <div style="background:linear-gradient(135deg,#f59e0b,#d97706);padding:28px 32px;color:#fff;">
                <h1 style="margin:0;font-size:24px;line-height:1.3;">Jadwal booking diperbarui</h1>
                <p style="margin:10px 0 0;font-size:14px;opacity:.95;">Bidan telah memindahkan jadwal booking anak Anda ke slot yang baru.</p>
            </div>
            <div style="padding:32px;">
                <p style="margin:0 0 18px;">Halo {{ $booking->user->name }}, ada perubahan jadwal untuk booking layanan Anda.</p>

                <table style="width:100%;border-collapse:collapse;margin:0 0 24px;">
                    <tr>
                        <td style="padding:10px 0;color:#6b7280;width:170px;">Layanan</td>
                        <td style="padding:10px 0;font-weight:700;">{{ $booking->service->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;color:#6b7280;">Anak</td>
                        <td style="padding:10px 0;font-weight:700;">{{ $booking->child->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;color:#6b7280;">Jadwal Lama</td>
                        <td style="padding:10px 0;font-weight:700;">{{ $previousSchedule['date'] }} | {{ $previousSchedule['start_time'] }} - {{ $previousSchedule['end_time'] }} | {{ $previousSchedule['midwife_name'] }}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px 0;color:#6b7280;">Jadwal Baru</td>
                        <td style="padding:10px 0;font-weight:700;">{{ $newSchedule['date'] }} | {{ $newSchedule['start_time'] }} - {{ $newSchedule['end_time'] }} | {{ $newSchedule['midwife_name'] }}</td>
                    </tr>
                    @if(!empty($note))
                        <tr>
                            <td style="padding:10px 0;color:#6b7280;">Catatan</td>
                            <td style="padding:10px 0;font-weight:700;">{{ $note }}</td>
                        </tr>
                    @endif
                </table>

                <div style="text-align:center;margin:28px 0 8px;">
                    <a href="{{ url('/bookings') }}" style="display:inline-block;background:#f59e0b;color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:700;">Lihat Booking</a>
                </div>

                <p style="margin:20px 0 0;font-size:13px;color:#6b7280;">Silakan cek halaman booking untuk memastikan jadwal terbaru.</p>
            </div>
        </div>
    </div>
</body>
</html>