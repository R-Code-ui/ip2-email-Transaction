<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transaction Notification</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>Transaction Confirmation</h2>

    <p>Hello <strong>{{ $transaction->account->customer->name }}</strong>,</p>

    <p>Your transaction has been successfully processed. Here are the details:</p>

    <ul>
        <li><strong>Transaction No:</strong> {{ $transaction->transaction_number }}</li>
        <li><strong>Type:</strong> {{ ucfirst($transaction->type) }}</li>
        <li><strong>Amount:</strong> ₱{{ number_format($transaction->amount, 2) }}</li>
        <li><strong>Date:</strong> {{ $transaction->transaction_date }}</li>
        <li><strong>Balance After:</strong> ₱{{ number_format($transaction->balance_after, 2) }}</li>
    </ul>

    <p>If you have questions, please contact us.</p>

    <p>Thank you.</p>
</body>
</html>
