@extends('user.index')

@section('title', 'Borrowing History')

@section('content')

    <div class="container-fluid py-5">
        <div class="mb-4 d-flex justify-content-between">
            <div>
                <h2 class="fw-bold" style="color: #6B5D54">Borrowing History</h2>
                <small class="text-muted">List of books you have borrowed</small>
            </div>
        </div>

        <!-- FILTER -->
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                        Borrowed
                    </option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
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
                        <th width="50">No</th>
                        <th>Book</th>
                        <th>Borrow Date</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $trx)
                        @php
                            $isOverdue = $trx->status == 'borrowed' && $trx->deadline < now();
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $trx->book->title }}</td>

                            <td>
                                {{ $trx->borrow_date ? $trx->borrow_date->format('d M Y') : '-' }}
                            </td>

                            <td>
                                {{ $trx->deadline ? $trx->deadline->format('d M Y') : '-' }}
                            </td>

                            <td>
                                @if ($isOverdue)
                                    <span class="badge bg-danger">Overdue</span>
                                @elseif($trx->status == 'borrowed')
                                    <span class="badge bg-warning text-dark">Borrowed</span>
                                @else
                                    <span class="badge bg-success">Returned</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No borrowing history yet
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>

@endsection