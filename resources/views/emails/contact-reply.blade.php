<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Reply to Your Inquiry</title></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; max-width: 640px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #3730a3;">{{ config('finance.company.name', 'Abhiyan Travel Agency') }}</h2>
    <p>Hello {{ $contactMessage->name }},</p>
    <div style="white-space: pre-line; margin: 16px 0;">{{ $replyBody }}</div>
    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">
    <p style="font-size: 12px; color: #6b7280;"><strong>Your original message ({{ $contactMessage->subject }}):</strong><br>{{ $contactMessage->message }}</p>
</body>
</html>
