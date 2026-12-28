<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Travel Quote #{{ $quote->quote_number }}</title></head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; max-width: 640px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #3730a3; margin-bottom: 4px;">{{ config('finance.company.name', 'Abhiyan Travel Agency') }}</h2>
    <p style="color: #6b7280; margin-top: 0;">Travel Quote #{{ $quote->quote_number }}</p>
    <p>Hello {{ $quote->customer_name }},</p>
    <p>We have prepared your custom itinerary and quotation for <strong>{{ $quote->title }}</strong>.</p>
    <p style="font-size: 18px;"><strong>Total: {{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</strong></p>
    @if ($quote->valid_until)
        <p style="color: #6b7280;">Valid until: {{ $quote->valid_until->format('M d, Y') }}</p>
    @endif
    <p style="margin: 24px 0;">
        <a href="{{ route('quotes.public', $quote->share_token) }}" style="background: #4f46e5; color: #ffffff; padding: 12px 20px; border-radius: 6px; text-decoration: none; font-weight: bold;">View &amp; Accept Quote</a>
    </p>
    <p style="font-size: 12px; color: #6b7280;">If the button doesn't work, open: {{ route('quotes.public', $quote->share_token) }}</p>
</body>
</html>
