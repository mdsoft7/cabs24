<div class="table-responsive">
    <table id="alternative-pagination" class="table nowrap dt-responsive align-middle table-hover table-bordered" style="width:100%">
        <thead class="table-light">
            <tr>
                <th>Sl</th>
                <th>Party Name</th>
                <th>Date</th>
                <th>Paid Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daily_sales_cash as $val)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-medium">{{ $val->party_name }}</td>
                    <td>{{ $val->created_at->format('d-m-Y') }}</td>
                    <td><span class="text-success fw-bold">{{ number_format($val->paid_amnt, 2) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No cash records found for the selected dates.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
