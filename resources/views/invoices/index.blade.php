@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Invoice List</h2>
    <a href="{{ url('/invoice/create') }}" class="btn btn-success">New Invoice</a>
</div>

<table class="table table-bordered table-striped mt-3">
    <thead>
        <tr>
            <th>#</th>
            <th>Invoice No</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($invoices as $index => $invoice)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->student_name }}</td>
                <td>{{ $invoice->total_amount }}</td>
                <td>{{ $invoice->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('invoice.view', $invoice->id) }}" class="btn btn-info btn-sm" target="_blank">View</a>
                    <a href="{{ route('invoice.download', $invoice->id) }}" class="btn btn-primary btn-sm">Download</a>
                    <a href="{{ url('/invoice/'.$invoice->id.'/edit') }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ url('/invoice/'.$invoice->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this invoice?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No invoices found</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
