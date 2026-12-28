<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>{{ $emailRecord->subject }}</title></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; max-width: 640px; margin: 0 auto; padding: 24px;">
    <div style="white-space: pre-line;">{{ $emailRecord->body }}</div>
    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">
    <p style="font-size: 12px; color: #6b7280;">Sent via {{ config('finance.company.name', 'Abhiyan Travel Agency') }}</p>
</body>
</html>
