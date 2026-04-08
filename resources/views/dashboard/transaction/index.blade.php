@extends('dashboard.index')

@section('content')

<div class="mb-4 d-flex justify-content-between">
    <div>
        <h4 class="fw-bold">Transaction Management</h4>
        <small class="text-muted">Manage borrowing and returns</small>
    </div>
    <a href="/transaction/create" class="btn" style="background:#1a1a1a;color:white;">
        <i class="fa-solid fa-plus me-1"></i> New Transaction
    </a>
</div>

<!-- STATS -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="p-3 shadow-sm rounded" style="background:#6B5D54; color: black;">
            <small>Total Transactions</small>
            <h5>{{ $data->count() }}</h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 shadow-sm rounded" style="background:#6B5D54; color: black;">
            <small>Borrowed</small>
            <h5>{{ $data->where('status','borrowed')->count() }}</h5>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 shadow-sm rounded" style="background:#6B5D54; color: black;">
            <small>Returned</small>
            <h5>{{ $data->where('status','returned')->count() }}</h5>
        </div>
    </div>
</div>

<!-- FILTER -->
<form method="GET" action="{{ url('/transaction') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
               placeholder="Search..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="borrowed" {{ request('status')=='borrowed'?'selected':'' }}>
                Borrowed
            </option>
            <option value="returned" {{ request('status')=='returned'?'selected':'' }}>
                Returned
            </option>
        </select>
    </div>
</form>

<!-- TABLE -->
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">

        <thead class="table-light">
            <tr>
                <th>Borrower</th>
                <th>Book</th>
                <th>Borrow Date</th>
                <th>Deadline</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $row)

            @php
                $isOverdue = $row->status == 'borrowed' && \Carbon\Carbon::parse($row->deadline)->isPast();
            @endphp

            <tr>

                <td>
                    <div>
                        <div>{{ $row->user->email }}</div>
                        <small class="text-muted">{{ $row->user->telephone }}</small>
                    </div>
                </td>

                <td>
                    <div>
                        <div>{{ $row->book->title }}</div>
                        <small class="text-muted">{{ $row->book->book_code }}</small>
                    </div>
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($row->borrow_date)->format('d M Y') }}
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($row->deadline)->format('d M Y') }}
                </td>

                <td>
                    @if($isOverdue)
                        <span class="badge bg-danger">Overdue</span>
                    @elseif($row->status == 'borrowed')
                        <span class="badge bg-warning text-dark">Borrowed</span>
                    @else
                        <span class="badge bg-success">Returned</span>
                    @endif
                </td>

                <td>
                    @if ($row->status == 'borrowed')
                        <form action="{{ route('transaction.update', $row->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')

                            <button class="btn btn-sm"
                                    style="background:#6B5D54;color:white;"
                                    onclick="return confirm('Return this book?')">
                                <i class="fa-solid fa-rotate-left"></i>
                            </button>
                        </form>
                    @endif
                </td>

            </tr>

            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    No transactions found
                </td>
            </tr>
            @endforelse

        </tbody>

    </table>
</div>

@endsection