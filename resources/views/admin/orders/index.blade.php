@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Zamówienia klientów</h4>
</div>

@if($orders->isEmpty())
    <div class="alert alert-info">Brak zamówień.</div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Klient i adres</th>
                        <th>Produkty</th>
                        <th>Kwota</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>
                                <strong>{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</strong><br>
                                <small class="text-muted">
                                    {{ $order->shipping_email ?? $order->user->email ?? '' }}
                                    @if($order->shipping_phone) · {{ $order->shipping_phone }} @endif
                                </small><br>
                                <small class="text-muted">
                                    {{ $order->shipping_address }}, {{ $order->shipping_postal_code }} {{ $order->shipping_city }}
                                </small>
                            </td>
                            <td>
                                <ul class="mb-0 ps-3">
                                    @foreach($order->items as $item)
                                        <li>{{ $item->product->name ?? 'Produkt niedostępny' }} × {{ $item->quantity }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td><strong>{{ number_format($order->total, 2, ',', ' ') }} zł</strong></td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width: 165px">
                                        @foreach(['w przygotowaniu', 'wysłane', 'dostarczone'] as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Zapisz</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
