@extends('layouts.app')

@section('content')
<div class="container">
  <x-card title="employees">
    <a href="{{ route('employees.create') }}" class="btn btn-success mb-2">Add Employee</a>
    <a href="{{ route('companies.index') }}" class="btn btn-info mb-2">Company Dashboard</a>
    <table class="table table-bordered" id="employees-table">
      <thead>
        <tr>
            <th>ID</th>
            <th>First</th>
            <th>Last</th>
            <th>Company</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
      </thead>
    </table>
  </x-card>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="//cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<script src="//code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="//cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>

<script>
$(function() {
  $('#employees-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{!! route('employees.index') !!}',
    columns: [
        {data: 'id', name: 'id'},
        {data: 'first_name', name: 'first_name'},
        {data: 'last_name', name: 'last_name'},
        {data: 'company_name', name: 'company_name'},
        {data: 'email', name: 'email'},
        {data: 'phone', name: 'phone'},
        {data: 'actions', name: 'actions', orderable: false, searchable: false},
    ],
    pageLength: 10
  });
});
</script>
@endpush
