{{-- resources/views/emails/eyecare-booking.blade.php --}}
@php
    $rows = [
        'Name'             => $booking['name'],
        'Phone'            => $booking['phone'],
        'Center'           => $booking['city'],
        'Service'          => $booking['specialty'],
        'Appointment Date' => date('d M Y', strtotime($booking['date'])),
        'Time Slot'        => $booking['slot'],
        'Age'              => $booking['age'],
        'Gender'           => $booking['gender'],
    ];
@endphp
<table role="presentation" width="600" cellpadding="0" cellspacing="0"
    style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
    <tr>
        <td style="padding:30px; color:#333333; font-size:15px; line-height:1.6;">
            <h2 style="margin:0 0 20px; color:#111827; font-size:22px;">New Appointment Booking</h2>
            <table role="presentation" width="100%" cellpadding="8" cellspacing="0"
                style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px;">
                @foreach ($rows as $label => $value)
                <tr>
                    <td width="150" style="font-weight:bold; color:#111827; border:1px solid #e5e7eb;">{{ $label }}:</td>
                    <td style="color:#374151; border:1px solid #e5e7eb;">{{ $value }}</td>
                </tr>
                @endforeach
            </table>
            <p style="margin:20px 0 0; color:#6b7280; font-size:13px;">
                This appointment request was submitted through the Eye Care page booking form.
            </p>
        </td>
    </tr>
</table>
