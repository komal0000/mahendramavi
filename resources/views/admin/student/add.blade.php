@extends('admin.layout.app')
@section('css')
<link rel="stylesheet" href="{{vasset('admin/plugins/drophify/css/dropify.min.css')}}">
<style>
    .col-md-3{
        margin-bottom:10px;
    }
    .no-change{
        margin-right:5px;
    }

    .form-control{
        padding: 0.375rem 0.75rem !important;
    }
    .wizard-progress{ display:flex; gap:8px; flex-wrap:wrap; }
    .wizard-progress button{ flex:1 1 0; min-width:120px; }
    .wizard-nav{ position:sticky; bottom:0; z-index:10; background:#fff; border-top:1px solid #dee2e6; padding:12px 4px; display:flex; gap:10px; }
    .wizard-nav .btn{ flex:1; }
    @media (min-width: 768px){ .wizard-nav .btn{ flex:0 0 auto; min-width:160px; } }
    @media (max-width: 767px){ .page-content{ padding:10px !important; } }
</style>
@endsection
@section('page-option')
@endsection
@section('s-title')
    <li class="breadcrumb-item">
        <a href="{{route('admin.student.index')}}">Students</a>
    </li>
    <li class="breadcrumb-item active">
        Add
    </li>
@endsection
@section('content')
    <script>
        _data={!! json_encode($data,true) !!};
        data=getData(_data);
        renderDataList("pin",data.pins);
        renderDataList("country",data.countries);
        renderDataList("state",data.states);
        renderDataList("district",data.districts);
        renderDataList("tehsils",data.tehsils);
        gender={!! json_encode(\App\Data::data['gender'])!!};;
    </script>

    <div >

    </div>
    <div class="card shadow mb-3">
        <div class="card-body">
           <form action="{{route('admin.student.add')}}" id="add-student" method="post" enctype="multipart/form-data">
                @csrf
                <div class="wizard-progress mb-2" role="tablist" aria-label="Student add steps">
                    <button type="button" class="btn btn-primary wizard-tab" data-goto="1">1 · Admission</button>
                    <button type="button" class="btn btn-outline-primary wizard-tab" data-goto="2">2 · Student &amp; Family</button>
                    <button type="button" class="btn btn-outline-primary wizard-tab" data-goto="3">3 · Optional &amp; Documents</button>
                </div>
                <p class="text-muted mb-3">Quick add: Step 1 + name/guardian in Step 2 are enough to save. Everything in Step 3 is optional and can be filled later from Edit. Tick the small lock checkbox next to a field to keep its value for the next student (bulk entry).</p>
                <div class="form-step" data-step="1">
                <div class="row">
                    <div class="col-md-12 card-title">
                        Admission Info
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        
                        <label for="academic_year_id"> <input  type="checkbox" value="1" class="no_change" data-id="academic_year_id" > Academic Year</label>
                        <select name="academic_year_id" id="academic_year_id" class="form-control" >
                            <script>
                                document.write(getOptions(data.academic_years));
                            </script>
                        </select>
                    </div>
                   
                    <div class="col-12 col-sm-6 col-md-3">
                        
                        <label for="level_id"> <input  type="checkbox" value="1" class="no_change" data-id="level_id" > {{config('app.iscollage')?"Program":"Level"}}</label>
                        <select name="level_id" id="level_id" class="form-control" onchange="selectSection(this);">
                            <script>
                                document.write(getOptions(data.levels));
                            </script>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        
                        <label for="section_id"> <input  type="checkbox" value="1" class="no_change" data-id="section_id" > {{config('app.iscollage')?"Semester":"Section"}}</label>
                        <select name="section_id" id="section_id" class="form-control">
                            
                        </select>
                    </div>
                    @if (config('app.manual_registration')==1)     
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="no">Reg No</label>
                        <input type="text" name="no" id="no" class="form-control" required >
                    </div>
                    @endif
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="rollno">Roll No</label>
                        <input type="text" name="rollno" id="rollno" class="form-control" required >
                    </div>
                    <div class="col-md-12 card-title">
                        <hr>
                        General Info
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gender">gender</label>
                        <select name="gender" id="gender" class="form-control">
                            <script>
                                for (let index = 0; index < gender.length; index++) {
                                    const g = gender[index];
                                    document.write("<option value='"+index+"'>"+g+"</option>")
                                }
                            </script>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="dob">Date of Birth</label>
                        @include('partials.date-picker', ['id' => 'dob', 'name' => 'dob', 'value' => old('dob', '')])
                    </div>
                    </div>
                    </div>
                    <div class="form-step" data-step="2" style="display:none">
                    <div class="row">
                    <div class="col-md-12 card-title">Student &amp; Family Details</div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="iq">IQ</label>
                        <input  type="number" name="iq" id="iq" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="aadhar_no">{{ config('app.citizen') }}</label>
                        <input  type="text" name="aadhar_no" id="aadhar_no" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="religion_id"> Religion</label>
                        <select name="religion_id" id="religion_id" class="form-control">
                            <script>
                                document.write(getOptions(data.religions));
                            </script>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <script>
                                document.write(getOptions(data.categories));
    
                            </script>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="caste_id">Caste</label>
                        <select name="caste_id" id="caste_id" class="form-control">
                            <script>
                                document.write(getOptions(data.castes));
    
                            </script>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="house_id">House</label>
                        <select name="house_id" id="house_id" class="form-control">
                            <option value="">-- Select House --</option>
                            @foreach ($houses ?? [] as $h)
                                <option value="{{ $h->id }}">{{ $h->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="photo">Student Photo</label>
                        <input type="file" name="photo" id="photo" accept="image/*" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            Address
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="country"><input type="checkbox" value="1" class="no_change" data-id="country" > Country</label>
                        <input list="data-country" type="text" name="country" id="country" class="form-control">
                    </div>
                    
                    
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="state"><input type="checkbox" value="1" class="no_change" data-id="state" > State</label>
                        <input list="data-state" type="text" name="state" id="state" class="form-control">
                    </div>
    
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="district"><input type="checkbox" value="1" class="no_change" data-id="district" > District</label>
                        <input list="data-district" type="text" name="district" id="district" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="tehsil"><input type="checkbox" value="1" class="no_change" data-id="tehsil" > {{ config('app.municipality') }}</label>
                        <input list="data-tehsil" type="text" name="tehsil" id="tehsil" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="block">Block</label>
                        <input type="text" name="block" id="block" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="pin"><input type="checkbox" value="1" class="no_change" data-id="pin" > Pin</label>
                        <input list="data-pin" type="text" name="pin" id="pin" class="form-control">
                    </div>
                   
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            Parent Info
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_name">Father's Name</label>
                        <input  type="text" name="father_name" id="father_name" class="form-control" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_aadhar_no">Father's {{ config('app.citizen') }}</label>
                        <input  type="text" name="father_aadhar_no" id="father_aadhar_no" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_email">Father's Email</label>
                        <input  type="email" name="father_email" id="father_email" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_phone">Father's phone</label>
                        <input  type="text" name="father_phone" id="father_phone" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_occupation">Father's Occupation</label>
                        <input  type="text" name="father_occupation" id="father_occupation" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_pan">Father's Pan</label>
                        <input  type="text" name="father_pan" id="father_pan" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="father_education">Father's Education</label>
                        <input  type="text" name="father_education" id="father_education" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_name">Mother's Name</label>
                        <input  type="text" name="mother_name" id="mother_name" class="form-control" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_aadhar_no">Mother's {{ config('app.citizen') }}</label>
                        <input  type="text" name="mother_aadhar_no" id="mother_aadhar_no" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_email">Mother's Email</label>
                        <input  type="email" name="mother_email" id="mother_email" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_phone">Mother's phone</label>
                        <input  type="text" name="mother_phone" id="mother_phone" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_occupation">Mother's Occupation</label>
                        <input  type="text" name="mother_occupation" id="mother_occupation" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_pan">Mother's Pan</label>
                        <input  type="text" name="mother_pan" id="mother_pan" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="mother_education">Mother's Education</label>
                        <input  type="text" name="mother_education" id="mother_education" class="form-control">
                    </div>
                    
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="parent_income">Parent's Income</label>
                        <input  type="number" name="parent_income" id="parent_income" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            <div class="d-flex justify-content-between">
    
                                <span>
    
                                    Gaurdian Info
                                </span>
                                <span>
                                    <span class="btn btn-sm btn-secondary" onclick="setGaurdian('father');">Same as Father</span>
                                    <span class="btn btn-sm btn-secondary" onclick="setGaurdian('mother');">Same as Mother</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gaurdian_name">Gaurdian's Name</label>
                        <input  type="text" name="gaurdian_name" id="gaurdian_name" class="form-control" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gaurdian_aadhar_no">Gaurdian's {{ config('app.citizen') }}</label>
                        <input  type="text" name="gaurdian_aadhar_no" id="gaurdian_aadhar_no" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gaurdian_email">Gaurdian's Email</label>
                        <input  type="email" name="gaurdian_email" id="gaurdian_email" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gaurdian_phone">Gaurdian's phone</label>
                        <input  type="text" name="gaurdian_phone" id="gaurdian_phone" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gaurdian_occupation">Gaurdian's Occupation</label>
                        <input  type="text" name="gaurdian_occupation" id="gaurdian_occupation" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="gaurdian_relation">Gaurdian's Relation</label>
                        <input  type="text" name="gaurdian_relation" id="gaurdian_relation" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="row ">
                            <div class="col-md-3 ">
                                <div>
                                    <input type="checkbox" value="1" name="bpl" id="bpl" switch data-switch=".bpl"> <strong>Below Poverty Line</strong>
                                </div>
                            </div>
                            <div class="col-md-3 bpl">
                                <label for="bpl_certificate_no">BPL Certificate No</label>
                                <input type="text" class="form-control" name="bpl_certificate_no" id="bpl_certificate_no">
                            </div>
                            <div class="col-md-3 bpl">
                                <label for="bpl_issue_date">BPL Issue Date</label>
                                <input type="date" class="form-control" name="bpl_issue_date" id="bpl_issue_date">
                            </div>
                            <div class="col-md-3 bpl">
                                <label for="bpl_authority">BPL Issued By</label>
                                <input type="text" class="form-control" name="bpl_authority" id="bpl_authority">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                    </div>
                    </div>
                    <div class="form-step" data-step="3" style="display:none">
                    <div class="row">
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            Physical and Health Condition Info
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="height">Height (CM)</label>
                        <input  type="number" name="height" id="height" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="weight">Weight (KG)</label>
                        <input  type="number" name="weight" id="weight" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="row ">
                            <div class="col-md-3 ">
                                <div>
                                    <input type="checkbox" value="1" name="is_handicap" id="is_handicap" switch data-switch=".is_handicap"> <strong>IS Handicap</strong>
                                </div>
                            </div>
                          
                            <div class="col-md-3 is_handicap">
                                <label for="handicap">Handicap</label>
                                <input type="text" class="form-control" name="handicap" id="handicap">
                            </div>
                            <div class="col-md-3 is_handicap">
                                <label for="handicap_per">Handicap Percentage</label>
                                <input type="text" class="form-control" name="handicap_per" id="handicap_per">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="row ">
                            <div class="col-md-3 ">
                                <div>
                                    <input type="checkbox" value="1" name="is_mentally_chalanged" id="is_mentally_chalanged" switch data-switch=".is_mentally_chalanged"> <strong>IS Mentally Chalanged</strong>
                                </div>
                            </div>
                          
                            <div class="col-md-3 is_mentally_chalanged">
                                <label for="mentally_chalanged">Condition</label>
                                <input type="text" class="form-control" name="mentally_chalanged" id="mentally_chalanged">
                            </div>
                            <div class="col-md-3 is_mentally_chalanged">
                                <label for="mentally_chalanged_per">Handicap Percentage</label>
                                <input list="data-handicap" type="text" class="form-control" name="mentally_chalanged_per" id="mentally_chalanged_per">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="row ">
                            <div class="col-md-3 ">
                                <div>
                                    <input type="checkbox" value="1" name="has_genetic_disorder" id="has_genetic_disorder" switch data-switch=".has_genetic_disorder"> <strong>Has Genetic Disorder</strong>
                                </div>
                            </div>
                          
                            <div class="col-md-9 has_genetic_disorder">
                                <label for="genetic_disorder">Gentic Disorder</label>
                                <input list="data-genetic_disorder" type="text" class="form-control" name="genetic_disorder" id="genetic_disorder">
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            Previous School Info
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="prev_school">School Name</label>
                        <input type="text" name="prev_school" id="prev_school" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="prev_school_code">School Code</label>
                        <input type="text" name="prev_school_code" id="prev_school_code" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="prev_school_srn">Prev Student Registration No</label>
                        <input type="text" name="prev_school_srn" id="prev_school_srn" class="form-control">
                    </div>
                    <div class="col-md-9">
                        <label for="prev_school_reason">Leaving Reason</label>
                        <input type="text" name="prev_school_reason" id="prev_school_reason" class="form-control">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="prev_school_leave">Leave Date</label>
                        <input type="date" name="prev_school_leave" id="prev_school_leave" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            Extra
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="prev_achivements">Previous Achivement</label>
                        <textarea name="prev_achivements" id="prev_achivements"  rows="4" class="form-control"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label for="hobbies">Hobbies</label>
                        <textarea name="hobbies" id="hobbies"  rows="4" class="form-control"></textarea>
                    </div>
                    <div class="col-md-12">
                        <div class="card-title">
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>
                                    Documents
                                </span>
                                <span>
                                    <span class="btn btn-secondary btn-sm" onclick="addDocument()">Add</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row" id="documents">
        
                        </div>
                    </div>
        
                    <div class="col-md-12">
                        <hr>
                        <button class="btn btn-primary btn-lg btn-block d-md-inline-block" id="save-student-btn">Save Student</button>
                    </div>
                </div>
                </div>
                <div class="wizard-nav">
                    <button type="button" class="btn btn-outline-secondary" id="wizard-back" style="display:none">← Back</button>
                    <button type="button" class="btn btn-primary" id="wizard-next">Next →</button>
                </div>
            </form>
        </div>
    </div>

@endsection
@section('script')
<script src="{{vasset('admin/plugins/drophify/js/dropify.min.js')}}"></script>
<script>
    state=false;
    var did=0;
    var no_change_data=[];
    $(function () {
        $('#photo').dropify();
        $('#add-student').submit(function (e) {
            e.preventDefault();
            checkEmail(e);
        });
        initSwitch();
        selectSection(1);
    });

    function  addDocument(params) {
            html='<div id="doc-'+did+'" class="col-md-4  mb-3"><div class="shadow p-2"><input type="hidden" name="docs[]" value="'+did+'"/>'+
                '<div><input type="file" accept="image/*" id="doc_image_'+did+'" name="doc_image_'+did+'" required/></div>'+
                '<div class="mt-2"><label class="w-100 d-block d-flex justify-content-between align-items-center">'+
                '<span>Document Name</span>'+
                '<span class="btn btn-danger btn-sm" onclick="removeDoc('+did+')"> Remove</span>'+
                '</label><input class="form-control" type="text" id="doc_name_'+did+'" name="doc_name_'+did+'" required /></div>'+
                '</div></div>';
            $('#documents').append(html);
            $("#doc_image_"+did).dropify();
            did+=1;
    }   

    function selectSection(ele){
        $('#section_id').html(getOptions(anotherSelect(data.sections,$('#level_id').val(),1),2));
    }
    function  checkEmail(e) {
        // e.preventDefault();
        if(!state){
            $('#add-student').block();
            axios.post('{{route('admin.email')}}',{'_token':$('input[name="_token"]').val(),'email':$('#email').val()})
            .then((res)=>{
                state=res.data.status<=0;
                // $('#add-student').unblock();
                if(state){
                    // $('#add-student').submit();
                    fd=new FormData(document.getElementById('add-student'));
                    axios.post('{{route('admin.student.add')}}',fd)
                    .then((res)=>{
                        checkDataList();
                        storeNoChange();
                        document.getElementById('add-student').reset();
                        updateNoChange();
                        if (no_change_data['level_id']) {
                            selectSection(1);
                            setTimeout(suggestRollno, 50);
                            if (no_change_data['section_id']) {
                                $('#section_id').val(no_change_data['section_id'][0]);
                            }
                        }
                        $('#documents').html('');
                        $('#add-student').unblock();
                        toastr.success("Student Added Successfully");
                        state=false;
                        if($('#no').length>0){
                            $('#no').focus();
                        }else{
                            $('#name').focus();
                        }

                    })
                    .catch((err)=>{
                        $('#add-student').unblock();
                        toastr.error("Cannot Add Student,"+err.response.data.message);
                        state=false;

                    });
                }else{
                    $('#add-student').unblock();
                    alert('Email Already In Use Please Use Another Email.');
                    state=false;
                }
            }).catch((err)=>{
                $('#add-student').unblock();
                toastr.error('Could not verify email. Please try again.');
                state=false;
            });
        }
    }

    
    function setGaurdian(type) {
        ( ['name','aadhar_no','phone','email','occupation']).forEach(element => {
            $('#gaurdian_'+element).val($('#'+type+"_"+element).val());
        });
    }

    function storeNoChange(params) {
        no_change_data=[];
    
        $('input.no_change').each( function (i  , ele) { 
            if(ele.checked){
                no_change_data[ele.dataset.id]=[$('#'+ele.dataset.id).val(),1];
            }
        });

        $('span.no_change').each( function (i  , ele) { 
            no_change_data[ele.dataset.id]=[$('#'+ele.dataset.id).val(),2];
            
        });
        console.log(no_change_data);
    }

    function updateNoChange(params) {
        for (const key in no_change_data) {
            if (Object.hasOwnProperty.call(no_change_data, key)) {
                const d = no_change_data[key];
                if(d[1]==1){

                    console.log("input[data-id='"+key+"']");
                    $("input[data-id='"+key+"']")[0].checked=true;
                }
                $('#'+key).val(d[0]);

            }
        }
    }
    function checkDataList(){
        $('input[list]').each( function (i  , ele) { 

            const d=ele.value;
            if(d!=""){
                const list= $(ele).attr('list');
                let obj = $('#'+list).find("option[value='" +d + "']");
                    if(!(obj != null && obj.length > 0)){
                        $('#'+list).append('<option value="'+d+'">'+d+'</option>');
                    }
            }
        });
    }

    function removeDoc(id){
        $('#doc-'+id).remove();
    }

    // --- Quick-add wizard (3 steps) ---
    const nextRollnos = {!! json_encode($nextRollnos ?? []) !!};
    let wizardStep = 1;
    let lastSuggestedRoll = '';
    function suggestRollno() {
        const key = $('#academic_year_id').val() + ':' + $('#level_id').val() + ':' + ($('#section_id').val() || '');
        const suggested = nextRollnos[key] || '';
        const rollInput = $('#rollno');
        if (suggested && (!rollInput.val() || rollInput.val() === lastSuggestedRoll)) {
            rollInput.val(suggested);
            lastSuggestedRoll = suggested;
        }
    }
    function wizardValidate(step) {
        let valid = true;
        $('.form-step[data-step="' + step + '"] [required]').each(function () {
            if (!this.value) { valid = false; if (this.reportValidity) this.reportValidity(); return false; }
        });
        return valid;
    }
    function showStep(n) {
        wizardStep = Math.min(3, Math.max(1, n));
        $('.form-step').each(function () {
            $(this).toggle($(this).data('step') === wizardStep);
        });
        $('.wizard-tab').each(function () {
            const active = +$(this).data('goto') === wizardStep;
            $(this).toggleClass('btn-primary', active).toggleClass('btn-outline-primary', !active);
        });
        $('#wizard-back').toggle(wizardStep > 1);
        $('#wizard-next').toggle(wizardStep < 3);
        $('#save-student-btn').closest('.col-md-12').toggle(wizardStep === 3);
        const first = $('.form-step[data-step="' + wizardStep + '"] input:not([type=hidden]), .form-step[data-step="' + wizardStep + '"] select').first();
        if (first.length) first.focus();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    $(function () {
        $('#wizard-next').on('click', function () { if (wizardValidate(wizardStep)) showStep(wizardStep + 1); });
        $('#wizard-back').on('click', function () { showStep(wizardStep - 1); });
        $('.wizard-tab').on('click', function () {
            const target = +$(this).data('goto');
            if (target < wizardStep || wizardValidate(wizardStep)) showStep(target);
        });
        $('#add-student').on('keydown', function (e) {
            if (e.key === 'Enter' && wizardStep < 3 && !['TEXTAREA', 'BUTTON'].includes(e.target.tagName)) {
                e.preventDefault();
                if (wizardValidate(wizardStep)) showStep(wizardStep + 1);
            }
        });
        $('#academic_year_id, #level_id, #section_id').on('change', function () { setTimeout(suggestRollno, 50); });
        showStep(1);
        suggestRollno();
    });
</script>
@endsection
