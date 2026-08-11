@extends('layouts.app', ['title' => 'Order - Tokobestari'])

@section('content')

    <div class="modal fade" id="resultModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hasil Cek Data</h5>
            </div>
                @if (session('result'))
                @php
                   $result = session('result');
                @endphp
                <div class="modal-body">
                    <h2>Data yang valid : {{ count($result['valid_rows']) }}</h2>
                    <h2>Data yang tidak valid</h2>
                    <ul class="list-group">
                        @foreach ($result["messages"] as $message)
                            <li class="list-group-item">{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            <div class="modal-footer">
                <button type="button" id="closeModal" class="btn btn-primary">Tutup</button>
            </div>
            </div>
        </div>
    </div>
    
    @if(session('result'))
        <script>
           $(document).ready(function() {
                $('#resultModal').modal('show');
            });

            $("#closeModal").on("click", function() {
                $('#resultModal').modal('hide');
            });
        </script>
    @endif

    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @error('insert')
        <div class="alert alert-dark" role="alert">
            {{ $message }}
        </div>
    @enderror

    <div class="col-xl-12">
        <div class="card border-0 rounded">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>Selamat Datang <strong>{{ auth()->user()->name }}</strong></div>
                    <a href="{{ route('logout') }}" style="cursor: pointer" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();" class="btn btn-md btn-primary">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
                <hr>
                <div class="mb-3 col-md-4">
                    <form action="{{ route('orders.import.csv') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label for="input_csv" class="form-label">Input CSV</label>
                        <input class="form-control py-1" name="input_csv" type="file" id="input_csv" accept=".csv">
                        @error('input_csv')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <div class="form-check mb-2 mt-2">
                            <input class="form-check-input" type="checkbox" name="check_first" id="checkFirst">
                            <label class="form-check-label" for="checkFirst">
                                Cek Data Sebelum Import
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">Cek / Import</button>
                    </form>
                </div>
                <table class="table">
                <thead>
                    <tr>
                    <th scope="col">Order Number</th>
                    <th scope="col">SKU</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->sku }}</td>
                            <td>{{ $order->qty }}</td>
                            <td>{{ $order->price }}</td>
                        </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection