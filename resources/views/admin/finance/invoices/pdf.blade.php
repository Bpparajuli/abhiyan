<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
        }

        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .bill-to {
            background-color: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            padding: 8px 0;
            font-weight: bold;
        }

        td {
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .text-right {
            text-align: right;
        }

        .totals {
            margin-top: 20px;
            width: 300px;
            float: right;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }

        .grand-total {
            font-weight: bold;
            font-size: 16px;
            border-top: 2px solid #e5e7eb;
            padding-top: 10px;
            margin-top: 10px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        .status-paid {
            color: #10b981;
            font-weight: bold;
        }

        .status-unpaid {
            color: #ef4444;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-name">ABHIYAN TRAVEL AGENCY</div>
        <div>123 Travel Street, Kathmandu, Nepal</div>
        <div>Email: info@abhiyan.com | Phone: +977 1 1234567</div>
        <div class="invoice-title">TAX INVOICE</div>
    </div>

    <div class="section">
        <table style="width: 100%">
            <tr>
                <td style="border: none; width: 50%">
                    <div class="bill-to">
                        <strong>Bill To:</strong><br>
                        {{ $invoice->customer_name }}<br>
                        {{ $invoice->customer_email }}
                    </div>
                </td>
                <td style="border: none; text-align: right;">
                    <strong>Invoice Number:</strong> {{ $invoice->invoice_number }}<br>
                    <strong>Issue Date:</strong> {{ $invoice->issue_date->format('M d, Y') }}<br>
                    <strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}<br>
                    <strong>Status:</strong>
                    <span class="{{ $invoice->status == 'paid' ? 'status-paid' : 'status-unpaid' }}">
                        {{ strtoupper($invoice->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Invoice Items</div>
        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td>{{ $item['description'] }}</td>
                        <td class="text-right">{{ $item['quantity'] }}</td>
                        <td class="text-right">${{ number_format($item['unit_price'], 2) }}</td>
                        <td class="text-right">${{ number_format($item['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="totals">
        <div class="totals-row">
            <span>Subtotal:</span>
            <span>${{ number_format($invoice->subtotal, 2) }}</span>
        </div>
        <div class="totals-row">
            <span>Tax (13%):</span>
            <span>${{ number_format($invoice->tax, 2) }}</span>
        </div>
        <div class="totals-row grand-total">
            <span>Total Amount:</span>
            <span>${{ number_format($invoice->total_amount, 2) }}</span>
        </div>
    </div>

    <div style="clear: both"></div>

    @if ($invoice->notes)
        <div class="section">
            <div class="section-title">Notes</div>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Thank you for choosing Abhiyan Travel Agency!</p>
        <p>Payment is due within 7 days of invoice date. Late payments may incur additional charges.</p>
        <p>For any questions, please contact our support team at support@abhiyan.com</p>
    </div>
</body>

</html>
