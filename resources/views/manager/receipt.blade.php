<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Receipt #{{ $session->id }}</title>
    <style>
        :root {
            --border: #d1d5db;
            --text: #111827;
            --muted: #6b7280;
            --accent: #0f766e;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f9fafb;
            color: var(--text);
            padding: 24px;
        }
        .receipt {
            max-width: 480px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
        }
        header h1 { margin: 0; font-size: 18px; }
        header p { margin: 4px 0 0; color: var(--muted); font-size: 13px; }
        .section { padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .row { display: flex; justify-content: space-between; margin: 6px 0; font-size: 14px; }
        .label { color: var(--muted); }
        .value { font-weight: 600; }
        .totals { padding: 18px 20px; background: #0f172a; color: #e5e7eb; }
        .totals .row { color: #e5e7eb; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 8px; background: #ecfeff; color: var(--accent); font-weight: 700; font-size: 12px; }
        .actions { display: flex; gap: 10px; padding: 16px 20px; justify-content: flex-end; }
        .btn { border: none; border-radius: 8px; padding: 10px 14px; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-print { background: #0f766e; color: #fff; }
        .btn-close { background: #e5e7eb; color: #111827; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .receipt { box-shadow: none; border: none; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <header>
            <h1>Internet Café Receipt</h1>
            <p>Session #{{ $session->id }} • PC {{ $session->pc_number }} • {{ $session->status }}</p>
        </header>

        <div class="section">
            <div class="row"><span class="label">Customer</span><span class="value">{{ $session->customer_name }}</span></div>
            <div class="row"><span class="label">Handled by</span><span class="value">{{ $handledBy->name ?? 'Manager' }}</span></div>
            <div class="row"><span class="label">Start</span><span class="value">{{ $start ? $start->format('M d, Y h:i A') : '—' }}</span></div>
            <div class="row"><span class="label">End</span><span class="value">{{ $end ? $end->format('M d, Y h:i A') : 'Open' }}</span></div>
            <div class="row"><span class="label">Elapsed</span><span class="value">{{ $elapsedMinutes !== null ? $elapsedMinutes.' min' : '—' }}</span></div>
            <div class="row"><span class="label">Remaining</span><span class="value">{{ $minutesGiven > 0 ? $minutesRemaining.' min' : 'Open Time' }}</span></div>
            <div class="row"><span class="label">Package</span><span class="value">{{ (int) $session->amount_paid === 100 ? '2 Hours' : '4 Hours' }}</span></div>
        </div>

        <div class="totals">
            <div class="row"><span class="label">Amount Paid</span><span class="value">₱{{ number_format((float) $session->amount_paid, 2) }}</span></div>
            <div class="row"><span class="label">PC Number</span><span class="value">{{ $session->pc_number }}</span></div>
            <div class="row"><span class="label">Status</span><span class="value"><span class="badge">{{ ucfirst($session->status) }}</span></span></div>
        </div>

        <div class="actions">
            <button class="btn btn-close" onclick="window.history.back()">Close</button>
            <button class="btn btn-print" onclick="window.print()">Print Receipt</button>
        </div>
    </div>
</body>
</html>
