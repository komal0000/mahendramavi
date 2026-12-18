@if ($popup!=null)
<div class="modal fade" id="popupModal" tabindex="-1" aria-labelledby="popupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
    <div class="modal-content">
        {{-- <div class="modal-header">
        </div> --}}
        <button style="position: absolute;top:-5px;right:-5px;height:30px;width:30px;padding:8px;background:white !important;z-index: 1;border:none;display:flex;align-items: center;justify-content: center;border-radius: 50%;" type="button" class="" data-bs-dismiss="modal" aria-label="Close">
            <img class="w-100" src="data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3e%3c/svg%3e" alt="">
            </button>
        <div class="modal-body p-1" >
            <img src="{{asset($popup->image)}}" class="w-100 d-none d-md-block" alt="">
            <img src="{{asset($popup->mobile_image)}}" class="w-100 d-block d-md-none" alt="">
            @php
                $popupLinks = [];
                if (!empty($popup->links)) {
                    $decodedLinks = json_decode($popup->links, true);
                    $popupLinks = is_array($decodedLinks) ? $decodedLinks : [];
                }
                if ($popupLinks === [] && !empty($popup->url)) {
                    $popupLinks = [['title' => 'View In Detail', 'url' => $popup->url]];
                }
            @endphp
            @if (count($popupLinks) > 0)

                <div id="popup-link" style="position: absolute;display:none;
                bottom: 10px;
                left: 0px;
                right: 0px;
                text-align: center;">
                    @foreach ($popupLinks as $popupLink)
                        <a class="btn btn-primary" style="background: #EC5252;outline:transparent;border:#EC5252;margin:4px;" target="_blank"
                            href="{{ $popupLink['url'] ?? '#' }}">{{ $popupLink['title'] ?? 'View In Detail' }}</a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
    </div>
</div>
@endif