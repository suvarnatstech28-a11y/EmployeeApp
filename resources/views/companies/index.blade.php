@extends('layouts.app')

@section('content')
<div class="container">
  <x-card title="Companies">
    <a href="{{ route('companies.create') }}" class="btn btn-success mb-2">Add Company</a>
    <a href="{{ route('employees.index') }}" class="btn btn-info mb-2">Employee Dashboard</a>
    <table class="table table-bordered" id="companies-table">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Logo</th><th>Website</th><th>Actions</th>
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
  $('#companies-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: '{!! route('companies.index') !!}',
    columns: [
      { data: 'id', name: 'id' },
      { data: 'name', name: 'name' },
      { data: 'email', name: 'email' },
      { data: 'logo_url', name: 'logo', orderable:false, searchable:false,
        render: function(data){ return data ? '<img src="'+data+'" width="50" />' : ''; }
      },
      { data: 'website', name: 'website' },
      { data: 'actions', name: 'actions', orderable:false, searchable:false }
    ],
    pageLength: 10
  });
});
</script>
@endpush
