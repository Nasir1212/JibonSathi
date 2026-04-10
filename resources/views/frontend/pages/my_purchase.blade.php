@extends('frontend.app')
@section('content')
@include('frontend.menu')


<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">My Purchases</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th> Date </th>
                                    <th>Package Name </th>
                                    <th> Payment Method </th>
                                    <th> Amount </th>
                                    <th > TRX ID </th>
                                    <th> Status </th>
                                    <th>  Biodata </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->myPurchases as $purchase)
                                    <tr>
                                        <td>{{ $purchase->payment_date ? \Carbon\Carbon::parse($purchase->payment_date)->format('d M, Y') : $purchase->created_at->format('d M, Y') }}</td>
                                        <td><span class="badge badge-info"> #{{ $purchase->package->name }}</span></td>
                                        <td>
                                            <i class="fas fa-credit-card text-muted mr-1"></i> 
                                            {{ ucfirst($purchase->method) }}
                                        </td>
                                        <td class="font-weight-bold">
                                            {{ strtoupper($purchase->currency) }} {{ number_format($purchase->paying_amount, 2) }}
                                        </td>
                                        <td><small class="text-secondary">{{ $purchase->payment_id }}</small></td>
                                        <td>
                                            @if($purchase->status == 'succeeded')
                                                <span class="badge badge-success">  Success </span>
                                            @else
                                                <span class="badge badge-warning">{{ $purchase->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-link" href="{{ route('myPurchaseBiodata', ['id' => $purchase->id]) }}"> <span class="">
                                        {{ $purchase->usedConnections->count() }} 
                                        </span></a>
                                       
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">আপনি এখনো কোনো প্যাকেজ কেনেননি।</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection