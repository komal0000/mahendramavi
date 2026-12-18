@extends('admin.layout.app')
@section('css-include')
<style>
    .idc-studio { display: grid; grid-template-columns: 260px 1fr 290px; gap: 14px; align-items: start; }
    @media (max-width: 1199px) { .idc-studio { grid-template-columns: 1fr; } }
    .idc-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .idc-palette-btn { display: flex; align-items: center; gap: 8px; width: 100%; text-align: left; padding: 6px 10px; margin-bottom: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background: #f8fafc; font-size: 12px; cursor: grab; transition: .15s; }
    .idc-palette-btn:hover { background: #eff6ff; border-color: #3b82f6; }
    .idc-canvas-wrap { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 560px; background: #f1f5f9; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 20px; overflow: auto; }
    .idc-canvas { position: relative; box-shadow: 0 10px 30px rgba(15,23,42,.15); overflow: hidden; user-select: none; background-size: cover; background-position: center; }
    .idc-el { position: absolute; box-sizing: border-box; cursor: move; display: flex; align-items: center; justify-content: center; overflow: hidden; line-height: 1.25; padding: 2px 4px; }
    .idc-el.selected { outline: 2px solid #2563eb; outline-offset: 1px; }
    .idc-resize { position: absolute; right: -4px; bottom: -4px; width: 10px; height: 10px; background: #2563eb; border: 1px solid #fff; border-radius: 2px; cursor: nwse-resize; display: none; }
    .idc-el.selected .idc-resize { display: block; }
    .idc-preview-grid { display: flex; flex-wrap: wrap; gap: 16px; justify-content: flex-start; }
    .idc-preview-card { position: relative; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,.12); border: 1px solid #cbd5e1; background-size: cover; background-position: center; flex-shrink: 0; }
    .idc-prop-row { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 8px; }
</style>
@endsection
@section('s-title')
    <li class="breadcrumb-item active">ID Card Generator</li>
@endsection
@section('content')
<div class="card shadow mb-3">
    <div class="card-body py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <label class="mb-0 fw-bold me-1">Template:</label>
            <select id="tpl-select" class="form-control form-control-sm" style="width:220px;"></select>
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-new-portrait">+ Portrait</button>
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-new-landscape">+ Landscape</button>
            <button type="button" class="btn btn-sm btn-outline-danger" id="btn-delete-tpl">Delete</button>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="form-check form-switch mb-0 me-2">
                <input class="form-check-input" type="checkbox" id="toggle-sample-preview">
                <label class="form-check-label small" for="toggle-sample-preview">Sample Data Preview</label>
            </div>
            <button type="button" class="btn btn-sm btn-success" id="btn-save-tpl">Save Template</button>
        </div>
    </div>
</div>

<div class="idc-studio mb-4">
    <!-- Left Palette -->
    <div class="idc-panel">
        <h6 class="fw-bold mb-2">Elements &amp; Placeholders</h6>
        <p class="text-muted small mb-2">Click or drag onto card</p>
        <div id="idc-palette">
            <button type="button" class="idc-palette-btn" draggable="true" data-type="photo">Student Photo</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{student_name}}" data-text="Student Name">Student Name</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{admission_no}}" data-text="Adm: 0001">Admission No</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{roll_no}}" data-text="Roll: 1">Roll No</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{class_section}}" data-text="Class 10 - A">Class &amp; Section</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{academic_year}}" data-text="2083 BS">Academic Year</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="house_badge" data-key="@{{house_name}}" data-text="Red House">House Badge (Auto Color)</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{dob}}" data-text="DOB: 2010-01-01">Date of Birth</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{phone}}" data-text="Ph: 9800000000">Phone</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{father_name}}" data-text="Father Name">Father Name</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{guardian_name}}" data-text="Guardian Name">Guardian Name</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{address}}" data-text="Address">Address</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="placeholder" data-key="@{{school_name}}" data-text="{{ $schoolName }}">School Name</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="text" data-text="Custom Text">Custom Text</button>
            <button type="button" class="idc-palette-btn" draggable="true" data-type="shape">Rectangle / Banner</button>
        </div>
        <hr class="my-2">
        <label class="small fw-bold">Add Logo / Stamp Image</label>
        <input type="file" id="asset-upload" accept="image/*" class="form-control form-control-sm">
    </div>

    <!-- Center Canvas -->
    <div class="idc-canvas-wrap">
        <div id="idc-canvas" class="idc-canvas"></div>
        <div class="text-muted small mt-2">CR80 Standard (54mm × 85.6mm). Drag to move, corner handle to resize, Arrow keys to nudge, Delete to remove.</div>
    </div>

    <!-- Right Properties -->
    <div class="idc-panel">
        <h6 class="fw-bold mb-2">Card Settings</h6>
        <div class="mb-2">
            <label class="small">Template Name</label>
            <input type="text" id="tpl-name" class="form-control form-control-sm">
        </div>
        <div class="idc-prop-row">
            <div>
                <label class="small">Orientation</label>
                <select id="tpl-orientation" class="form-control form-control-sm">
                    <option value="portrait">Portrait</option>
                    <option value="landscape">Landscape</option>
                </select>
            </div>
            <div>
                <label class="small">Card Background</label>
                <input type="color" id="tpl-bg-color" class="form-control form-control-sm" style="height:31px;">
            </div>
        </div>
        <div class="mb-2">
            <label class="small">Background Image</label>
            <input type="file" id="tpl-bg-image" accept="image/*" class="form-control form-control-sm">
            <button type="button" class="btn btn-link btn-sm p-0 text-danger" id="btn-clear-bg">Clear Background Image</button>
        </div>
        <div class="form-check mb-2">
            <input type="checkbox" class="form-check-input" id="tpl-default">
            <label class="form-check-label small" for="tpl-default">Set as Default Template</label>
        </div>

        <hr class="my-2">
        <h6 class="fw-bold mb-2">Selected Element</h6>
        <div id="prop-empty" class="text-muted small">Click an element on the canvas to edit its properties.</div>
        <div id="prop-editor" style="display:none;">
            <div class="mb-2" id="prop-text-wrap">
                <label class="small">Text / Label</label>
                <input type="text" id="prop-text" class="form-control form-control-sm">
            </div>
            <div class="idc-prop-row">
                <div><label class="small">X</label><input type="number" id="prop-x" class="form-control form-control-sm"></div>
                <div><label class="small">Y</label><input type="number" id="prop-y" class="form-control form-control-sm"></div>
            </div>
            <div class="idc-prop-row">
                <div><label class="small">Width</label><input type="number" id="prop-w" class="form-control form-control-sm"></div>
                <div><label class="small">Height</label><input type="number" id="prop-h" class="form-control form-control-sm"></div>
            </div>
            <div class="idc-prop-row">
                <div><label class="small">Font Size</label><input type="number" id="prop-fs" class="form-control form-control-sm"></div>
                <div>
                    <label class="small">Weight</label>
                    <select id="prop-fw" class="form-control form-control-sm">
                        <option value="400">Normal</option>
                        <option value="600">Semi Bold</option>
                        <option value="700">Bold</option>
                    </select>
                </div>
            </div>
            <div class="idc-prop-row">
                <div>
                    <label class="small">Align</label>
                    <select id="prop-align" class="form-control form-control-sm">
                        <option value="left">Left</option>
                        <option value="center">Center</option>
                        <option value="right">Right</option>
                    </select>
                </div>
                <div><label class="small">Radius (px)</label><input type="number" id="prop-radius" class="form-control form-control-sm"></div>
            </div>
            <div class="idc-prop-row">
                <div><label class="small">Text Color</label><input type="color" id="prop-color" class="form-control form-control-sm" style="height:31px;"></div>
                <div><label class="small">Fill Color</label><input type="color" id="prop-bg" class="form-control form-control-sm" style="height:31px;"></div>
            </div>
            <div class="idc-prop-row">
                <div><label class="small">Border Width</label><input type="number" id="prop-bw" class="form-control form-control-sm" min="0"></div>
                <div><label class="small">Border Color</label><input type="color" id="prop-bc" class="form-control form-control-sm" style="height:31px;"></div>
            </div>
            <div class="d-flex justify-content-between gap-1 mt-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-layer-down">Back</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-layer-up">Front</button>
                <button type="button" class="btn btn-sm btn-danger" id="btn-el-delete">Remove</button>
            </div>
        </div>
    </div>
</div>

<!-- Batch Generate & PDF Export -->
<div class="card shadow mb-4">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="mb-0">Generate Student ID Cards &amp; Export PDF</h5>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-open-print">Print / Save as PDF</button>
            <button type="button" class="btn btn-sm btn-primary" id="btn-download-pdf">Download PDF</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-2">
                <label class="small">Academic Year</label>
                <select id="flt-ay" class="form-control form-control-sm">
                    <option value="">All</option>
                    @foreach ($academicYears as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Level / Class</label>
                <select id="flt-level" class="form-control form-control-sm">
                    <option value="">All</option>
                    @foreach ($levels as $lvl)
                        <option value="{{ $lvl->id }}">{{ $lvl->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Section</label>
                <select id="flt-section" class="form-control form-control-sm">
                    <option value="">All</option>
                    @foreach ($sections as $sec)
                        <option value="{{ $sec->id }}" data-level="{{ $sec->level_id }}">{{ $sec->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">House</label>
                <select id="flt-house" class="form-control form-control-sm">
                    <option value="">All</option>
                    @foreach ($houses as $h)
                        <option value="{{ $h->id }}">{{ $h->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small">Search Name / Reg</label>
                <input type="text" id="flt-search" class="form-control form-control-sm" placeholder="Search...">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-sm btn-dark w-100" id="btn-load-students">Load Students</button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="small text-muted" id="student-count-label">Click "Load Students" to preview ID cards.</div>
            <div>
                <button type="button" class="btn btn-sm btn-link p-0 me-2" id="btn-select-all">Select All</button>
                <button type="button" class="btn btn-sm btn-link p-0 text-secondary" id="btn-deselect-all">Deselect All</button>
            </div>
        </div>

        <div id="student-list-strip" class="d-flex flex-wrap gap-2 mb-3"></div>
        <div id="idc-preview-grid" class="idc-preview-grid"></div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script>
(function () {
    const templates = @json($templates);
    const presets = @json($presets);
    const schoolName = @json($schoolName);
    const sampleStudent = {
        student_name: 'Aarav Sharma',
        admission_no: 'Adm: 2083-001',
        roll_no: 'Roll: 12',
        class_section: 'Class 10 - A',
        academic_year: '2083 BS',
        house_name: 'Red House',
        house_color: '#dc2626',
        dob: 'DOB: 2011-05-14',
        phone: 'Ph: 9800000000',
        father_name: 'Ram Sharma',
        mother_name: 'Sita Sharma',
        guardian_name: 'Ram Sharma',
        address: 'Kathmandu, Nepal',
        photo_url: null,
        school_name: schoolName
    };

    let currentTpl = null;
    let selectedElId = null;
    let clearBgImage = false;
    let bgImageFile = null;
    let loadedStudents = [];
    let selectedStudentIds = new Set();

    const canvasEl = document.getElementById('idc-canvas');
    const tplSelect = document.getElementById('tpl-select');

    function canvasDims(orientation) {
        return orientation === 'landscape' ? { w: 514, h: 324 } : { w: 324, h: 514 };
    }

    function populateTemplateSelect() {
        tplSelect.innerHTML = '';
        templates.forEach(t => {
            const opt = document.createElement('option');
            opt.value = t.id;
            opt.textContent = t.name + (t.is_default ? ' (Default)' : '');
            if (currentTpl && t.id === currentTpl.id) opt.selected = true;
            tplSelect.appendChild(opt);
        });
    }

    function loadTemplate(tpl) {
        currentTpl = JSON.parse(JSON.stringify(tpl));
        selectedElId = null;
        clearBgImage = false;
        bgImageFile = null;
        document.getElementById('tpl-name').value = currentTpl.name || '';
        document.getElementById('tpl-orientation').value = currentTpl.orientation || 'portrait';
        document.getElementById('tpl-bg-color').value = currentTpl.background_color || '#ffffff';
        document.getElementById('tpl-default').checked = !!currentTpl.is_default;
        renderCanvas();
        renderInspector();
        renderPreviews();
    }

    function resolveText(el, student) {
        if (el.type === 'placeholder' || el.type === 'house_badge') {
            if (!student) return el.key || el.text || '';
            const key = (el.key || '').replace(/^\{\{|\}\}$/g, '');
            return student[key] ?? el.text ?? '';
        }
        return el.text || '';
    }

    function renderCardInto(container, tpl, student, interactive) {
        const dims = canvasDims(tpl.orientation || 'portrait');
        container.style.width = dims.w + 'px';
        container.style.height = dims.h + 'px';
        container.style.backgroundColor = tpl.background_color || '#ffffff';
        if (tpl.background_image_url) {
            container.style.backgroundImage = `url('${tpl.background_image_url}')`;
        } else if (tpl.background_image) {
            container.style.backgroundImage = `url('{{ asset('') }}${tpl.background_image}')`;
        } else {
            container.style.backgroundImage = 'none';
        }
        container.innerHTML = '';

        (tpl.elements || []).forEach(el => {
            const node = document.createElement('div');
            node.className = 'idc-el' + (interactive && el.id === selectedElId ? ' selected' : '');
            node.dataset.id = el.id;
            node.style.left = (el.x || 0) + 'px';
            node.style.top = (el.y || 0) + 'px';
            node.style.width = (el.width || 100) + 'px';
            node.style.height = (el.height || 24) + 'px';
            node.style.zIndex = el.zIndex || 1;
            node.style.borderRadius = (el.borderRadius || 0) + 'px';
            if (el.borderWidth) {
                node.style.border = `${el.borderWidth}px solid ${el.borderColor || '#000000'}`;
            }

            if (el.type === 'house_badge' && student && student.house_color) {
                node.style.backgroundColor = student.house_color;
            } else if (el.backgroundColor) {
                node.style.backgroundColor = el.backgroundColor;
            }

            if (el.type === 'photo') {
                if (student && student.photo_url) {
                    const img = document.createElement('img');
                    img.src = student.photo_url;
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    node.appendChild(img);
                } else {
                    node.style.color = '#64748b';
                    node.style.fontSize = '11px';
                    node.textContent = 'PHOTO';
                }
            } else if (el.type === 'image' && el.imageUrl) {
                const img = document.createElement('img');
                img.src = el.imageUrl;
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'contain';
                node.appendChild(img);
            } else if (el.type !== 'shape') {
                node.style.fontSize = (el.fontSize || 12) + 'px';
                node.style.fontWeight = el.fontWeight || '400';
                node.style.color = el.color || '#0f172a';
                const align = el.textAlign || 'left';
                node.style.justifyContent = align === 'center' ? 'center' : (align === 'right' ? 'flex-end' : 'flex-start');
                node.style.textAlign = align;
                node.textContent = resolveText(el, student);
            }

            if (interactive) {
                const rh = document.createElement('div');
                rh.className = 'idc-resize';
                node.appendChild(rh);
                attachElementHandlers(node, rh, el);
            }
            container.appendChild(node);
        });
    }

    function renderCanvas() {
        if (!currentTpl) return;
        const preview = document.getElementById('toggle-sample-preview').checked ? sampleStudent : null;
        renderCardInto(canvasEl, currentTpl, preview, true);
    }

    function getSelectedEl() {
        return (currentTpl?.elements || []).find(e => e.id === selectedElId) || null;
    }

    function renderInspector() {
        const el = getSelectedEl();
        document.getElementById('prop-empty').style.display = el ? 'none' : 'block';
        document.getElementById('prop-editor').style.display = el ? 'block' : 'none';
        if (!el) return;

        document.getElementById('prop-text-wrap').style.display = (el.type === 'text' || el.type === 'placeholder' || el.type === 'house_badge') ? 'block' : 'none';
        document.getElementById('prop-text').value = el.type === 'text' ? (el.text || '') : (el.key || el.text || '');
        document.getElementById('prop-x').value = Math.round(el.x || 0);
        document.getElementById('prop-y').value = Math.round(el.y || 0);
        document.getElementById('prop-w').value = Math.round(el.width || 80);
        document.getElementById('prop-h').value = Math.round(el.height || 24);
        document.getElementById('prop-fs').value = el.fontSize || 12;
        document.getElementById('prop-fw').value = el.fontWeight || '400';
        document.getElementById('prop-align').value = el.textAlign || 'left';
        document.getElementById('prop-radius').value = el.borderRadius || 0;
        document.getElementById('prop-color').value = el.color || '#0f172a';
        document.getElementById('prop-bg').value = el.backgroundColor || '#ffffff';
        document.getElementById('prop-bw').value = el.borderWidth || 0;
        document.getElementById('prop-bc').value = el.borderColor || '#000000';
    }

    function attachElementHandlers(node, rh, el) {
        node.addEventListener('mousedown', (e) => {
            if (e.target === rh) return;
            e.stopPropagation();
            selectedElId = el.id;
            renderCanvas();
            renderInspector();

            const startX = e.clientX, startY = e.clientY;
            const origX = el.x || 0, origY = el.y || 0;
            function onMove(ev) {
                el.x = Math.round(origX + (ev.clientX - startX));
                el.y = Math.round(origY + (ev.clientY - startY));
                node.style.left = el.x + 'px';
                node.style.top = el.y + 'px';
                document.getElementById('prop-x').value = el.x;
                document.getElementById('prop-y').value = el.y;
            }
            function onUp() {
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onUp);
                renderPreviews();
            }
            window.addEventListener('mousemove', onMove);
            window.addEventListener('mouseup', onUp);
        });

        rh.addEventListener('mousedown', (e) => {
            e.stopPropagation();
            const startX = e.clientX, startY = e.clientY;
            const origW = el.width || 80, origH = el.height || 24;
            function onMove(ev) {
                el.width = Math.max(16, Math.round(origW + (ev.clientX - startX)));
                el.height = Math.max(12, Math.round(origH + (ev.clientY - startY)));
                node.style.width = el.width + 'px';
                node.style.height = el.height + 'px';
                document.getElementById('prop-w').value = el.width;
                document.getElementById('prop-h').value = el.height;
            }
            function onUp() {
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onUp);
                renderPreviews();
            }
            window.addEventListener('mousemove', onMove);
            window.addEventListener('mouseup', onUp);
        });
    }

    function addElementFromConfig(cfg, x = 40, y = 40) {
        if (!currentTpl) return;
        const id = 'el_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
        const base = { id, x, y, zIndex: (currentTpl.elements.length + 1), fontSize: 13, fontWeight: '600', color: '#0f172a', textAlign: 'left', borderRadius: 0 };
        if (cfg.type === 'photo') {
            Object.assign(base, { type: 'photo', width: 100, height: 120, backgroundColor: '#f1f5f9', borderWidth: 2, borderColor: '#1e3a8a', borderRadius: 8 });
        } else if (cfg.type === 'shape') {
            Object.assign(base, { type: 'shape', width: 200, height: 40, backgroundColor: '#1e3a8a' });
        } else if (cfg.type === 'house_badge') {
            Object.assign(base, { type: 'house_badge', key: cfg.key, text: cfg.text, width: 120, height: 24, backgroundColor: '#dc2626', color: '#ffffff', borderRadius: 12, textAlign: 'center', fontSize: 11, fontWeight: '700' });
        } else if (cfg.type === 'image') {
            Object.assign(base, { type: 'image', imageUrl: cfg.imageUrl, width: 80, height: 80 });
        } else {
            Object.assign(base, { type: cfg.type, key: cfg.key || null, text: cfg.text || 'Text', width: 180, height: 24 });
        }
        currentTpl.elements.push(base);
        selectedElId = id;
        renderCanvas();
        renderInspector();
        renderPreviews();
    }

    // Palette click & drag-drop
    document.querySelectorAll('.idc-palette-btn').forEach(btn => {
        btn.addEventListener('click', () => addElementFromConfig({
            type: btn.dataset.type,
            key: btn.dataset.key,
            text: btn.dataset.text
        }));
        btn.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('application/json', JSON.stringify({
                type: btn.dataset.type,
                key: btn.dataset.key,
                text: btn.dataset.text
            }));
        });
    });

    canvasEl.addEventListener('dragover', (e) => e.preventDefault());
    canvasEl.addEventListener('drop', (e) => {
        e.preventDefault();
        const raw = e.dataTransfer.getData('application/json');
        if (!raw) return;
        const rect = canvasEl.getBoundingClientRect();
        addElementFromConfig(JSON.parse(raw), Math.round(e.clientX - rect.left), Math.round(e.clientY - rect.top));
    });

    canvasEl.addEventListener('mousedown', () => {
        selectedElId = null;
        renderCanvas();
        renderInspector();
    });

    // Inspector bindings
    const propBindings = [
        ['prop-text', (el, v) => { if (el.type === 'text') el.text = v; else el.key = v; }],
        ['prop-x', (el, v) => el.x = Number(v) || 0],
        ['prop-y', (el, v) => el.y = Number(v) || 0],
        ['prop-w', (el, v) => el.width = Math.max(10, Number(v) || 10)],
        ['prop-h', (el, v) => el.height = Math.max(10, Number(v) || 10)],
        ['prop-fs', (el, v) => el.fontSize = Math.max(6, Number(v) || 12)],
        ['prop-fw', (el, v) => el.fontWeight = v],
        ['prop-align', (el, v) => el.textAlign = v],
        ['prop-radius', (el, v) => el.borderRadius = Math.max(0, Number(v) || 0)],
        ['prop-color', (el, v) => el.color = v],
        ['prop-bg', (el, v) => el.backgroundColor = v],
        ['prop-bw', (el, v) => el.borderWidth = Math.max(0, Number(v) || 0)],
        ['prop-bc', (el, v) => el.borderColor = v],
    ];
    propBindings.forEach(([id, fn]) => {
        document.getElementById(id).addEventListener('input', (e) => {
            const el = getSelectedEl();
            if (!el) return;
            fn(el, e.target.value);
            renderCanvas();
            renderPreviews();
        });
    });

    document.getElementById('btn-layer-up').addEventListener('click', () => {
        const el = getSelectedEl();
        if (!el) return;
        el.zIndex = (el.zIndex || 1) + 1;
        renderCanvas();
    });
    document.getElementById('btn-layer-down').addEventListener('click', () => {
        const el = getSelectedEl();
        if (!el) return;
        el.zIndex = Math.max(0, (el.zIndex || 1) - 1);
        renderCanvas();
    });
    document.getElementById('btn-el-delete').addEventListener('click', () => {
        if (!currentTpl || !selectedElId) return;
        currentTpl.elements = currentTpl.elements.filter(e => e.id !== selectedElId);
        selectedElId = null;
        renderCanvas();
        renderInspector();
        renderPreviews();
    });

    document.addEventListener('keydown', (e) => {
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) return;
        const el = getSelectedEl();
        if (!el) return;
        const step = e.shiftKey ? 5 : 1;
        if (e.key === 'ArrowLeft') { el.x -= step; e.preventDefault(); }
        else if (e.key === 'ArrowRight') { el.x += step; e.preventDefault(); }
        else if (e.key === 'ArrowUp') { el.y -= step; e.preventDefault(); }
        else if (e.key === 'ArrowDown') { el.y += step; e.preventDefault(); }
        else if (e.key === 'Delete' || e.key === 'Backspace') {
            currentTpl.elements = currentTpl.elements.filter(x => x.id !== el.id);
            selectedElId = null;
            e.preventDefault();
        } else return;
        renderCanvas();
        renderInspector();
    });

    document.getElementById('tpl-name').addEventListener('input', (e) => { if (currentTpl) currentTpl.name = e.target.value; });
    document.getElementById('tpl-orientation').addEventListener('change', (e) => {
        if (!currentTpl) return;
        currentTpl.orientation = e.target.value;
        renderCanvas();
        renderPreviews();
    });
    document.getElementById('tpl-bg-color').addEventListener('input', (e) => {
        if (!currentTpl) return;
        currentTpl.background_color = e.target.value;
        renderCanvas();
        renderPreviews();
    });
    document.getElementById('tpl-default').addEventListener('change', (e) => {
        if (currentTpl) currentTpl.is_default = e.target.checked;
    });
    document.getElementById('tpl-bg-image').addEventListener('change', (e) => {
        const f = e.target.files[0];
        if (!f || !currentTpl) return;
        bgImageFile = f;
        clearBgImage = false;
        currentTpl.background_image_url = URL.createObjectURL(f);
        renderCanvas();
    });
    document.getElementById('btn-clear-bg').addEventListener('click', () => {
        if (!currentTpl) return;
        bgImageFile = null;
        clearBgImage = true;
        currentTpl.background_image = null;
        currentTpl.background_image_url = null;
        renderCanvas();
    });
    document.getElementById('toggle-sample-preview').addEventListener('change', renderCanvas);

    document.getElementById('asset-upload').addEventListener('change', async (e) => {
        const f = e.target.files[0];
        if (!f) return;
        const fd = new FormData();
        fd.append('file', f);
        const res = await axios.post('{{ route("admin.id-cards.upload-asset") }}', fd);
        if (res.data.status) {
            addElementFromConfig({ type: 'image', imageUrl: res.data.url });
        }
        e.target.value = '';
    });

    tplSelect.addEventListener('change', () => {
        const found = templates.find(t => String(t.id) === String(tplSelect.value));
        if (found) loadTemplate(found);
    });

    document.getElementById('btn-new-portrait').addEventListener('click', () => {
        loadTemplate({ id: null, name: 'New Portrait Card', orientation: 'portrait', background_color: '#ffffff', elements: JSON.parse(JSON.stringify(presets.portrait)), is_default: false });
    });
    document.getElementById('btn-new-landscape').addEventListener('click', () => {
        loadTemplate({ id: null, name: 'New Landscape Card', orientation: 'landscape', background_color: '#ffffff', elements: JSON.parse(JSON.stringify(presets.landscape)), is_default: false });
    });

    document.getElementById('btn-save-tpl').addEventListener('click', async () => {
        if (!currentTpl) return;
        const fd = new FormData();
        if (currentTpl.id) fd.append('id', currentTpl.id);
        fd.append('name', currentTpl.name || 'Untitled Template');
        fd.append('orientation', currentTpl.orientation || 'portrait');
        fd.append('background_color', currentTpl.background_color || '#ffffff');
        fd.append('is_default', currentTpl.is_default ? '1' : '0');
        fd.append('elements', JSON.stringify(currentTpl.elements));
        if (bgImageFile) fd.append('background_image', bgImageFile);
        if (clearBgImage) fd.append('clear_background_image', '1');

        const res = await axios.post('{{ route("admin.id-cards.templates.save") }}', fd);
        if (res.data.status) {
            const saved = res.data.template;
            saved.background_image_url = res.data.background_image_url;
            const idx = templates.findIndex(t => t.id === saved.id);
            if (idx >= 0) templates[idx] = saved;
            else templates.push(saved);
            currentTpl = JSON.parse(JSON.stringify(saved));
            populateTemplateSelect();
            alert('Template saved!');
        }
    });

    document.getElementById('btn-delete-tpl').addEventListener('click', async () => {
        if (!currentTpl || !currentTpl.id) return;
        if (!confirm('Delete this template?')) return;
        await axios.post('{{ url("admin/id-cards/templates/delete") }}/' + currentTpl.id);
        const idx = templates.findIndex(t => t.id === currentTpl.id);
        if (idx >= 0) templates.splice(idx, 1);
        populateTemplateSelect();
        if (templates.length) loadTemplate(templates[0]);
    });

    // Students loading & PDF export
    async function loadStudents() {
        const res = await axios.post('{{ route("admin.id-cards.students") }}', {
            academic_year_id: document.getElementById('flt-ay').value,
            level_id: document.getElementById('flt-level').value,
            section_id: document.getElementById('flt-section').value,
            house_id: document.getElementById('flt-house').value,
            search: document.getElementById('flt-search').value,
        });
        loadedStudents = res.data.students || [];
        selectedStudentIds = new Set(loadedStudents.map(s => s.id));
        renderStudentStrip();
        renderPreviews();
    }

    function renderStudentStrip() {
        const strip = document.getElementById('student-list-strip');
        document.getElementById('student-count-label').textContent = `${loadedStudents.length} students loaded (${selectedStudentIds.size} selected)`;
        strip.innerHTML = '';
        loadedStudents.forEach(s => {
            const label = document.createElement('label');
            label.className = 'badge bg-light text-dark border p-2 d-inline-flex align-items-center gap-1';
            label.style.cursor = 'pointer';
            const cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.checked = selectedStudentIds.has(s.id);
            cb.addEventListener('change', () => {
                if (cb.checked) selectedStudentIds.add(s.id);
                else selectedStudentIds.delete(s.id);
                document.getElementById('student-count-label').textContent = `${loadedStudents.length} students loaded (${selectedStudentIds.size} selected)`;
                renderPreviews();
            });
            label.appendChild(cb);
            label.appendChild(document.createTextNode(' ' + s.student_name + ' (' + s.roll_raw + ')'));
            strip.appendChild(label);
        });
    }

    function renderPreviews() {
        const grid = document.getElementById('idc-preview-grid');
        grid.innerHTML = '';
        if (!currentTpl) return;
        loadedStudents.filter(s => selectedStudentIds.has(s.id)).forEach(s => {
            const card = document.createElement('div');
            card.className = 'idc-preview-card';
            card.dataset.studentId = s.id;
            renderCardInto(card, currentTpl, s, false);
            grid.appendChild(card);
        });
    }

    document.getElementById('btn-load-students').addEventListener('click', loadStudents);
    document.getElementById('btn-select-all').addEventListener('click', () => {
        selectedStudentIds = new Set(loadedStudents.map(s => s.id));
        renderStudentStrip();
        renderPreviews();
    });
    document.getElementById('btn-deselect-all').addEventListener('click', () => {
        selectedStudentIds.clear();
        renderStudentStrip();
        renderPreviews();
    });

    document.getElementById('btn-open-print').addEventListener('click', () => {
        if (!currentTpl || !currentTpl.id) {
            alert('Please save the template first.');
            return;
        }
        const ids = Array.from(selectedStudentIds).join(',');
        const url = `{{ route('admin.id-cards.print') }}?template_id=${currentTpl.id}&student_ids=${encodeURIComponent(ids)}`;
        window.open(url, '_blank');
    });

    document.getElementById('btn-download-pdf').addEventListener('click', async () => {
        const cards = document.querySelectorAll('#idc-preview-grid .idc-preview-card');
        if (!cards.length) {
            alert('Load and select at least one student first.');
            return;
        }
        if (!window.jspdf || !window.html2canvas) {
            document.getElementById('btn-open-print').click();
            return;
        }
        const { jsPDF } = window.jspdf;
        const isLandscape = (currentTpl.orientation === 'landscape');
        const cardW = isLandscape ? 85.6 : 54.0;
        const cardH = isLandscape ? 54.0 : 85.6;
        const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        const cols = isLandscape ? 2 : 3;
        const rows = isLandscape ? 4 : 3;
        const marginX = (210 - cols * cardW) / (cols + 1);
        const marginY = (297 - rows * cardH) / (rows + 1);

        let i = 0;
        for (const card of cards) {
            const pageIdx = Math.floor(i / (cols * rows));
            const pos = i % (cols * rows);
            if (i > 0 && pos === 0) pdf.addPage();
            const col = pos % cols;
            const row = Math.floor(pos / cols);
            const x = marginX + col * (cardW + marginX);
            const y = marginY + row * (cardH + marginY);

            const canvas = await window.html2canvas(card, { scale: 2, useCORS: true });
            const imgData = canvas.toDataURL('image/png');
            pdf.addImage(imgData, 'PNG', x, y, cardW, cardH);
            i++;
        }
        pdf.save((currentTpl.name || 'id-cards').toLowerCase().replace(/[^a-z0-9]+/g, '-') + '.pdf');
    });

    populateTemplateSelect();
    if (templates.length) loadTemplate(templates[0]);
})();
</script>
@endsection
