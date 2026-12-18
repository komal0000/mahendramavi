@extends('theme2.app')
@section('content')
<div class="container my-5">
    <div class="bg-white shadow">
         <div class="card-body">
             <h6 class="text-center text-md-start">
                 Your uploaded information are as below
             </h6>
             <hr>
             <div class="row">

                 <div class="col-md-4">
                     <img src="{{asset($student->photo)}}" alt="">
                 </div>
                <div class="col-md-8">
                    <div class="row">

                        <div class="col-md-4 ">
                            <strong class="text-blue">
                                Name
                            </strong>
                            <p class="text-grey">
                                {{$student->name}}
                            </p>
                        </div>
                        <div class="col-md-4 ">
                           <strong class="text-blue">
                               Email
                           </strong>
                           <p class="text-grey">
                               {{$student->email}}
                           </p>
                       </div>
                       <div class="col-md-4 ">
                           <strong class="text-blue">
                               Phone No
                           </strong>
                           <p class="text-grey">
                               {{$student->phone}}
                           </p>
                       </div>
                       <div class="col-md-4 ">
                           <strong class="text-blue">
                               Program
                           </strong>
                           <p class="text-grey">
                               {{$student->level}}
                           </p>
                       </div>
                       <div class="col-md-4 ">
                           <strong class="text-blue">
                               Semester
                           </strong>
                           <p class="text-grey">
                               {{$student->section}}
                           </p>
                       </div>
                       <div class="col-md-4 ">
                            <strong class="text-blue">
                                Intake
                            </strong>
                            <p class="text-grey">
                                {{$student->intake}}
                            </p>
                        </div>
                        <div class="col-md-4 ">
                            <strong class="text-blue">
                                Registration No
                            </strong>
                            <p class="text-grey">
                                {{$student->regno}}
                            </p>
                        </div>
                        <div class="col-md-4 ">
                            <strong class="text-blue">
                                Gender
                            </strong>
                            <p class="text-grey">
                                {{['','Male','Female','Other'][$student->gender]}}
                            </p>
                        </div>
                        
                        <div class="col-md-4 ">
                            <strong class="text-blue">
                                Address
                            </strong>
                            <p class="text-grey">
                                {{$student->block}}
                            </p>
                        </div>
                        <div class="col-md-4 ">
                            <strong class="text-blue">
                                Barcode
                            </strong>
                            <p class="text-grey">
                                <svg style="border:1px solid black;" id="barcode"></svg>
                            </p>
                        </div>
                        <h6 class="col-12 text-center text-md-start">
                            <hr>
                            Please contact adminstration for any further queries and complications.
                        </h6>
                    </div>
                    
                </div>

             </div>
         </div>
    </div>
</div>
@endsection
@section('script')
   <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        $(document).ready(function () {
            JsBarcode("#barcode", "{{$student->intake}}.{{$student->id}}",{
                displayValue: false,
                height: 20,
                lineColor:"#243E63"

            });

        });
    </script>
@endsection
