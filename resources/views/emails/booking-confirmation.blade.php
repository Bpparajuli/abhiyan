<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Booking Confirmation</title></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; max-width: 640px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #3730a3; margin-bottom: 4px;">{{ config('finance.company.name', 'Abhiyan Travel Agency') }}</h2>
    <p style="color: #6b7280; margin-top: 0;">Booking Confirmation</p>
    <p>Hello {{ $booking->customer_name }},</p>
    <p>Thank you for booking with us! Your booking reference is <strong>#{{ $booking->booking_number }}</strong>.</p>
    <table style="width: 100%; border-collapse: collapse; margin: 16px 0;">
        <tr><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb;">Travel Dates</td><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb; text-align: right;">{{ optional($booking->travel_start_date)->format('M d, Y') }} – {{ optional($booking->travel_end_date)->format('M d, Y') }}</td></tr>
        <tr><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb;">Travelers</td><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb; text-align: right;">{{ $booking->number_of_travelers }}</td></tr>
        <tr><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb;">Total</td><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb; text-align: right;"><strong>{{ $booking->currency ?: 'USD' }} {{ number_format((float) $booking->total_amount, 2) }}</strong></td></tr>
        <tr><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb;">Status</td><td style="padding: 6px 0; border-bottom: 1px solid #e5e7eb; text-align: right;">{{ ucfirst($booking->status) }}</td></tr>
    </table>
    <p style="color: #6b7280; font-size: 13px;">Questions? Reply to this email or contact {{ config('finance.company.email') }}.</p>
</body>
</html>
