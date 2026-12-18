{{-- Billing shortcuts — shown on the admin dashboard only when env billing=true. --}}
@if (config('app.billing', false))
    @php
        $billingTotals = DB::table('fee_invoices')
            ->selectRaw('COALESCE(SUM(net_amount),0) as net, COALESCE(SUM(paid_amount),0) as paid')
            ->first();
        $billingOutstanding = round((float) $billingTotals->net - (float) $billingTotals->paid, 2);
        $billingCards = [
            ['route' => 'admin.billing.index', 'icon' => 'account_balance_wallet', 'title' => 'Billing', 'sub' => 'Collected Rs ' . number_format((float) $billingTotals->paid, 2)],
            ['route' => 'admin.billing.payments', 'icon' => 'payments', 'title' => 'Record Payment', 'sub' => 'FIFO allocation'],
            ['route' => 'admin.billing.defaulters', 'icon' => 'warning', 'title' => 'Defaulters', 'sub' => 'Outstanding Rs ' . number_format($billingOutstanding, 2)],
            ['route' => 'admin.billing.structures', 'icon' => 'price_change', 'title' => 'Fee Structures', 'sub' => 'Per grade + custom heads'],
        ];
    @endphp
    <style>
        .billing-icons .stats-card .card-title { font-size: 1.05rem; line-height: 1.3; }
        .billing-icons .stats-card .stats-text { font-size: .85rem; }
        .billing-icons .stats-icon { flex: 0 0 auto; }
        .billing-icons a:hover .stats-card { box-shadow: 0 4px 14px rgba(0,0,0,.12); }
    </style>
    <div class="row stats-row billing-icons mb-3">
        @foreach ($billingCards as $card)
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <a href="{{ route($card['route']) }}" class="text-decoration-none" style="display:block">
                    <div class="card card-transparent stats-card h-100" style="min-height:96px">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="card-title mb-1">{{ $card['title'] }}</h5>
                                <p class="stats-text mb-0">{{ $card['sub'] }}</p>
                            </div>
                            <div class="stats-icon change-success"><i class="material-icons">{{ $card['icon'] }}</i></div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
