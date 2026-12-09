<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><style>
body{font-family:DejaVu Sans,sans-serif;color:#211b2c;font-size:11px}h1{color:#5B21B6;margin-bottom:4px}.muted{color:#777}.summary{width:100%;margin:18px 0;border-collapse:collapse}.summary td{background:#f4f0fb;padding:12px;border:1px solid #e6def2}.summary strong{font-size:15px}table.data{width:100%;border-collapse:collapse}table.data th{background:#5B21B6;color:white;text-align:left}table.data th,table.data td{padding:8px;border:1px solid #ddd}tbody tr:nth-child(even){background:#faf9fc}
</style></head><body>
<h1>MyFinance</h1><div class="muted">Financial report for {{ $user->name }}</div>
<p>Period: {{ $start ?? 'All time' }} — {{ $end ?? now()->format('Y-m-d') }}</p>
<table class="summary"><tr><td>Income<br><strong>Rp {{ number_format($summary['income'],0,',','.') }}</strong></td><td>Expenses<br><strong>Rp {{ number_format($summary['expenses'],0,',','.') }}</strong></td><td>Savings<br><strong>Rp {{ number_format($summary['savings'],0,',','.') }}</strong></td></tr></table>
<h2>Transactions</h2><table class="data"><thead><tr><th>Date</th><th>Name</th><th>Type</th><th>Category</th><th>Account</th><th>Amount</th></tr></thead><tbody>
@forelse($transactions as $transaction)<tr><td>{{ $transaction->transaction_date->format('d/m/Y') }}</td><td>{{ $transaction->name }}</td><td>{{ ucfirst($transaction->type) }}</td><td>{{ $transaction->category->name??'-' }}</td><td>{{ $transaction->account->name??'-' }}</td><td>Rp {{ number_format($transaction->amount,0,',','.') }}</td></tr>@empty<tr><td colspan="6">No transactions in this period.</td></tr>@endforelse
</tbody></table><p class="muted">Generated {{ now()->format('d/m/Y H:i') }} · MyFinance</p>
</body></html>
