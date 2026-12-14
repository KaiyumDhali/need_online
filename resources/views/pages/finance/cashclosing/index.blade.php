<x-default-layout>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Cash Closing</h3>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($todayClosing)
                <div class="alert alert-info">
                    আজকে মোট closed amount: {{ number_format($todayClosing->closing_amount, 2) }}
                    (সর্বশেষ closing: {{ $todayClosing->updated_at->format('h:i A') }})
                </div>
            @endif

            <form action="{{ route('cash.closing.store') }}" method="POST">
                @csrf
                <div class="row">
                  @can('read cash closing date')
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="closing_date" class="form-control" value="{{ $today }}">
                        </div>
                    @else
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="text" class="form-control" value="{{ $today }}" readonly>
                        </div>
                    @endcan

                    <div class="col-md-3">
                        <label class="form-label">Amount (Today's Movement)</label>
                        <input type="text" class="form-control" value="{{ number_format($new_movement, 2) }}" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Expected Closing Balance</label>
                        <input type="text" class="form-control" value="{{ number_format($expected_total, 2) }}" readonly>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100"
                            {{ $new_movement == 0 ? 'disabled' : '' }}>
                            Closing Cash
                        </button>
                    </div>
                </div>

                @if($new_movement == 0)
                    <small class="text-muted d-block mt-2">নতুন কোনো transaction নেই, তাই এখন close করার কিছু নেই।</small>
                @endif
            </form>

            <hr>

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Closing Date</th>
                        <th>Closing Amount</th>
                        <th>Done By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($closingList as $item)
                        <tr>
                            <td>{{ $item->closing_date }}</td>
                            <td>{{ number_format($item->closing_amount, 2) }}</td>
                            <td>{{ $item->done_by_name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">No closing history</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-default-layout>