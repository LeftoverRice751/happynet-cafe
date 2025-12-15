<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Receipt #{{ $session->id }} - Happy Net Cafe</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Inter:wght@400;500;600;700&display=swap');
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            padding: 40px 20px;
            color: #1e293b;
        }
        
        .receipt-wrapper {
            max-width: 380px;
            margin: 0 auto;
        }
        
        .receipt {
            background: #fff;
            border-radius: 0;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            overflow: hidden;
            position: relative;
        }
        
        /* Perforated top edge */
        .receipt::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 12px;
            background: repeating-linear-gradient(
                90deg,
                transparent 0,
                transparent 8px,
                #fff 8px,
                #fff 10px,
                transparent 10px,
                transparent 18px
            );
            background-color: #e2e8f0;
        }
        
        .receipt-header {
            padding: 32px 24px 20px;
            text-align: center;
            border-bottom: 2px dashed #e2e8f0;
        }
        
        .cafe-name {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
        }
        
        .cafe-tagline {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 4px;
        }
        
        .receipt-number {
            margin-top: 16px;
            padding: 8px 16px;
            background: #f1f5f9;
            border-radius: 20px;
            display: inline-block;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: #475569;
        }
        
        .receipt-body {
            padding: 24px;
        }
        
        .info-section {
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-size: 13px;
            color: #64748b;
        }
        
        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .total-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 20px 24px;
            margin: 0 -24px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .total-label {
            font-size: 14px;
            color: #94a3b8;
        }
        
        .total-amount {
            font-family: 'JetBrains Mono', monospace;
            font-size: 28px;
            font-weight: 700;
            color: #fff;
        }
        
        .pc-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #fff;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
        }
        
        .receipt-footer {
            padding: 20px 24px;
            text-align: center;
            border-top: 2px dashed #e2e8f0;
        }
        
        .footer-text {
            font-size: 11px;
            color: #94a3b8;
            line-height: 1.6;
        }
        
        .timestamp {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            color: #cbd5e1;
            margin-top: 12px;
        }
        
        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 24px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-print {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
        }
        
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.3);
        }
        
        .btn-close {
            background: #f1f5f9;
            color: #475569;
        }
        
        .btn-close:hover {
            background: #e2e8f0;
        }
        
        @media print {
            body {
                background: #fff;
                padding: 0;
                min-height: auto;
            }
            .receipt-wrapper {
                max-width: 100%;
            }
            .receipt {
                box-shadow: none;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-wrapper">
        <div class="receipt">
            <div class="receipt-header">
                <div class="cafe-name">Happy Net Cafe</div>
                <div class="cafe-tagline">Your Gaming Destination</div>
                <div class="receipt-number">Receipt #{{ str_pad($session->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
            
            <div class="receipt-body">
                <div class="info-section">
                    <div class="section-title">Customer Information</div>
                    <div class="info-row">
                        <span class="info-label">Name</span>
                        <span class="info-value">{{ $session->customer_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Handled By</span>
                        <span class="info-value">{{ $handledBy->name ?? 'Staff' }}</span>
                    </div>
                </div>
                
                <div class="info-section">
                    <div class="section-title">Session Details</div>
                    <div class="info-row">
                        <span class="info-label">PC Number</span>
                        <span class="pc-badge">{{ $session->pc_number }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Start Time</span>
                        <span class="info-value">{{ $start ? $start->format('M d, Y g:i A') : '—' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">End Time</span>
                        <span class="info-value">{{ $end ? $end->format('M d, Y g:i A') : 'Ongoing' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Duration</span>
                        <span class="info-value">{{ $minutesGiven > 0 ? number_format($minutesGiven / 60, 1) . ' hours' : 'Open Time' }}</span>
                    </div>
                </div>
                
                <div class="total-section">
                    <div class="total-row">
                        <span class="total-label">Amount Paid</span>
                        <span class="total-amount">₱{{ number_format((float) $session->amount_paid, 2) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="receipt-footer">
                <div class="footer-text">
                    Thank you for choosing Happy Net Cafe!<br>
                    We hope to see you again soon.
                </div>
                <div class="timestamp">
                    Printed: {{ now()->format('M d, Y g:i:s A') }}
                </div>
            </div>
        </div>
        
        <div class="actions">
            <button class="btn btn-close" onclick="window.history.back()">← Back</button>
            <button class="btn btn-print" onclick="window.print()">🖨️ Print Receipt</button>
        </div>
    </div>
</body>
</html>
