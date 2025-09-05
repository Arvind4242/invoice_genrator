<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }
        .invoice-box {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            line-height: 24px;
            font-size: 14px;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            text-align: right;
            color: #2c3e50;
        }
        .information {
            margin-bottom: 40px;
        }
        .information td {
            padding: 5px;
        }
        .invoice-details {
            margin: 20px 0;
        }
        table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        table td, table th {
            padding: 8px;
            border: 1px solid #ddd;
        }
        table th {
            background: #f5f5f5;
            font-weight: bold;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <!-- Company & Invoice Title -->
   <table width="100%">
        <tr>
            <td>
                <!-- Company Logo -->
           <img src="{{ public_path('asset/images/logo.png') }}" style="width:150px; max-width:150px;">

                
                <!-- <h2>Zalgo Infotech Pvt Ltd</h2> -->
                <p>
                    Near Sant Kripal Aashram, Koteshwar Rd, <br>
                    Bahodapur, Vinay Nagar, Gwalior M. P. 474012 <br>
                    Phone: +91 9244213326 <br>
                    Landline No: 07514521125
                </p>
            </td>
<td style="text-align:center; vertical-align:top;">
    <img src="data:image/png;base64,{{ $qrCode }}" width="150" height="150">
    <p style="font-size: 10px; margin-top: 5px;">Scan to view/download</p>
</td>

        </tr>
    </table>

    <!-- Billing Info -->
    <div class="information">
        <table width="100%">
            <tr>
                <td>
                    <strong>Bill To:</strong><br>
                    {{ $invoice->student_name }}<br>
                    {{ $invoice->student_email ?? '-' }}<br>
                    {{ $invoice->student_address ?? '-' }}
                </td>
                <td>
                    <strong>Invoice No:</strong> {{ $invoice->invoice_number }} <br>
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }} <br>
                    <strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('d-m-Y') }} <br>
                    <strong>Batch:</strong> {{ $invoice->batch ?? '-' }} <br>
                    <strong>Course:</strong> {{ $invoice->course_name ?? '-' }}
                </td>
            </tr>
        </table>
    </div>


  <!-- Totals -->
<table width="100%" style="margin-top: 20px; text-align:left;">
    <tr>
       <td class="total" style="text-align:left;">
    Total fee Amount: {{ number_format($invoice->total_amount, 2) }} <br>
    Paid fee: {{ number_format($invoice->paid_amount, 2) }} <br>
    <strong>Remaining fee: {{ number_format($invoice->total_amount - $invoice->paid_amount, 2) }}</strong>
</td>

    </tr>
</table>


    <!-- Footer -->
    <p style="margin-top: 40px; text-align: center; font-size: 12px;">
        Thank you for your business!
    </p>
</div>

</body>
</html>
