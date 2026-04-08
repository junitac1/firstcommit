@extends('dashboard.index')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Add Transaction</h4>
</div>

<form action="{{ route('transaction.store') }}" method="POST">
@csrf

<div class="row g-3">

    <!-- USER -->
    <div class="col-md-6">
        <select name="user_id" id="userSelect" class="form-select" required>
            <option value="">Select User</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-phone="{{ $user->tlp }}">
                    {{ $user->email }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Pilih user yang meminjam buku</small>
    </div>

    <!-- BOOK -->
    <div class="col-md-6">
        <select name="book_id" class="form-select" required>
            <option value="">Select Book</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}">
                    {{ $book->title }} ({{ $book->book_code }})
                </option>
            @endforeach
        </select>
        <small class="text-muted">Pilih buku yang akan dipinjam</small>
    </div>

    <!-- USER NAME AUTO -->
    <div class="col-md-6">
        <input type="text" id="namaUser" class="form-control"
               placeholder="User Name" readonly>
    </div>

    <!-- PHONE AUTO -->
    <div class="col-md-6">
        <input type="text" id="telpUser" class="form-control"
               placeholder="Phone Number" readonly>
    </div>

    <!-- BORROW DATE -->
    <div class="col-md-6">
        <input type="text" class="form-control"
               value="{{ now()->format('d M Y') }}" readonly>
        <small class="text-muted">Tanggal pengambilan buku (otomatis hari ini)</small>
    </div>

    <!-- DEADLINE -->
    <div class="col-md-6">
        <input type="date" name="deadline" class="form-control"
               min="{{ now()->format('Y-m-d') }}" required>
        <small class="text-muted">Batas maksimal pengembalian buku</small>
    </div>

</div>

<div class="mt-3">
    <a href="/transaction" class="btn btn-secondary">Cancel</a>
    <button class="btn" style="background:#1a1a1a;color:white;">Save</button>
</div>

</form>

<script>
document.getElementById('userSelect').addEventListener('change', function() {
    let selected = this.options[this.selectedIndex];

    document.getElementById('namaUser').value = selected.getAttribute('data-name') || '';
    document.getElementById('telpUser').value = selected.getAttribute('data-phone') || '';
});
</script>

@endsection