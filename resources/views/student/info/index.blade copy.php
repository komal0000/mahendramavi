@extends('theme1.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('admin/plugins/drophify/css/dropify.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.min.css"
        integrity="sha512-6QxSiaKfNSQmmqwqpTNyhHErr+Bbm8u8HHSiinMEz0uimy9nu7lc/2NaXJiUJj2y4BApd5vgDjSHyLzC8nP6Ng=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .dropify-wrapper .dropify-message p {
            font-size: 14px;
        }

        label {
            font-weight: 600;
        }

        .row>div {
            padding-bottom: 10px;
        }

    </style>
    <script src="{{ asset('admin/js/start.js') }}"></script>
    <script>
        _data = {!! json_encode($data, true) !!};
        data = getData(_data);

        gender = {!! json_encode(\App\Data::data['gender']) !!};;
    </script>
    <div class="container">
        <form id="info" action="{{ route('student.info') }}">
            @csrf
            <div class="row mx-0 my-5">
                
                <div class="col-md-3">
                    <div id="image-holder" class="d-none mb-2">
                        <img id="image" class="w-100" src="image/banner.png">
                    </div>
                    <label for="photo" class="btn btn-primary w-100"> 
                        Choose Image
                        <input  onchange="imageUploaded(this)" type="file" accept="image/*" id="photo" class="d-none">
                    </label>

                </div>
                <div class="col-md-9">
                    <ul id="error-holder">

                    </ul>
                </div>
                <div class="col-12">
                    <hr>
                </div>
                <div class="col-md-3">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ $email }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="token">Token</label>
                    <input type="text" name="token" id="token" value="{{ $token }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="name">Name</label>
                    <input type="text" value="{{ $name }}" name="name" id="name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" required>
                </div>
                <div class="col-md-3">

                    <label for="level_id">{{ config('app.iscollage') ? 'Program' : 'Level' }}</label>
                    <select required name="level_id" id="level_id" class="form-control" onchange="selectSection(this);">
                        <script>
                            document.write(getOptions(data.levels));
                        </script>
                    </select>
                </div>
                <div class="col-md-3">

                    <label for="section_id">{{ config('app.iscollage') ? 'Semesters' : 'Sections' }}</label>
                    <select required name="section_id" id="section_id" class="form-control">

                    </select>
                </div>
                <div class="col-md-3">
                    <label for="intake">Intake Year</label>
                    <select type="text" name="intake" id="intake" class="form-control">
                        <script>
                            var last = (new Date().getFullYear());
                            for (let index = last; index > 1993; index--) {
                                document.write('<option value="' + index + '">' + index + '</option>')
                            }
                        </script>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="regno">Registration No</label>
                    <input type="text" name="regno" id="regno" class="form-control">
                </div>


                <div class="col-md-3">
                    <label for="gender">gender</label>
                    <select required name="gender" id="gender" class="form-control">

                        <option value="1">Male</option>
                        <option value="2">Female</option>
                        <option value="3">Other</option>

                    </select>
                </div>

                <div class="col-md-3">
                    <label for="aadhar_no">{{ config('app.citizen') }}</label>
                    <input type="text" name="aadhar_no" id="aadhar_no" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="block">Block / Street Address</label>
                    <input type="text" name="block" id="block" class="form-control" required>
                </div>
                {{-- <div class="col-md-3">
                    <label for="religion_id"> Religion</label>
                    <select name="religion_id" id="religion_id" class="form-control">
                        <script>
                            document.write(getOptions(data.religions));
                        </script>
                    </select>
                </div> --}}
                {{-- <div class="col-md-3">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" class="form-control">
                        <script>
                            document.write(getOptions(data.categories));
                        </script>
                    </select>
                </div> --}}
                {{-- <div class="col-md-12">
                    <hr>
                    <h4 class="fw-bolder">
                        Address
                    </h4>
                    <hr>
                </div>
                <div class="col-md-3">
                    <label for="country">
                        Country</label>
                    <input list="data-country" value="Nepal" type="text" name="country" id="country" class="form-control">
                </div>


                <div class="col-md-3">
                    <label for="state">
                        State</label>
                    <input list="data-state" type="text" name="state" id="state" class="form-control">
                </div>

                <div class="col-md-3">
                    <label for="district">
                        District</label>
                    <input list="data-district" type="text" name="district" id="district" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="tehsil">
                        {{ config('app.localbody') }}</label>
                    <input list="data-tehsil" type="text" name="tehsil" id="tehsil" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="block">Block / Street Address</label>
                    <input type="text" name="block" id="block" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="pin"> Pin</label>
                    <input list="data-pin" type="text" name="pin" id="pin" class="form-control">
                </div> --}}

                {{-- <div class="col-md-12">
                    <hr>  
                    <h4 class="fw-bolder">
                        Parent Info
                    </h4>
                    <hr>
                </div>
                <div class="col-md-3">
                    <label for="father_name">Father's Name</label>
                    <input type="text" name="father_name" id="father_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="father_aadhar_no">Father's {{config('app.citizen')}}</label>
                    <input type="text" name="father_aadhar_no" id="father_aadhar_no" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="father_email">Father's Email</label>
                    <input type="email" name="father_email" id="father_email" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="father_phone">Father's phone</label>
                    <input type="text" name="father_phone" id="father_phone" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="father_occupation">Father's Occupation</label>
                    <input type="text" name="father_occupation" id="father_occupation" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="father_pan">Father's Pan</label>
                    <input type="text" name="father_pan" id="father_pan" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="father_education">Father's Education</label>
                    <input type="text" name="father_education" id="father_education" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="mother_name">Mother's Name</label>
                    <input type="text" name="mother_name" id="mother_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="mother_aadhar_no">Mother's {{config('app.citizen')}}</label>
                    <input type="text" name="mother_aadhar_no" id="mother_aadhar_no" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="mother_email">Mother's Email</label>
                    <input type="email" name="mother_email" id="mother_email" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="mother_phone">Mother's phone</label>
                    <input type="text" name="mother_phone" id="mother_phone" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="mother_occupation">Mother's Occupation</label>
                    <input type="text" name="mother_occupation" id="mother_occupation" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="mother_pan">Mother's Pan</label>
                    <input type="text" name="mother_pan" id="mother_pan" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="mother_education">Mother's Education</label>
                    <input type="text" name="mother_education" id="mother_education" class="form-control">
                </div>
        
                <div class="col-md-3">
                    <label for="parent_income">Parent's Income</label>
                    <input type="number" name="parent_income" id="parent_income" class="form-control">
                </div>
                <div class="col-md-12">
                    <hr>  
                    <h4 class="fw-bolder">
                    
                        Gaurdian Info
                    </h4>
                    <hr>
                    
                </div>
                <div class="col-md-3">
                    <label for="gaurdian_name">Gaurdian's Name</label>
                    <input type="text" name="gaurdian_name" id="gaurdian_name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label for="gaurdian_aadhar_no">Gaurdian's {{config('app.citizen')}}</label>
                    <input type="text" name="gaurdian_aadhar_no" id="gaurdian_aadhar_no" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="gaurdian_email">Gaurdian's Email</label>
                    <input type="email" name="gaurdian_email" id="gaurdian_email" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="gaurdian_phone">Gaurdian's phone</label>
                    <input type="text" name="gaurdian_phone" id="gaurdian_phone" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="gaurdian_occupation">Gaurdian's Occupation</label>
                    <input type="text" name="gaurdian_occupation" id="gaurdian_occupation" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="gaurdian_relation">Gaurdian's Relation</label>
                    <input type="text" name="gaurdian_relation" id="gaurdian_relation" class="form-control">
                </div> --}}


                <div class="col-md-12 mt-2">
                    
                    <button class="btn btn-primary">Upload Info</button>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('script')
    <script src="{{ asset('admin/plugins/drophify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('admin/js/axios.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.min.js"
        integrity="sha512-IlZV3863HqEgMeFLVllRjbNOoh8uVj0kgx0aYxgt4rdBABTZCl/h5MfshHD9BrnVs6Rs9yNN7kUQpzhcLkNmHw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        var cropper;
        $(document).ready(function() {
            selectSection(1);
            // $('#photo').dropify();
            $('#info').submit(function(e) {
                e.preventDefault();
                const ele=this;
                let data=new FormData(this);
                canvas = cropper.getCroppedCanvas({
                    width:250,
                    height: 250,
                });
                canvas.toBlob(function (blob) {
                    console.log(blob);
                    data.append('photo',blob);
                    axios.post(ele.action,data )
                        .then((res) => {
                            if(res.data.status){
                                
                            }else{
                                html='';
                                res.data.errors.forEach(error => {
                                    html+='<li>'+error+'</li>'
                                });
                                $('#error-holder').html(html);
                                location.hash="#error-holder";
                            }

                        })
                        .catch((err) => {

                        });
                });
        
            });
        });

        function imageUploaded(ele) {
            if (ele.files.length > 0) {
                const r = new FileReader();
                r.onload = function(e) {
                    console.log(e,cropper);
                    try {
                        if (cropper != undefined) {
                            cropper.replace(e.target.result);
                        } else {


                                $('#image').attr('src', e.target.result);
                                $('#image-holder').removeClass('d-none')
                                cropper = new Cropper($('#image')[0], {
                                    aspectRatio: 1,
                                    crop(event) {

                                    },
                                });
                        
                        }
                    } catch (error) {
                        console.error(error);
                    }
                };
                r.readAsDataURL(ele.files[0]);

            }

        }

        function selectSection(ele) {
            $('#section_id').html(getOptions(anotherSelect(data.sections, $('#level_id').val(), 1), 2));

        }
    </script>
@endsection
