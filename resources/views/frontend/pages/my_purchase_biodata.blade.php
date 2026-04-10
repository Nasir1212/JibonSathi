@extends('frontend.app')
@section('content')
@include('frontend.menu')

<div class="container my-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 font-weight-bold">My Purchased Biodata</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th> Info</th>
                                    <th>Purchase Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchasedItems as $item)
                                    <tr class="align-middle">
                                        <td class="ps-4">
                                            <span class="fw-bold text-primary">#{{ $loop->iteration }}</span>
                                        </td>
                                      
                                        <td>
                                            <small class="text-muted d-block">{{ $item->biodata->name }}</small>
                                        </td>
                                        <td>
                                            {{ $item->created_at->format('M d, Y') }}
                                        </td>
                                        {{-- <td>
                                            @if($item->status == 'active' || $item->status == 'approved')
                                                <span class="badge rounded-pill bg-success-subtle text-success border border-success">Approved</span>
                                            @else
                                                <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning">Pending</span>
                                            @endif
                                        </td> --}}
                                       
                                        {{-- <td class="text-center px-4">
                                                <a href="{{ url('detailsProfile/'.Crypt::encrypt($item->biodata_id))}}" class="btn btn-sm btn-outline-primary shadow-sm px-3">
                                                    <i class="bi bi-eye pe-1"></i> View Details
                                                </a>
                                        </td> --}}
                                          
                                        @php
                                          
                                            $expiryDate = $item->created_at->addDays($item->purchase->package->valid);
                                            $isExpired = now()->greaterThan($expiryDate); 
                                            $daysLeft =  now()->diffInDays($expiryDate, false);
                                            @endphp

                                             @if(!$isExpired)
                                            <td>
                                                <div class="d-flex flex-column">
                                                <span class="text-success fw-bold">Active</span>
                                                <small class="text-muted">Expires in {{ ceil($daysLeft) }} days</small>
                                            </div>
                                            </td>
                                            @else
                                            <td class="text-center px-4">
                                            <span class="badge bg-danger">Expired</span>
                                            </td>
                                            @endif

                                            @if(!$isExpired)

                                            <td class="text-center px-4">
                                            <a href="{{ url('detailsProfile/'.Crypt::encrypt($item->biodata_id))}}" class="btn btn-sm btn-outline-primary shadow-sm px-3">
                                                <i class="bi bi-eye pe-1"></i> View 
                                            </a>
                                            </td>
                                            @else
                                            <td class="text-center px-4">
                                            <a href="{{ url('detailsProfile/'.Crypt::encrypt($item->biodata_id))}}" class="btn btn-sm btn-outline-warning shadow-sm px-3 text-dark">
                                                <i class="bi bi-eye pe-1"></i> Unlock  
                                            </a>
                                            </td>
                                            @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <p class="mb-0">You haven't purchased any biodata yet.</p>
                                             
                                                <a href="{{ url(auth()->user()->gender == 'Male'?'/allMaleProfile':'/allFemaleProfile') }}" class="btn btn-link">Browse Biodata</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($purchasedItems->hasPages())
                    <div class="card-footer bg-white py-3">
                        {{ $purchasedItems->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection