<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rent Invoice - {{ $bill->bill_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b; padding: 40px; background: #fff; }
        .header { display: flex; justify-content: space-between; border-b: 2px solid #6366f1; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 28px; font-weight: bold; color: #4f46e5; }
        .badge { background: #e0e7ff; color: #3730a3; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .info-grid { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th { background: #f1f5f9; padding: 12px; text-align: left; font-size: 12px; font-weight: bold; }
        .table td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 13px; }
        .total-box { background: #f8fafc; padding: 20px; border-radius: 10px; text-align: right; width: 250px; margin-left: auto; }
        .print-btn { background: #4f46e5; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <div style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" class="print-btn">Print / Save as PDF</button>
    </div>

    <div class="header">
        <div>
            <div class="logo">RentHub SaaS</div>
            <div style="font-size: 12px; color: #64748b;">Subscription Rental Platform</div>
        </div>
        <div style="text-align: right;">
            <h2 style="margin: 0; color: #0f172a;">TAX INVOICE</h2>
            <div style="font-size: 14px; font-weight: bold; color: #6366f1; margin-top: 4px;">#{{ $bill->bill_number }}</div>
            <div class="badge" style="margin-top: 6px; display: inline-block;">{{ strtoupper($bill->status) }}</div>
        </div>
    </div>

    <div class="info-grid">
        <div>
            <h4 style="margin: 0 0 6px 0; color: #64748b; font-size: 11px; text-transform: uppercase;">Room Owner / Landlord</h4>
            <strong>{{ $bill->owner->name }}</strong><br>
            {{ $bill->owner->business_name ?? 'Property Management' }}<br>
            {{ $bill->owner->mobile }} &bull; {{ $bill->owner->email }}<br>
            UPI ID: <strong>{{ $bill->owner->upi_id ?? 'N/A' }}</strong>
        </div>
        <div style="text-align: right;">
            <h4 style="margin: 0 0 6px 0; color: #64748b; font-size: 11px; text-transform: uppercase;">Billed To Tenant</h4>
            <strong>{{ $bill->tenant->name }}</strong><br>
            Room #{{ $bill->room->room_number }}, {{ $bill->room->property->name ?? '' }}<br>
            {{ $bill->tenant->mobile }}<br>
            Bill Month: <strong>{{ $bill->bill_month }}</strong> | Due: <strong>{{ $bill->due_date ? $bill->due_date->format('d M Y') : 'N/A' }}</strong>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Description Item</th>
                <th style="text-align: right;">Amount (INR)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Monthly Base Rent Amount (Room #{{ $bill->room->room_number }})</td>
                <td style="text-align: right;">₹{{ number_format($bill->rent_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Electricity Usage Charges</td>
                <td style="text-align: right;">₹{{ number_format($bill->electricity_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Water Supply Charge</td>
                <td style="text-align: right;">₹{{ number_format($bill->water_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Building Maintenance Charge</td>
                <td style="text-align: right;">₹{{ number_format($bill->maintenance_amount, 2) }}</td>
            </tr>
            @if($bill->gst_amount > 0)
            <tr>
                <td>GST (18%)</td>
                <td style="text-align: right;">₹{{ number_format($bill->gst_amount, 2) }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="total-box">
        <div style="font-size: 12px; color: #64748b; margin-bottom: 4px;">Grand Total Due</div>
        <div style="font-size: 24px; font-weight: bold; color: #10b981;">₹{{ number_format($bill->total_amount, 2) }}</div>
    </div>

    <div style="margin-top: 50px; border-t: 1px solid #e2e8f0; padding-top: 20px; font-size: 11px; color: #94a3b8; text-align: center;">
        This is a computer-generated tax invoice issued via RentHub Rental SaaS. No physical signature required.
    </div>
</body>
</html>
