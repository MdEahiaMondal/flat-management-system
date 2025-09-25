<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Bill Created</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .content {
            background-color: #f8f9fa;
            padding: 30px;
        }

        .bill-details {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }

        .footer {
            text-align: center;
            color: #666;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            width: 120px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>New Bill Created</h1>
    </div>

    <div class="content">
        <h2>Hello,</h2>
        <p>A new bill has been created for your property. Please find the details below:</p>

        <div class="bill-details">
            <table>
                <tr>
                    <td class="label">Building:</td>
                    <td>{{ $bill->flat->building->name }}</td>
                </tr>
                <tr>
                    <td class="label">Flat Number:</td>
                    <td>{{ $bill->flat->flat_number }}</td>
                </tr>
                <tr>
                    <td class="label">Flat Owner:</td>
                    <td>{{ $bill->flat->flat_owner_name }}</td>
                </tr>
                <tr>
                    <td class="label">Bill Category:</td>
                    <td>{{ $bill->billCategory->name }}</td>
                </tr>
                <tr>
                    <td class="label">Month:</td>
                    <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $bill->month)->format('F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Amount:</td>
                    <td class="amount">${{ number_format($bill->amount, 2) }}</td>
                </tr>
                @if($bill->due_amount > 0)
                    <tr>
                        <td class="label">Previous Due:</td>
                        <td class="amount" style="color: #dc3545;">${{ number_format($bill->due_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Total Amount:</td>
                        <td class="amount">${{ number_format($bill->total_amount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="label">Due Date:</td>
                    <td>{{ $bill->due_date->format('F d, Y') }}</td>
                </tr>
                @if($bill->notes)
                    <tr>
                        <td class="label">Notes:</td>
                        <td>{{ $bill->notes }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <p><strong>Please ensure payment is made before the due date to avoid late fees.</strong></p>
    </div>

    <div class="footer">
        <p>This is an automated email from the Flat Management System.</p>
        <p>&copy; {{ date('Y') }} Flat Management System. All rights reserved.</p>
    </div>
</div>
</body>
</html>
