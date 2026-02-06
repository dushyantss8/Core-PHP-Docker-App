<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoices Page</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 40px;
        }

        .table-container {
            max-width: 800px;
            margin: auto;
            background: #ffffff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-bottom: 20px;
            font-size: 22px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #2d3748;
            color: #ffffff;
        }

        th,
        td {
            padding: 12px 14px;
            text-align: left;
        }

        th {
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tbody tr:hover {
            background-color: #edf2f7;
        }

        .status {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .status-0 {
            background: #ffeeba;
            color: #856404;
        }

        /* Pending */
        .status-1 {
            background: #c3e6cb;
            color: #155724;
        }

        /* Paid */
        .status-2 {
            background: #e2e3e5;
            color: #383d41;
        }

        /* Void */
        .status-3 {
            background: #f5c6cb;
            color: #721c24;
        }

        /* Failed */
    </style>
</head>

<body>

    <div class="table-container">
        <h1>Invoices</h1>

        <table>
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php

                use App\Enums\InvoiceStatus;

                foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?= $invoice['invoice_number'] ?></td>
                        <td>$<?= number_format($invoice['amount'], 2) ?></td>
                        <td>
                            <span class="status status-<?= $invoice['status'] ?>">
                                <?= InvoiceStatus::tryFrom($invoice['status'])->toString() ?>
                            </span>
                        </td>
                    </tr>
                <?php
                endforeach; ?>
            </tbody>
        </table>
    </div>

</body>

</html>