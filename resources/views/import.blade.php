@extends('app')

@section('content')
<div class="container">
    <h2>Import Orders (CSV)</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ url('/') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>CSV File</label>
            <input type="file" name="csv_file" class="form-control" required>
        </div>

        <button class="btn btn-primary">
            Start Import
        </button>
    </form>

    <h2>CSV Import Reports</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>File</th>
                <th>Total Rows</th>
                <th>Imported</th>
                <th>Duplicates</th>
                <th>Failed</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($reports as $report)
            <tr>
                <td>{{ $report->file_name }}</td>
                <td>{{ $report->total_rows }}</td>
                <td>{{ $report->imported }}</td>
                <td>{{ $report->duplicates }}</td>
                <td>{{ $report->failed }}</td>
                <td>{{ $report->created_at->format('d M Y H:i') }}</td>
                
            </tr>
        @empty
            <tr><td colspan="7">No imports found</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
