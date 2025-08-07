@extends('layouts.admin')

@section('content')
<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #333;">
      <h4 class="mb-0 pt-1">Edit Order</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('order.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">No Resi</label>
          <input type="text" name="no_resi" value="{{ $order->no_resi }}" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>
</div>
@endsection
