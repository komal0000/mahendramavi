@forelse ($data as $page)
    @php $a = json_decode($page->desc ?? ''); @endphp
    <div class="t2-alumni-col" data-batch="{{ $a->alu_1 ?? '' }}">
        <a href="{{ route('page', ['id' => $page->id]) }}" class="block t2-card t2-alumni-card">
            <div class="image">
                <img src="{{ asset($page->image) }}" alt="{{ $page->title }}" loading="lazy">
                @if (!empty($a->alu_1))
                    <span class="t2-batch-badge"><i class="fas fa-graduation-cap"></i> {{ $a->alu_1 }}</span>
                @endif
            </div>
            <div class="block-desc px-3 py-3">
                <h5>{{ $page->title }}</h5>
                @if (!empty($a->alu_2) || !empty($a->alu_3))
                    <p class="t2-alumni-role">
                        {{ $a->alu_2 ?? '' }}@if (!empty($a->alu_2) && !empty($a->alu_3)) <span>at</span> @endif{{ $a->alu_3 ?? '' }}
                    </p>
                @endif
                @if (!empty($a->alu_4))
                    <p class="t2-alumni-loc"><i class="fas fa-map-marker-alt"></i> {{ $a->alu_4 }}</p>
                @endif
                <p>{{ $page->short_desc }}</p>
                <span class="span">View Profile <i class="fas fa-arrow-right"></i></span>
            </div>
        </a>
    </div>
@empty
    @if (method_exists($data, 'currentPage') && $data->currentPage() == 1)
        <p class="text-center text-grey py-5" style="width:100%">Alumni profiles will be added soon.</p>
    @endif
@endforelse
