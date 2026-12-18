@extends('theme2.app')
@section('content')
    <link rel="stylesheet" href="{{ vasset('admin/plugins/drophify/css/dropify.min.css') }}">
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
    <script src="{{ vasset('admin/js/start.js') }}"></script>
    <script>
        _data = {!! json_encode($data, true) !!};
        data = getData(_data);

        gender = {!! json_encode(\App\Data::data['gender']) !!};;
    </script>
    <div class="container">
        <form id="info" action="{{ route('student.info') }}">
            @csrf
            <div class="row mx-0 my-5">
                
                <div class="col-md-3 ">
                    <div id="preview-image" class="text-center" style="background: grey;"></div>
                    <label for="photo" class="btn btn-primary w-100" style="border-radius: 0px;"> 
                        <span id="choose-image">
                            Choose Image
                        </span>
                        <input  onchange="imageUploaded(this)" type="file" accept="image/*" id="photo" class="d-none">
                    </label>

                </div>
               
                <div class="col-12 d-md-block d-none">
                    <hr>
                </div>
                <div class="col-md-3">
                    <label for="email">Email</label>
                    <input required type="email" name="email" id="email" value="{{ $email }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label  for="token">Token</label>
                    <input required type="text" name="token" id="token" value="{{ $token }}" class="form-control">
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
                    <label for="block">Address</label>
                    <input type="text" name="block" id="block" class="form-control" required>
                </div>
                <div class="col-md-12 mt-2">  
                    <button onclick="return confirm('Do You Want To Upload Your Info');" id="submit" class="btn btn-primary">Upload Info</button>
                </div>
            </div>
        </form>
    </div>
    <div id="image-modal" class="p-2" style="text-align:center; position: fixed;top:0px;left:0px;right:0px;bottom:0px;z-index: 113;background:white;">
        <div id="image-holder" class="mb-2 d-inline-block" style="width:250px;">
            <img id="image" class="w-100" alt="">
        </div>
        <div class="p-2 shadow" class="text-md-end text-center" style=" position: sticky;left:0px;right:0px;bottom:0px;z-index: 114;background:white;">
            <button class="btn btn-primary" onclick="selectImage()">Select</button>
            <button class="btn btn-danger" onclick="$('#image-modal').hide();">Cancel</button>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ vasset('admin/plugins/drophify/js/dropify.min.js') }}"></script>
    <script src="{{ vasset('admin/js/axios.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/2.0.0-alpha.2/cropper.min.js"
        integrity="sha512-IlZV3863HqEgMeFLVllRjbNOoh8uVj0kgx0aYxgt4rdBABTZCl/h5MfshHD9BrnVs6Rs9yNN7kUQpzhcLkNmHw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        var cropper;
        var blob;
        $(document).ready(function() {
            $('#image-modal').hide();
            selectSection(1);
            // $('#photo').dropify();
            $('#info').submit(function(e) {
                e.preventDefault();
                if(cropper==undefined){
                    alert('Please Select A Image');
                    return;
                }
                let data=new FormData(this);
                data.append('photo',blob);
                axios.post(this.action,data )
                .then((res) => {
                    if(res.data.status){
                        alert('Your Information Has Been Uploaded Sucessfully');
                        window.location.replace('/student/@'+$('#email').val());
                    }else{
                        html='';
                        res.data.errors.forEach(error => {
                            html+='► '+error+'\n';
                        });
                        alert(html);
                    }

                })
                .catch((err) => {

                });
               
               
        
            });
        });

        function selectImage() {
            let canvas = cropper.getCroppedCanvas({
                    width:250,
                    height: 250,
                });
            canvas.toBlob(function (_blob) {

                const img=canvas.toDataURL('image/jpeg');
                $('#preview-image').html('<img src="'+img+'" >');
                blob=_blob;
                $('#image-modal').hide();

            });
        }

        function imageUploaded(ele) {
            if (ele.files.length > 0) {
                const r = new FileReader();
                r.onload = function(e) {
                    console.log(e,cropper);
                    try {
                        if (cropper != undefined) {
                            cropper.replace(e.target.result);
                            $('#image-modal').show();

                        } else {

                                $('#image-modal').show();
                                $('#image').attr('src', e.target.result);
                                $('#image-holder').removeClass('d-none')
                                cropper = new Cropper($('#image')[0], {
                                    aspectRatio: 1,
                                    crop(event) {

                                    },
                                });
                                $('#choose-image').text('Click To Change Image');
                        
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
