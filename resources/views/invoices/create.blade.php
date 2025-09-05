@extends('layouts.app')

@section('title', isset($invoice) ? 'Edit Invoice' : 'Create Invoice')

@section('content')
<div class="container">
    <h2 class="mb-4">{{ isset($invoice) ? 'Edit Invoice' : 'Create New Invoice' }}</h2>

    <form action="{{ isset($invoice) ? url('/invoice/'.$invoice->id) : url('/invoice') }}" method="POST">
        @csrf
        @if(isset($invoice))
            @method('PUT')
        @endif

        <!-- Global Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Invoice Info -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Invoice Info</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label>Invoice Number</label>
                    <input type="text" name="invoice_number" class="form-control" 
                           value="{{ $invoice->invoice_number ?? 'INV-'.time() }}" readonly>
                </div>
                <div class="col-md-3">
                    <label>Invoice Date</label>
                    <input type="date" name="invoice_date" class="form-control @error('invoice_date') is-invalid @enderror"
                           value="{{ old('invoice_date', $invoice->invoice_date ?? date('Y-m-d')) }}" required>
                    @error('invoice_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label>Due Date</label>
                    <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror"
                           value="{{ old('due_date', $invoice->due_date ?? '') }}" required>
                    @error('due_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Student Info -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">Student Info</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label>Student Name</label>
                    <input type="text" name="student_name" class="form-control @error('student_name') is-invalid @enderror"
                           value="{{ old('student_name', $invoice->student_name ?? '') }}" placeholder="Enter full name" required>
                    @error('student_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="student_email" class="form-control @error('student_email') is-invalid @enderror"
                           value="{{ old('student_email', $invoice->student_email ?? '') }}" placeholder="student@example.com">
                    @error('student_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" name="student_phone" class="form-control @error('student_phone') is-invalid @enderror"
                           value="{{ old('student_phone', $invoice->student_phone ?? '') }}" placeholder="Enter phone number">
                    @error('student_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label>Address</label>
                    <textarea name="student_address" class="form-control @error('student_address') is-invalid @enderror" placeholder="Enter address">{{ old('student_address', $invoice->student_address ?? '') }}</textarea>
                    @error('student_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Course Info -->
        <div class="card mb-4">
            <div class="card-header bg-warning">Course Info</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label>Course Name</label>
                   <select name="course_name" class="form-select" required>
                        <option value="">-- Select Course --</option>
                            @foreach(['Web Development','Python Programming','Data Science','Digital Marketing','Graphic Designing'] as $course)
                                <option value="{{ $course }}"
                                    {{ (old('course_name') ?? $invoice->course_name ?? '') === $course ? 'selected' : '' }}>
                                    {{ $course }}
                                </option>
                            @endforeach
                    </select>
                    @error('course_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label>Batch</label>
                   <select name="batch" class="form-select" required>
                        <option value="">-- Select Batch --</option>
                        <option value="Morning Batch (9:00 AM - 2:00 PM)"
                            {{ (old('batch') ?? $invoice->batch ?? '') === 'Morning Batch (9:00 AM - 2:00 PM)' ? 'selected' : '' }}>
                            Morning Batch (9:00 AM - 2:00 PM)
                        </option>
                        <option value="Evening Batch (3:00 PM - 8:00 PM)"
                            {{ (old('batch') ?? $invoice->batch ?? '') === 'Evening Batch (3:00 PM - 8:00 PM)' ? 'selected' : '' }}>
                            Evening Batch (3:00 PM - 8:00 PM)
                        </option>
                    </select>
                    @error('batch')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">Payment Info</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label>Total Amount</label>
                    <input type="number" name="total_amount" id="total_amount" class="form-control @error('total_amount') is-invalid @enderror"
                           value="{{ old('total_amount', $invoice->total_amount ?? 0) }}" placeholder="0.00" required>
                    @error('total_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label>Paid Amount</label>
                    <input type="number" name="paid_amount" id="paid_amount" class="form-control @error('paid_amount') is-invalid @enderror"
                           value="{{ old('paid_amount', $invoice->paid_amount ?? 0) }}" placeholder="0.00">
                    @error('paid_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label>Remaining Fees</label>
                    <input type="number" name="remaining_amount" id="remaining_amount" class="form-control" placeholder="0.00" 
                           value="{{ (old('total_amount', $invoice->total_amount ?? 0)) - (old('paid_amount', $invoice->paid_amount ?? 0)) }}" readonly>
                </div>
                <div class="col-md-12">
                    <label>Status</label>
                    <div class="d-flex gap-3 mt-2">
                        @foreach(['paid'=>'success','unpaid'=>'danger','partial'=>'warning'] as $status => $color)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" value="{{ $status }}"
                                       {{ old('status', $invoice->status ?? '') == $status ? 'checked' : '' }}>
                                <label class="form-check-label text-{{ $color }}">{{ ucfirst($status) }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="text-end">
            <button type="submit" class="btn btn-success btn-lg px-4">
                {{ isset($invoice) ? 'Update Invoice' : 'Create Invoice' }}
            </button>
        </div>
    </form>
</div>

<!-- JS for auto-calculating remaining fees -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const total = document.getElementById('total_amount');
    const paid = document.getElementById('paid_amount');
    const remaining = document.getElementById('remaining_amount');

    function updateRemaining() {
        const totalVal = parseFloat(total.value) || 0;
        const paidVal = parseFloat(paid.value) || 0;
        remaining.value = (totalVal - paidVal).toFixed(2);
    }

    total.addEventListener('input', updateRemaining);
    paid.addEventListener('input', updateRemaining);
});
</script>
@endsection
