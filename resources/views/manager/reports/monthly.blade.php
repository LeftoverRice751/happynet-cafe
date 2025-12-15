<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Monthly Sales Report - {{ $month->format('F Y') }} | Happy Net Cafe</title>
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
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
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
            color: rgba(255,255,255,0.8);
            font-size: 14px;
        }
        
        .date-badge {
            display: inline-block;
            margin-top: 16px;
            padding: 8px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 24px 32px;
            background: #f0fdf4;
            border-bottom: 1px solid #dcfce7;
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
        
        .breakdown-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 32px;
        }
        
        .breakdown-card {
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
        }
        
        .breakdown-card h4 {
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }
        
        .breakdown-card .value {
            font-size: 28px;
            font-weight: 700;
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
            background: #059669;
            color: #fff;
        }
        
        .btn-print:hover {
            background: #047857;
        }
        
        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }
        
        .btn-back:hover {
            background: #e2e8f0;
        }
        
        .month-picker {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .month-picker input {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .month-picker button {
            padding: 8px 16px;
            background: #10b981;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        
        @media print {
            body { background: #fff; padding: 0; }
            .report { box-shadow: none; }
            .actions, .month-picker { display: none; }
        }
    </style>
</head>
<body>
    <div class="report">
        <div class="header">
            <h1>Happy Net Cafe</h1>
            <p>Monthly Sales Report</p>
            <div class="date-badge">{{ $month->format('F Y') }}</div>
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
            <form method="GET" class="month-picker">
                <label>Select Month:</label>
                <input type="month" name="month" value="{{ $month->format('Y-m') }}">
                <button type="submit">View Report</button>
            </form>
            
            <h3 class="section-title">Daily Breakdown</h3>
            
            @if($dailyBreakdown->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Sessions</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dailyBreakdown as $date => $data)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($date)->format('l') }}</td>
                                <td>{{ $data['count'] }}</td>
                                <td class="amount">₱{{ number_format($data['revenue'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="text-align: center; color: #94a3b8; padding: 40px;">No transactions for this month.</p>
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
