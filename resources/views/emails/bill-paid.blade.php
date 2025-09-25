<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bill Payment Received</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #28a745; color: white; padding: 20px; text-align: center; }
        .content { background-color: #f8f9fa; padding: 30px; }
        .bill-details { background-color: white; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .amount { font-size: 24px; font-weight: bold; color: #28a745; }
        .footer { text-align: center; color: #666; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; border-bottom: 1px solid #eee; }
        .label { font-weight: bold; width: 120px; }
        .success-icon { font-size: 48px; color: #28a745; text-align: center; margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Payment Received</h1>
    </div>

    <div class="content">
        <div class="success-icon">✓</div>
        <h2>Payment Confirmation</h2>
        <p>We have received payment for the following bill:</p>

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
                    <td class="label">Amount Paid:</td>
                    <td class="amount">${{ number_format($bill->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Payment Date:</td>
                    <td>{{ $bill->paid_date->format('F d, Y') }}</td>
                </tr>
            </table>
        </div>

        <p><strong>Thank you for your prompt payment!</strong></p>
    </div>

    <div class="footer">
        <p>This is an automated email from the Flat Management System.</p>
        <p>&copy; {{ date('Y') }} Flat Management System. All rights reserved.</p>
    </div>
</div>
</body>
</html>
