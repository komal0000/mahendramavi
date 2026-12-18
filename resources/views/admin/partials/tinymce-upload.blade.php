{{-- Shared TinyMCE initialisation with image upload support. --}}
<script>
    window.pusoeTinyMCE = {
        uploadUrl: "{{ route('admin.tinymce.image-upload') }}",
        linksUrl: "{{ route('admin.tinymce.links') }}",
        csrfToken: "{{ csrf_token() }}",
        defaults: {
            plugins: [
                'advlist anchor autolink codesample fullscreen help image imagetools internalpage',
                'lists link media noneditable preview',
                'searchreplace table template visualblocks wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic underline forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link internalpage image media table | removeformat code fullscreen preview help',
            toolbar_mode: 'floating',
            images_upload_handler: function (blobInfo, success, failure) {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', window.pusoeTinyMCE.uploadUrl);
                xhr.setRequestHeader('X-CSRF-TOKEN', window.pusoeTinyMCE.csrfToken);
                xhr.onload = function () {
                    var json;
                    try {
                        json = JSON.parse(xhr.responseText);
                    } catch (e) {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }

                    if (xhr.status === 200 && json.location) {
                        success(json.location);
                        return;
                    }

                    failure('HTTP Error: ' + xhr.status + ' ' + xhr.statusText);
                };
                xhr.onerror = function () {
                    failure('Image upload failed due to a network error.');
                };

                var formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            },
            automatic_uploads: true,
        },
    };

    // --- Internal page link picker (button: "Internal Link") ---
    function pusoeEscapeHtml(s) {
        return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function pusoeInternalLinkDialog(editor) {
        let dialog = document.getElementById('pusoe-internal-link-dialog');
        if (!dialog) {
            const style = document.createElement('style');
            style.textContent = '#pusoe-internal-link-dialog{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:100000;display:flex;align-items:flex-start;justify-content:center;padding-top:8vh}'
                + '#pusoe-internal-link-dialog .box{background:#fff;border-radius:10px;padding:20px;width:min(560px,92vw);max-height:78vh;display:flex;flex-direction:column}'
                + '#pusoe-internal-link-dialog .results{overflow-y:auto;margin-top:10px;border:1px solid #dee2e6;border-radius:8px}'
                + '#pusoe-internal-link-dialog .item{display:block;width:100%;text-align:left;background:#fff;border:0;border-bottom:1px solid #eee;padding:10px 14px;cursor:pointer}'
                + '#pusoe-internal-link-dialog .item:hover{background:#eef6ff}'
                + '#pusoe-internal-link-dialog .group{padding:8px 14px;background:#f4f6f8;font-weight:700;font-size:.85rem}';
            document.head.appendChild(style);

            dialog = document.createElement('div');
            dialog.id = 'pusoe-internal-link-dialog';
            dialog.innerHTML = '<div class="box">'
                + '<div style="display:flex;justify-content:space-between;align-items:center"><h5 style="margin:0">Insert Internal Link</h5>'
                + '<button type="button" id="pusoe-link-close" class="btn btn-sm btn-outline-secondary">✕ Close</button></div>'
                + '<input type="search" id="pusoe-link-search" class="form-control mt-3" placeholder="Search pages, team members, events, galleries, FAQs…">'
                + '<div class="results" id="pusoe-link-results"><div class="group">Loading…</div></div>'
                + '<p class="text-muted mt-2 mb-0" style="font-size:.85rem">Tip: select text in the editor first, then pick a page to link that text. With no selection, the page title becomes the link text.</p>'
                + '</div>';
            document.body.appendChild(dialog);
            dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.style.display = 'none'; });
            document.getElementById('pusoe-link-close').addEventListener('click', function () { dialog.style.display = 'none'; });

            let searchTimer = null;
            document.getElementById('pusoe-link-search').addEventListener('input', function () {
                clearTimeout(searchTimer);
                const q = this.value;
                searchTimer = setTimeout(function () { pusoeLoadInternalLinks(editor, q); }, 250);
            });
        }
        dialog.style.display = 'flex';
        const searchEl = document.getElementById('pusoe-link-search');
        searchEl.value = '';
        pusoeLoadInternalLinks(editor, '');
        setTimeout(function () { searchEl.focus(); }, 50);
    }

    function pusoeLoadInternalLinks(editor, q) {
        const box = document.getElementById('pusoe-link-results');
        fetch(window.pusoeTinyMCE.linksUrl + '?q=' + encodeURIComponent(q || ''), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': window.pusoeTinyMCE.csrfToken },
            credentials: 'same-origin'
        }).then(r => r.json()).then(data => {
            let html = '';
            (data.groups || []).forEach(group => {
                html += '<div class="group">' + pusoeEscapeHtml(group.label) + '</div>';
                (group.items || []).forEach(function (item) {
                    const payload = encodeURIComponent(JSON.stringify(item));
                    html += '<button type="button" class="item" data-link="' + payload + '">🔗 ' + pusoeEscapeHtml(item.title)
                        + ' <span style="color:#888;font-size:.8em">' + pusoeEscapeHtml(item.url) + '</span></button>';
                });
            });
            box.innerHTML = html || '<div class="group">No pages found.</div>';
            box.querySelectorAll('.item').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const dialogEl = document.getElementById('pusoe-internal-link-dialog');
                    if (dialogEl.style.display === 'none') return;
                    dialogEl.style.display = 'none';
                    const item = JSON.parse(decodeURIComponent(btn.dataset.link));
                    pusoeInsertInternalLink(editor, item.url, item.title);
                }, { once: true });
            });
        }).catch(function () {
            box.innerHTML = '<div class="group">Could not load pages. Please try again.</div>';
        });
    }

    function pusoeInsertInternalLink(editor, url, title) {
        editor.focus();
        const selectedText = editor.selection.getContent({ format: 'text' }).trim();
        if (selectedText) {
            editor.execCommand('mceInsertLink', false, { href: url, title: title });
        } else {
            editor.insertContent('<a href="' + pusoeEscapeHtml(url) + '">' + pusoeEscapeHtml(title) + '</a> ');
        }
    }

    if (window.tinymce) {
        tinymce.PluginManager.add('internalpage', function (editor) {
            editor.ui.registry.addButton('internalpage', {
                icon: 'link',
                text: 'Internal Link',
                tooltip: 'Insert link to an internal page',
                onAction: function () { pusoeInternalLinkDialog(editor); }
            });
        });
    }

    function pusoeInitTinyMCE(selector, extra) {
        return tinymce.init($.extend({}, window.pusoeTinyMCE.defaults, {
            selector: selector,
        }, extra || {}));
    }
</script>
