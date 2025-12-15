<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daily Sales Report - {{ $date->format('F d, Y') }} | Happy Net Cafe</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            padding: 40px;
            line-height: 1.5;
        }
        
        .report {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            padding: 32px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        
        .header p {
            color: #94a3b8;
            font-size: 14px;
        }
        
        .date-badge {
            display: inline-block;
            margin-top: 16px;
            padding: 8px 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 24px 32px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .stat-card {
            text-align: center;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }
        
        .stat-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }
        
        .content {
            padding: 32px;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 16px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        th {
            background: #f8fafc;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
        }
        
        tr:hover td {
            background: #f8fafc;
        }
        
        .amount {
            font-weight: 600;
            color: #10b981;
        }
        
        .footer {
            padding: 20px 32px;
            background: #f8fafc;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
        }
        
        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            padding: 24px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .btn-print {
            background: #0f172a;
            color: #fff;
        }
        
        .btn-print:hover {
            background: #1e293b;
        }
        
        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }
        
        .btn-back:hover {
            background: #e2e8f0;
        }
        
        .date-picker {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .date-picker input {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .date-picker button {
            padding: 8px 16px;
            background: #3b82f6;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        
        @media print {
            body { background: #fff; padding: 0; }
            .report { box-shadow: none; }
            .actions, .date-picker { display: none; }
        }
    </style>
</head>
<body>
    <div class="report">
        <div class="header">
            <h1>Happy Net Cafe</h1>
            <p>Daily Sales Report</p>
            <div class="date-badge">{{ $date->format('l, F d, Y') }}</div>
        </div>
        
        <div class="summary">
            <div class="stat-card">
                <div class="stat-value">₱{{ number_format($totalRevenue, 2) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $totalSessions }}</div>
                <div class="stat-label">Total Sessions</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₱{{ $totalSessions > 0 ? number_format($totalRevenue / $totalSessions, 2) : '0.00' }}</div>
                <div class="stat-label">Avg per Session</div>
            </div>
        </div>
        
        <div class="content">
            <form method="GET" class="date-picker">
                <label>Select Date:</label>
                <input type="date" name="date" value="{{ $date->format('Y-m-d') }}">
                <button type="submit">View Report</button>
            </form>
            
            <h3 class="section-title">Transaction Details</h3>
            
            @if($sessions->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Time</th>
                            <th>Customer</th>
                            <th>PC</th>
                            <th>Duration</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessions as $index => $session)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($session->start_time)->format('g:i A') }}</td>
                                <td>{{ $session->customer_name }}</td>
                                <td>PC {{ $session->pc_number }}</td>
                                <td>{{ $session->minutes_given > 0 ? ($session->minutes_given / 60) . ' hrs' : 'Open' }}</td>
                                <td class="amount">₱{{ number_format($session->amount_paid, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="text-align: center; color: #94a3b8; padding: 40px;">No transactions for this date.</p>
            @endif
        </div>
        
        <div class="footer">
            Report generated on {{ now()->format('F d, Y g:i A') }} • Happy Net Cafe Management System
        </div>
    </div>
    
    <div class="actions">
        <a href="{{ route('manager.dashboard') }}" class="btn btn-back">← Back to Dashboard</a>
        <button class="btn btn-print" onclick="window.print()">🖨️ Print Report</button>
    </div>
</body>
</html>
