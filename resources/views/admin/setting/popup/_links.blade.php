@php
    $popupExistingLinks = [];
    if (!empty($popup) && !empty($popup->links)) {
        $decoded = json_decode($popup->links, true);
        $popupExistingLinks = is_array($decoded) ? $decoded : [];
    } elseif (!empty($popup) && !empty($popup->url)) {
        $popupExistingLinks = [['title' => 'View In Detail', 'url' => $popup->url]];
    }

    $popupPages = \Illuminate\Support\Facades\DB::table('pages')->select('id', 'type', 'title')->orderBy('title')->get();
    $popupEvents = \Illuminate\Support\Facades\DB::table('events')->select('id', 'title')->latest()->get();
    $popupGalleries = \Illuminate\Support\Facades\DB::table('gallery_types')->select('id', 'name')->get();
    $popupTeams = \Illuminate\Support\Facades\DB::table('team_types')->select('id', 'name')->get();
    $popupPageTypes = \App\Data::pageTypes;
@endphp

<div class="col-12">
    <label>Popup Links</label>
    <div class="small text-muted mb-2">
        Add one or more buttons. Choose what the link points to (page, listing, event, gallery, team) or enter a custom URL.
    </div>
    <div id="popup-links"></div>
    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addPopupLink()">
        + Add Link
    </button>
    <input type="hidden" name="links" id="popup-links-json">
</div>

@push('script')
    <script>
        const popupRoutes = {
            page: "{{ route('page', ['id' => '___ID___']) }}",
            event: "{{ route('event', ['id' => '___ID___']) }}",
            gallery: "{{ route('gallery', ['id' => '___ID___']) }}",
            team: "{{ route('team', ['id' => '___ID___']) }}",
            listing: "{{ route('page.type', ['type' => '___ID___']) }}",
            home: "{{ route('home') }}",
            events: "{{ route('events') }}",
            galleries: "{{ route('gallery.type') }}",
            downloads: "{{ route('downloads') }}",
            teams: "{{ route('team.type') }}",
            contact: "{{ route('contact') }}",
        };
        const popupPages = @json($popupPages);
        const popupEvents = @json($popupEvents);
        const popupGalleries = @json($popupGalleries);
        const popupTeams = @json($popupTeams);
        const popupPageTypes = @json($popupPageTypes);
        const popupExistingLinks = @json($popupExistingLinks);

        function popupOptionList(type) {
            if (type === 'page') {
                return popupPages.map(p => [popupRoutes.page.replace('___ID___', p.id), (p.title || '') + ' (' + p.type + ')']);
            }
            if (type === 'event') {
                return popupEvents.map(e => [popupRoutes.event.replace('___ID___', e.id), e.title]);
            }
            if (type === 'gallery') {
                return popupGalleries.map(g => [popupRoutes.gallery.replace('___ID___', g.id), g.name]);
            }
            if (type === 'team') {
                return popupTeams.map(t => [popupRoutes.team.replace('___ID___', t.id), t.name]);
            }
            if (type === 'listing') {
                const list = [];
                Object.keys(popupPageTypes).forEach(key => list.push([popupRoutes.listing.replace('___ID___', key), popupPageTypes[key][1]]));
                list.push([popupRoutes.home, 'Home']);
                list.push([popupRoutes.events, 'Events']);
                list.push([popupRoutes.galleries, 'Galleries']);
                list.push([popupRoutes.downloads, 'Downloads']);
                list.push([popupRoutes.teams, 'Teams']);
                list.push([popupRoutes.contact, 'Contact']);
                return list;
            }
            return [];
        }

        function popupDetectType(url) {
            try {
                const path = (new URL(url || '', window.location.origin).pathname).replace(/\/+$/, '') || '/';
                if (/^\/page\/@[A-Za-z0-9_]+$/.test(path)) return 'listing';
                if (/^\/page\/\d+$/.test(path)) return 'page';
                if (/^\/event\/\d+$/.test(path)) return 'event';
                if (/^\/gallery\/\d+$/.test(path)) return 'gallery';
                if (/^\/team\/\d+$/.test(path)) return 'team';
                if (['/', '/events', '/galleries', '/downloads', '/teams', '/contact'].indexOf(path) >= 0) return 'listing';
                return 'custom';
            } catch (e) {
                return 'custom';
            }
        }

        function popupEscape(value) {
            return String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function popupFillTargets(row, type, selected) {
            const target = row.querySelector('.link-target');
            const custom = row.querySelector('.link-custom');

            target.classList.toggle('d-none', type === 'custom');
            custom.classList.toggle('d-none', type !== 'custom');

            if (type === 'custom') {
                custom.value = selected || '';
                return;
            }

            const options = popupOptionList(type);
            target.innerHTML = options.map(o => '<option value="' + popupEscape(o[0]) + '">' + popupEscape(o[1]) + '</option>').join('');

            if (selected && !options.some(o => o[0] === selected)) {
                target.insertAdjacentHTML('beforeend', '<option value="' + popupEscape(selected) + '">' + popupEscape(selected) + '</option>');
            }
            if (selected) {
                target.value = selected;
            }
        }

        function addPopupLink(data) {
            data = data || {};
            const url = data.url || '';
            const type = data.type || popupDetectType(url);
            const row = document.createElement('div');
            row.className = 'popup-link-row border rounded p-2 mb-2';
            row.innerHTML =
                '<div class="row g-2 align-items-end">' +
                    '<div class="col-md-3">' +
                        '<label class="small mb-1">Type</label>' +
                        '<select class="form-control link-type">' +
                            '<option value="page">Page</option>' +
                            '<option value="listing">Page / Section listing</option>' +
                            '<option value="event">Event</option>' +
                            '<option value="gallery">Gallery</option>' +
                            '<option value="team">Team</option>' +
                            '<option value="custom">Custom URL</option>' +
                        '</select>' +
                    '</div>' +
                    '<div class="col-md-4">' +
                        '<label class="small mb-1">Target</label>' +
                        '<select class="form-control link-target"></select>' +
                        '<input type="text" class="form-control link-custom d-none" placeholder="https://example.com">' +
                    '</div>' +
                    '<div class="col-md-3">' +
                        '<label class="small mb-1">Button text</label>' +
                        '<input type="text" class="form-control link-title" placeholder="View In Detail">' +
                    '</div>' +
                    '<div class="col-md-2">' +
                        '<button type="button" class="btn btn-danger btn-sm w-100" onclick="removePopupLink(this)">Remove</button>' +
                    '</div>' +
                '</div>';

            document.querySelector('#popup-links').appendChild(row);
            row.querySelector('.link-type').value = type;
            row.querySelector('.link-title').value = data.title || 'View In Detail';
            popupFillTargets(row, type, url);

            row.querySelector('.link-type').addEventListener('change', function() {
                popupFillTargets(row, this.value, '');
            });
        }

        function removePopupLink(button) {
            button.closest('.popup-link-row').remove();
        }

        function syncPopupLinks() {
            const links = [...document.querySelectorAll('#popup-links .popup-link-row')].map(row => {
                const type = row.querySelector('.link-type').value;
                const url = type === 'custom'
                    ? row.querySelector('.link-custom').value.trim()
                    : row.querySelector('.link-target').value;
                const title = row.querySelector('.link-title').value.trim() || 'View In Detail';

                return { title, url };
            }).filter(link => link.url !== '');

            document.querySelector('#popup-links-json').value = JSON.stringify(links);
        }

        $(function() {
            popupExistingLinks.forEach(link => addPopupLink(link));
            if (popupExistingLinks.length === 0) {
                addPopupLink({ type: 'custom' });
            }

            $('#add-slider').on('submit', function() {
                syncPopupLinks();
            });
        });
    </script>
@endpush
