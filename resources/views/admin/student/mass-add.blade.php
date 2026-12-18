@extends('admin.layout.app')
@section('css')
<style>
    .col-md-3{ margin-bottom:10px; }
    td, th { text-align: center !important; vertical-align: middle !important; }
    td input, td select { min-width: 110px; }
    td input[name$="[name]"] { min-width: 170px; }
    .row-ok { background: #d4edda !important; }
    .row-error { background: #f8d7da !important; }
    @media (max-width: 767px){ .page-content{ padding:10px !important; } .card-body{ padding:14px !important; } }
</style>
@endsection
@section('s-title')
    <li class="breadcrumb-item"><a href="{{ route('admin.student.index') }}">Students</a></li>
    <li class="breadcrumb-item active">Mass Add</li>
@endsection
@section('content')
    <script>
        _data = {!! json_encode($data, true) !!};
        data = getData(_data);
        gender = {!! json_encode(\App\Data::data['gender']) !!};
        const nextRollnos = {!! json_encode($nextRollnos ?? []) !!};
    </script>

    <div class="card shadow mb-3"><div class="card-body">
        <h5>Class for all students below</h5>
        <div class="row">
            <div class="col-12 col-md-3">
                <label for="academic_year_id">Academic Year</label>
                <select id="academic_year_id" class="form-control">
                    <script>document.write(getOptions(data.academic_years));</script>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label for="level_id">{{ config('app.iscollage') ? 'Program' : 'Level' }}</label>
                <select id="level_id" class="form-control" onchange="selectSection(this); suggestRolls();">
                    <script>document.write(getOptions(data.levels));</script>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label for="section_id">{{ config('app.iscollage') ? 'Semester' : 'Section' }}</label>
                <select id="section_id" class="form-control" onchange="suggestRolls();"></select>
            </div>
            <div class="col-12 col-md-3 d-flex align-items-end">
                <label class="custom-control custom-control-checkbox">
                    <input type="checkbox" class="custom-control-input" id="auto-roll" checked>
                    <span class="custom-control-label">Auto-fill Roll No sequence</span>
                </label>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-12">
                <label for="paste-box">Paste rows from Excel/Sheets (Tab or comma separated: Name, Roll, Gender, Phone, Email, Father, Mother, Guardian, DOB)</label>
                <textarea id="paste-box" class="form-control" rows="3" placeholder="Ram Sharma	1	Male	9841000000	ram@example.com	Father Name	Mother Name	Guardian	2018-05-01"></textarea>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="importPasted()">Import Pasted Rows</button>
            </div>
        </div>
    </div></div>

    <form id="mass-add-form" method="post" action="{{ route('admin.student.mass-add') }}">
        @csrf
        <input type="hidden" name="academic_year_id" id="hf-academic_year_id">
        <input type="hidden" name="level_id" id="hf-level_id">
        <input type="hidden" name="section_id" id="hf-section_id">
        <div class="card shadow"><div class="card-body">
            <div class="d-flex justify-content-between flex-wrap mb-2">
                <h5 class="mb-2">Students</h5>
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mb-2" onclick="duplicateLastRow()">Duplicate Last Row</button>
                    <button type="button" class="btn btn-sm btn-outline-primary mb-2" onclick="addRow()">+ Add Row</button>
                    <button type="button" class="btn btn-sm btn-outline-danger mb-2" onclick="clearEmptyRows()">Clear Empty Rows</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered w-100">
                    <thead><tr>
                        <th>#</th><th>Name *</th><th>Roll</th><th>Gender</th><th>Phone</th><th>Email</th>
                        <th>Father</th><th>Mother</th><th>Guardian</th><th>DOB</th><th></th>
                    </tr></thead>
                    <tbody id="student-rows"></tbody>
                </table>
            </div>
            <div id="mass-results" class="mt-3"></div>
            <button class="btn btn-primary btn-lg btn-block d-md-inline-block mt-3" id="mass-save-btn">Save All Students</button>
        </div></div>
    </form>
@endsection
@section('script')
<script>
    let rowIndex = 0;
    function genderOptions(selected) {
        let html = '';
        for (let i = 0; i < gender.length; i++) {
            html += '<option value="' + i + '"' + (i == (selected ?? 0) ? ' selected' : '') + '>' + gender[i] + '</option>';
        }
        return html;
    }
    function addRow(values) {
        values = values || {};
        const i = rowIndex++;
        const html = `<tr id="row-${i}">
            <td>${i + 1}</td>
            <td><input class="form-control" name="students[${i}][name]" value="${escapeHtml(values.name || '')}" placeholder="Student name"></td>
            <td><input class="form-control mass-roll" name="students[${i}][rollno]" value="${escapeHtml(values.rollno || '')}" placeholder="Roll"></td>
            <td><select class="form-control" name="students[${i}][gender]">${genderOptions(values.gender)}</select></td>
            <td><input class="form-control" name="students[${i}][phone]" value="${escapeHtml(values.phone || '')}"></td>
            <td><input type="email" class="form-control" name="students[${i}][email]" value="${escapeHtml(values.email || '')}"></td>
            <td><input class="form-control" name="students[${i}][father_name]" value="${escapeHtml(values.father_name || '')}"></td>
            <td><input class="form-control" name="students[${i}][mother_name]" value="${escapeHtml(values.mother_name || '')}"></td>
            <td><input class="form-control" name="students[${i}][gaurdian_name]" value="${escapeHtml(values.gaurdian_name || '')}" placeholder="Blank = father"></td>
            <td><input type="date" class="form-control" name="students[${i}][dob]" value="${escapeHtml(values.dob || '')}"></td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="document.getElementById('row-${i}').remove(); renumber();">✕</button></td>
        </tr>`;
        document.getElementById('student-rows').insertAdjacentHTML('beforeend', html);
        suggestRolls();
    }
    function escapeHtml(s) {
        return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
    }
    function renumber() {
        document.querySelectorAll('#student-rows tr').forEach((tr, idx) => { tr.children[0].textContent = idx + 1; });
    }
    function duplicateLastRow() {
        const rows = document.querySelectorAll('#student-rows tr');
        if (!rows.length) return addRow();
        const inputs = rows[rows.length - 1].querySelectorAll('input,select');
        const values = {};
        const map = ['name', 'rollno', 'gender', 'phone', 'email', 'father_name', 'mother_name', 'gaurdian_name', 'dob'];
        inputs.forEach((el, i) => { if (map[i]) values[map[i]] = el.value; });
        values.rollno = '';
        addRow(values);
    }
    function clearEmptyRows() {
        document.querySelectorAll('#student-rows tr').forEach(tr => {
            const name = tr.querySelector('input[name$="[name]"]');
            if (name && !name.value.trim()) tr.remove();
        });
        renumber();
    }
    function suggestRolls() {
        if (!document.getElementById('auto-roll')?.checked) return;
        const key = $('#academic_year_id').val() + ':' + $('#level_id').val() + ':' + ($('#section_id').val() || '');
        let next = parseInt(nextRollnos[key] || '1', 10);
        document.querySelectorAll('#student-rows tr').forEach(tr => {
            const roll = tr.querySelector('.mass-roll');
            if (roll && !roll.dataset.manual) {
                roll.value = next++;
            }
        });
    }
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('mass-roll')) e.target.dataset.manual = e.target.value ? '1' : '';
    });
    function importPasted() {
        const text = document.getElementById('paste-box').value.trim();
        if (!text) return;
        text.split(/\r?\n/).forEach(line => {
            if (!line.trim()) return;
            const p = line.split(/[\t,]/).map(s => s.trim());
            addRow({
                name: p[0] || '', rollno: p[1] || '', gender: p[2] === 'Female' ? 1 : (p[2] === 'Other' ? 2 : 0),
                phone: p[3] || '', email: p[4] || '', father_name: p[5] || '', mother_name: p[6] || '',
                gaurdian_name: p[7] || '', dob: p[8] || ''
            });
        });
        toastr.success('Rows imported — review, then Save All.');
    }
    function selectSection(ele) {
        $('#section_id').html(getOptions(anotherSelect(data.sections, $('#level_id').val(), 1), 2));
    }
    $(function () {
        for (let i = 0; i < 5; i++) addRow();
        selectSection(1);
        suggestRolls();
        $('#mass-add-form').on('submit', function (e) {
            e.preventDefault();
            $('#hf-academic_year_id').val($('#academic_year_id').val());
            $('#hf-level_id').val($('#level_id').val());
            $('#hf-section_id').val($('#section_id').val());
            clearEmptyRows();
            const named = [...document.querySelectorAll('#student-rows tr')].filter(tr => tr.querySelector('input[name$="[name]"]')?.value.trim());
            if (!named.length) { toastr.warning('Add at least one student name.'); return; }
            block('#mass-add-form');
            axios.post($(this).attr('action'), new FormData(this)).then((res) => {
                unblock('#mass-add-form');
                const box = document.getElementById('mass-results');
                let html = `<div class="alert alert-info"><strong>${res.data.created} created</strong>, ${res.data.failed} failed.</div><ul class="list-group">`;
                res.data.results.forEach((result, pos) => {
                    html += `<li class="list-group-item ${result.ok ? 'list-group-item-success' : 'list-group-item-danger'}">#${pos + 1} ${escapeHtml(result.name)} — ${result.ok ? 'Added (ID ' + result.id + ')' : 'Error: ' + escapeHtml(result.error || '')}</li>`;
                });
                html += '</ul>';
                box.innerHTML = html;
                // Mark rows by matching names in order
                const allRows = [...document.querySelectorAll('#student-rows tr')];
                res.data.results.forEach((result, pos) => {
                    const tr = allRows[pos];
                    if (tr) tr.classList.add(result.ok ? 'row-ok' : 'row-error');
                });
                toastr[res.data.failed ? 'warning' : 'success'](`Created ${res.data.created}, failed ${res.data.failed}.`);
            }).catch((err) => {
                unblock('#mass-add-form');
                toastr.error('Mass add failed: ' + (err.response?.data?.message || err.message));
            });
        });
    });
</script>
@endsection
