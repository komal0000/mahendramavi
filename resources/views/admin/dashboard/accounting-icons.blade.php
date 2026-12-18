{{-- Accounting shortcuts — shown on the admin dashboard only when env accounting=true. --}}
@if (config('app.accounting', false))
    @php
        $fy = \App\Services\FiscalYearService::current();
        $accTotals = app(\App\Services\AccountingService::class)->fiscalYearTotals($fy['label']);
        $accCards = [
            ['route' => 'admin.accounting.index', 'icon' => 'calculate', 'title' => 'Accounting', 'sub' => 'FY ' . $fy['label'] . ' · ' . $accTotals['vouchers'] . ' vouchers'],
            ['route' => 'admin.accounting.vouchers.add', 'icon' => 'receipt_long', 'title' => 'New Voucher', 'sub' => 'General / Payment / Receipt'],
            ['route' => 'admin.accounting.trial-balance', 'icon' => 'balance', 'title' => 'Trial Balance', 'sub' => 'Income Rs ' . number_format($accTotals['income'], 2)],
            ['route' => 'admin.documents.index', 'icon' => 'folder_zip', 'title' => 'Document Vault', 'sub' => 'Private ZIP storage ≤ 3 MB'],
        ];
    @endphp
    <style>
        .accounting-icons .stats-card .card-title { font-size: 1.05rem; line-height: 1.3; }
        .accounting-icons .stats-card .stats-text { font-size: .85rem; }
        .accounting-icons .stats-icon { flex: 0 0 auto; }
        .accounting-icons a:hover .stats-card { box-shadow: 0 4px 14px rgba(0,0,0,.12); }
    </style>
    <div class="row stats-row accounting-icons mb-3">
        @foreach ($accCards as $card)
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
