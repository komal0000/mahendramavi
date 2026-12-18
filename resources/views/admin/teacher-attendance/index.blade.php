@extends('admin.layout.app')
@section('css')
<style>
    td, th { text-align: center !important; padding: 8px !important; border: 1px solid #b8b8b8 !important; }
    .att-check { width:26px; height:26px; vertical-align:middle; cursor:pointer; }
    .sticky-save { position:sticky; bottom:0; z-index:5; background:#fff; border-top:1px solid #dee2e6; padding:10px 4px; }
    @media (max-width: 767px){ .page-content{ padding:10px !important; } .card-body{ padding:14px !important; } }
</style>
@endsection
@section('s-title')
    <li class="breadcrumb-item active">Teacher Attendance</li>
@endsection
@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.teacherattendance.index') }}" id="load-teachers" method="post">
                @csrf
                <div class="row align-items-end">
                    <div class="col-12 col-md-5 mb-3">
                        <label for="date">Date</label>
                        @include('partials.date-picker', ['id' => 'date'])
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <button class="btn btn-primary btn-block d-md-inline-block" id="load-btn">Load Teachers</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="alert alert-warning d-none" id="holiday-banner"></div>

    <div class="card shadow d-none" id="add-attendance-holder">
        <div class="card-body">
            <div style="overflow-x:auto;max-width:100%;">
                <form action="{{ route('admin.teacherattendance.add') }}" id="add-attendance" method="post">
                    @csrf
                    <table class="w-100">
                        <tr><th>#</th><th>Name</th><th>Email</th><th>Present</th></tr>
                        <tbody id="teacher-data"></tbody>
                    </table>
                    <div class="sticky-save">
                        <button class="btn btn-primary btn-lg btn-block d-md-inline-block" id="save-btn">Save Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
<script>
    $(function () {
        $('#load-teachers').submit(function (e) {
            e.preventDefault();
            let fd = new FormData(this);
            axios.post($(this).attr('action'), fd).then((res) => {
                if (res.data.holiday) {
                    $('#holiday-banner').text('📅 Holiday: ' + res.data.holiday + ' (' + $('#date').val() + ') — attendance may still be recorded.').removeClass('d-none');
                } else {
                    $('#holiday-banner').addClass('d-none');
                }
                let html = "";
                if (res.data.teachers.length === 0) {
                    toastr.warning('No Teacher Found');
                    $('#add-attendance-holder').addClass('d-none');
                    return;
                }
                res.data.teachers.forEach((teacher, i) => {
                    html += "<tr><th>" + (i + 1) + "</th><td>" + teacher.name + "</td><td>" + teacher.email + "</td>" +
                        '<td><input type="checkbox" class="att-check" value="1" name="std_' + teacher.id + '" id="std_' + teacher.id + '"/>' +
                        '<input type="hidden" value="' + teacher.id + '" name="std[]"/></td></tr>';
                });
                $('#teacher-data').html(html);
                res.data.attendances.forEach(attendance => {
                    const el = document.getElementById(attendance.id);
                    if (el) { el.checked = attendance.present == 1; }
                });
                $('#add-attendance-holder').removeClass('d-none');
                document.getElementById('teacher-data').scrollIntoView();
            }).catch((err) => {
                toastr.error('Data Cannot be Loaded,' + (err.response?.data?.message || err.message));
            });
        });

        $('#add-attendance').submit(function (e) {
            e.preventDefault();
            block('#add-attendance-holder');
            let fd = new FormData(this);
            fd.append('date', $('#date').val());
            axios.post($(this).attr('action'), fd).then((res) => {
                if (res.data.status) {
                    toastr.success('Teacher Attendance Saved Sucessfully');
                } else {
                    toastr.error('Teacher Attendance Cannot be Saved');
                }
                unblock('#add-attendance-holder');
            }).catch((err) => {
                unblock('#add-attendance-holder');
                toastr.error('Teacher Attendance Cannot be Saved,' + (err.response?.data?.message || err.message));
            });
        });
    });
</script>
@endsection
