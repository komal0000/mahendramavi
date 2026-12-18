@extends('admin.layout.app')
@section('s-title')<li class="breadcrumb-item active">Document Vault</li>@endsection
@section('css')<style>td,th{text-align:center !important}</style>@endsection
@section('content')
    <div class="card shadow mb-4"><div class="card-body">
        <h5>Upload Document <span class="text-muted">(max 3 MB after zipping, stored privately — never public)</span></h5>
        @if ($errors->any())<div class="alert alert-danger">{{ implode(' ', $errors->all()) }}</div>@endif
        <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data" id="document-upload-form">
            @csrf
            <div class="row">
                <div class="col-12 col-md-4 mb-3"><label>Title <span class="text-muted">(optional — defaults to file name)</span></label><input name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Admission docs Grade 1 2083"></div>
                <div class="col-12 col-md-3 mb-3"><label>Category</label>
                    <select name="category" class="form-control">
                        @foreach (\App\Models\AccountingDocument::CATEGORIES as $k => $label)<option value="{{ $k }}" {{ old('category') === $k ? 'selected' : '' }}>{{ $label }}</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-3 mb-3"><label>Or new category</label><input name="new_category" class="form-control" value="{{ old('new_category') }}" placeholder="Custom category name"></div>
                <div class="col-12 col-md-2 mb-3"><label>File(s) *</label><input type="file" name="files[]" id="document-file" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip" class="form-control" required></div>
                <div class="col-12 mb-3"><label>Description</label><input name="description" class="form-control" value="{{ old('description') }}"></div>
            </div>
            <button class="btn btn-primary">Upload to Vault</button>
            <span class="text-muted">Pick one or many files (JPG, PNG, WebP, PDF, DOC, DOCX, XLS, XLSX, ZIP). Each file is stored as its own vault document: ZIPs upload as-is, everything else is compressed into a ZIP <strong>in your browser</strong> first (≤ 3 MB per file). Archives are stored as-is (never extracted) and can only be downloaded by signed-in admins.</span>
            <div id="zip-status" class="text-muted mt-2"></div>
        </form>
    </div></div>

    <div class="card shadow"><div class="card-body">
        <div class="d-flex justify-content-between flex-wrap mb-3">
            <h5>Stored Documents</h5>
            <form method="GET" class="d-flex">
                <select name="category" class="form-control mr-2" style="width:auto" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)<option value="{{ $c }}" {{ request('category') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach
                </select>
            </form>
        </div>
        <div class="table-responsive"><table class="table table-bordered w-100">
            <tr><th>Date</th><th>Title</th><th>Category</th><th>ZIP File</th><th>Inside</th><th>Size</th><th>By</th><th></th></tr>
            @forelse ($documents as $d)
                <tr>
                    <td>{{ $d->created_at->format('Y-m-d') }}</td>
                    <td style="text-align:left">{{ $d->title }}@if($d->description)<br><small class="text-muted">{{ $d->description }}</small>@endif</td>
                    <td>{{ $d->categoryLabel() }}</td>
                    <td style="text-align:left">
                        @if ($d->thumbnail_path)
                            <img src="{{ route('admin.documents.thumbnail', $d) }}" alt="thumbnail" style="width:56px;height:56px;object-fit:cover;border-radius:6px;vertical-align:middle" class="mr-2">
                        @else
                            @php
                                $firstEntry = is_array($d->zip_entries) && count($d->zip_entries) ? $d->zip_entries[0] : $d->original_name;
                                $ext = strtolower(pathinfo((string) $firstEntry, PATHINFO_EXTENSION));
                                $fileIcons = [
                                    'pdf' => ['picture_as_pdf', 'PDF'], 'jpg' => ['image', 'JPG'], 'jpeg' => ['image', 'JPG'],
                                    'png' => ['image', 'PNG'], 'gif' => ['image', 'GIF'], 'webp' => ['image', 'WEBP'],
                                    'doc' => ['description', 'DOC'], 'docx' => ['description', 'DOCX'],
                                    'xls' => ['table_chart', 'XLS'], 'xlsx' => ['table_chart', 'XLSX'],
                                    'zip' => ['folder_zip', 'ZIP'], 'csv' => ['table_chart', 'CSV'], 'txt' => ['article', 'TXT'],
                                ];
                                [$fileIcon, $fileLabel] = $fileIcons[$ext] ?? ['folder_zip', 'ZIP'];
                            @endphp
                            <span class="badge badge-secondary mr-2" style="vertical-align:middle"><i class="material-icons" style="vertical-align:middle;font-size:16px">{{ $fileIcon }}</i> {{ $fileLabel }}</span>
                        @endif
                        {{ $d->original_name }}
                    </td>
                    <td>{{ is_array($d->zip_entries) ? count($d->zip_entries) . ' file(s)' : '—' }}<br>
                        @if (is_array($d->zip_entries) && count($d->zip_entries))
                            <small class="text-muted" title="{{ implode(', ', $d->zip_entries) }}">{{ implode(', ', array_slice($d->zip_entries, 0, 3)) }}{{ count($d->zip_entries) > 3 ? '…' : '' }}</small>
                        @endif
                    </td>
                    <td>{{ $d->sizeHuman() }}</td><td>{{ $d->uploader->name ?? '—' }}</td>
                    <td>
                        <a class="btn btn-sm btn-primary" href="{{ route('admin.documents.download', $d) }}">Download</a>
                        <form method="POST" action="{{ route('admin.documents.destroy', $d) }}" style="display:inline" onsubmit="return confirm('Delete this document permanently?')">
                            @csrf<button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty <tr><td colspan="8" class="text-muted">No documents in the vault yet.</td></tr> @endforelse
        </table></div>
        {{ $documents->links() }}
    </div></div>
@endsection
@section('script')
<script src="{{ vasset('admin/plugins/jszip/jszip.min.js') }}"></script>
<script>
    (function () {
        const form = document.getElementById('document-upload-form');
        const input = document.getElementById('document-file');
        const status = document.getElementById('zip-status');
        const MAX_BYTES = 3 * 1024 * 1024;
        let submitting = false;

        function setStatus(html) { status.innerHTML = html; }

        async function makeThumbnail(imageBlob) {
            try {
                const url = URL.createObjectURL(imageBlob);
                const img = await new Promise((resolve, reject) => {
                    const i = new Image();
                    i.onload = () => resolve(i);
                    i.onerror = reject;
                    i.src = url;
                });
                const scale = Math.min(1, 160 / Math.max(img.width || 160, img.height || 160));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(img.width * scale));
                canvas.height = Math.max(1, Math.round(img.height * scale));
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                URL.revokeObjectURL(url);
                return await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.82));
            } catch (e) {
                return null;
            }
        }

        async function firstImageBlobFromZip(file) {
            const zip = await JSZip.loadAsync(file);
            const exts = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp'];
            for (const [name, entry] of Object.entries(zip.files)) {
                if (!entry.dir && exts.some(ext => name.toLowerCase().endsWith(ext))) {
                    return await entry.async('blob');
                }
            }
            return null;
        }

        const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip'];
        function extOf(name) { const p = name.toLowerCase().split('.'); return p.length > 1 ? p.pop() : ''; }

        input.addEventListener('change', async function () {
            const files = [...input.files];
            if (!files.length) { setStatus(''); return; }
            let html = files.map(f => {
                const ok = ALLOWED_EXT.includes(extOf(f.name));
                return (ok ? '📎 ' : '⛔ ') + f.name + ' (' + (f.size / 1024).toFixed(1) + ' KB)' + (ok ? '' : ' — type not allowed');
            }).join('<br>');
            html += '<br>' + files.length + ' file(s) selected — each becomes its own vault document (non-ZIP files are zipped individually in your browser).';
            const imageFile = files.find(f => f.type.startsWith('image/'));
            if (imageFile) {
                const url = URL.createObjectURL(imageFile);
                html += '<br><img src="' + url + '" alt="preview" style="width:72px;height:72px;object-fit:cover;border-radius:6px;margin-top:6px">';
            }
            setStatus(html);
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (submitting) return;
            const files = [...input.files];
            if (!files.length) return;
            submitting = true;
            const btn = form.querySelector('button[type=submit], .btn-primary');
            setStatus('Preparing upload in your browser…');
            try {
                const disallowed = files.filter(f => !ALLOWED_EXT.includes(extOf(f.name)));
                if (disallowed.length) {
                    throw new Error('These file types are not allowed: ' + disallowed.map(f => f.name).join(', ') + '. Allowed: JPG, PNG, WebP, PDF, DOC, DOCX, XLS, XLSX, ZIP.');
                }

                const fd = new FormData();
                fd.append('_token', form.querySelector('input[name="_token"]').value);
                fd.append('title', form.querySelector('[name="title"]').value);
                fd.append('category', form.querySelector('[name="category"]').value);
                fd.append('new_category', form.querySelector('[name="new_category"]').value);
                fd.append('description', form.querySelector('[name="description"]').value);

                // Each selected file becomes its own vault document:
                // ZIPs as-is, everything else zipped individually in-browser.
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    let uploadFile;
                    let thumbBlob = null;
                    if (/\.zip$/i.test(file.name)) {
                        if (file.size > MAX_BYTES) throw new Error(file.name + ' ZIP is larger than 3 MB.');
                        uploadFile = file;
                        thumbBlob = await firstImageBlobFromZip(file);
                    } else {
                        const zip = new JSZip();
                        zip.file(file.name, file);
                        const blob = await zip.generateAsync({ type: 'blob', compression: 'DEFLATE' });
                        if (blob.size > MAX_BYTES) throw new Error(file.name + ' zipped is ' + (blob.size / 1024 / 1024).toFixed(2) + ' MB — over the 3 MB limit.');
                        const base = file.name.replace(/\.[^.]+$/, '').trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'document';
                        uploadFile = new File([blob], base + '.zip', { type: 'application/zip' });
                        if (file.type.startsWith('image/')) thumbBlob = file;
                    }
                    const thumb = thumbBlob ? await makeThumbnail(thumbBlob) : null;
                    fd.append('files[]', uploadFile, uploadFile.name);
                    if (thumb) fd.append('thumbnails[' + i + ']', thumb, 'thumbnail.jpg');
                    setStatus('Prepared ' + (i + 1) + '/' + files.length + ': ' + file.name + ' → ' + uploadFile.name);
                }

                setStatus('Uploading ' + files.length + ' file(s)…');
                const resp = await fetch(form.action, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!resp.ok) {
                    throw new Error('Server rejected the upload (' + resp.status + ').');
                }
                toastr.success(files.length + ' document(s) stored in the vault.');
                const category = form.querySelector('[name="new_category"]').value || form.querySelector('[name="category"]').value;
                window.location.href = '{{ route('admin.documents.index') }}' + (category ? '?category=' + encodeURIComponent(category.toLowerCase().replace(/\s+/g, '-')) : '');
            } catch (err) {
                submitting = false;
                setStatus('<span class="text-danger">' + err.message + '</span>');
                if (window.toastr) toastr.error(err.message);
            }
        });
    })();
</script>
@endsection
