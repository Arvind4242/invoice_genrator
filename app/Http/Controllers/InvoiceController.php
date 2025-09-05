<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use App\Models\Invoice;


class InvoiceController extends Controller
{

    public function index()
    {
        $invoices = Invoice::orderBy('id', 'desc')->get(); 
        return view('invoices.index', compact('invoices')); 
    }

   public function create()
    {
        return view('invoices.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_date'    => 'required|date',
            'due_date'        => 'required|date|after_or_equal:invoice_date',
            'student_name'    => 'required|string|max:255',
            'student_email'   => 'nullable|email|unique:invoices,student_email',
            'student_phone'   => 'nullable|string|max:20',
            'student_address' => 'nullable|string',
            'course_name'     => 'required|string|max:255',
            'batch'           => 'required|string|max:255',
            'total_amount'    => 'required|numeric|min:0',
            'paid_amount'     => 'nullable|numeric|min:0',
            'status'          => 'required|in:paid,unpaid,partial',
        ]);

        $validated['invoice_number'] = 'INV-' . time();

        Invoice::create($validated);

        return redirect()->route('invoice.index')
                         ->with('success', 'Invoice created successfully!');
    }

   
    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('invoices.create', compact('invoice')); 
    }

   
    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_date'    => 'required|date',
            'due_date'        => 'required|date|after_or_equal:invoice_date',
            'student_name'    => 'required|string|max:255',
            'student_email'   => 'nullable|email|unique:invoices,student_email,' . $invoice->id,
            'student_phone'   => 'nullable|string|max:20',
            'student_address' => 'nullable|string',
            'course_name'     => 'required|string|max:255',
            'batch'           => 'required|string|max:255',
            'total_amount'    => 'required|numeric|min:0',
            'paid_amount'     => 'nullable|numeric|min:0',
            'status'          => 'required|in:paid,unpaid,partial',
        ]);

        $invoice->update($validated);

        return redirect()->route('invoice.index')
                         ->with('success', 'Invoice updated successfully!');
    }



        public function downloadInvoice($id)
        {
            $invoice = Invoice::findOrFail($id);

            // Generate QR code as base64
            $qrCode = base64_encode(
                QrCode::format('png')->size(150)->generate(url('/invoice/'.$invoice->id.'/view'))
            );

            // Pass both $invoice and $qrCode to the view
            $pdf = Pdf::loadView('invoices.show', compact('invoice', 'qrCode'))
                ->setOptions([
                    'isRemoteEnabled' => true,
                    'image_backend' => 'GD', // avoid Imagick
                ]);

            return $pdf->stream('Invoice-'.$invoice->invoice_number.'.pdf');
        }



        public function view($id)
        {
            $invoice = Invoice::findOrFail($id);

            // Generate QR code as base64 string (no file, no Imagick)
            $qrCode = base64_encode(
                QrCode::format('png')->size(150)->generate(url('/invoice/'.$invoice->id.'/view'))
            );

            // Generate PDF
            $pdf = Pdf::loadView('invoices.show', compact('invoice', 'qrCode'))
                ->setOptions([
                    'isRemoteEnabled' => true, // load external images if needed
                    'image_backend' => 'GD',   // force GD backend
                ]);

            return $pdf->stream('Invoice-'.$invoice->invoice_number.'.pdf');
        }



}
