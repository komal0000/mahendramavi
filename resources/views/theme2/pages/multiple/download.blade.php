@extends('theme2.app')
@section('style')
    <style>
        /* //TODO add to style */
        .type {
            min-height: 100vh;
        }

        .type-selector {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
        }

        .type-selector:hover,
        .type-selector.active {
            background: #0e7c66;
            color: white;
            border-top: 1px solid white;
        }

        .type-selector.active.child {}

        .download {
            display: flex;
            border: 1px solid #f1f1f1;
            border-collapse: collapse;
            display: none;
        }
        .download.active{
          display: flex;
        }

        .download>span {
            width: calc(100% - 120px);
            padding: 10px 20px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;

            font-weight: 600;

        }

        .download>a {
            width: 120px;
            background: #ff9a1f;
            color: white !important;
            font-weight: 600;
            padding: 10px 20px;
            text-decoration: none;
            font-size: .9rem;
        }

        @media (max-width:425px){
          .type{
            position: fixed;
            bottom:0px;
            left: 0px;
            right: 0px;
            height: 0px;
            min-height: auto;
            overflow: hidden;
          }

          .download.active{
            display: block;
          }
          .download>span{
            display: block;
            padding: 10px;
            font-size: 0.9rem;

          }
          .download>a{
            display:inline-block;
            padding: 5px 10px;
            width:auto;
            margin:0px 10px 10px 10px;
            font-size: 0.9rem;

          }
        }

    </style>
@endsection
@section('content')
    <div id="single-page">
        <div class="jumbo-holder">
            <div class="jumbo">
                <a class="link" href="/">Home</a>
                <span class="link">Downloads</span>
            </div>
        </div>
        <div class="content">
            <div class="container">
                <div class="t2-head">
                    <span class="t2-eyebrow"><i class="fas fa-book-open"></i> Downloads</span>
                    <div class="title">Download <span class="t2-acc">Forms & Documents</span></div>
                    <span class="divider"></span>
                </div>
                <div class="row">
                    {{-- <div class="col-md-4">
                        <div class="type shadow">
                            <div class="type-selector active" data-type="0">All</div>
                            @foreach ($types as $type)
                                @if ($type->childs->count() > 0)
                                    <div class="type-selector" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#child-{{ $type->id }}" data-type="{{ $type->id }}"
                                        data-child="{{ $type->childs->pluck('id') }}">
                                        <span>
                                            {{ $type->name }}
                                        </span>
                                        <i class="fas fa-caret-right"></i>
                                    </div>
                                    <div class="shadow collapse ms-3" id="child-{{ $type->id }}">

                                        @foreach ($type->childs as $child)
                                            <div class="type-selector child" data-parent="{{ $type->id }}"
                                                data-type="{{ $child->id }}">{{ $child->name }}</div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="type-selector" data-type="{{ $type->id }}">{{ $type->name }}</div>
                                @endif
                            @endforeach
                        </div>

                    </div> --}}
                    <div class="col-md-12">
                        <div class="data shadow ">
                            <div class="search py-3">
                                <div class="row m-0">
                                    <div class="col-md-5 mb-2">
                                        <input oninput="search()" type="search" autocomplete="off" id="keyword" class="form-control" placeholder="search Download Title">
                                    </div>
                                    <div class="col-md-5 mb-2">
                                        <select onchange="search()" name="type" id="type" class="form-control">
                                            <option value="0">-- Select One Download Type -- </option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-primary w-100">
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="downloads">

                            </div>

                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <span class="d-none" id="download-template">

        <div id='download-xxx_id' class="download active type-0 type-xxx_type">
            <span class="name">
                xxx_name
            </span>
            <a target="_blank" download="download" href="xxx_link">
                Download
            </a>
        </div>
    </span>
@endsection
@section('script')
    <script src="{{vasset('theme2/js/start.js')}}"></script>

    <script>
        var types = [0];
        const base='{{asset('')}}';
        const _types={!! json_encode($types) !!};
        const _downloads={!! json_encode($downloads) !!};
        const _template=$('#download-template').html();
        $('#download-template').remove();
        var types=[];

        $(function() {
            let html='';
            _types.forEach(t => {
                types['type_'+t.id]=t.name;
                html+="<option value='"+t.id+"'>"+t.name+"</option>"
                t.childs.forEach(child => {
                    types['type_'+child.id]=t.name +" > "+child.name;
                    html+="<option value='"+child.id+"'>"+t.name +" > "+child.name+"</option>"

                    
                });
            });
            $('#type').append(html);       

            renderDownload(_downloads);
        });

        function renderDownload(d){
            html='';
            i=0;
            d.forEach(download => {
                html+=strReplaceAll(_template,['xxx_id','xxx_type','xxx_name','xxx_link'],[i++,download.download_type_id,download.title,base+download.file]);
                
            });       
            $('#downloads').html(html);
        }
        function search() {
            const $keyword=$('#keyword').val().toLowerCase();
            if($keyword==undefined){
                $keyword='';
            }
            const $type=$('#type').val();
            let d;
            if( $type!=0 ){
                
                d=_downloads.filter((o)=> {
                        return o.download_type_id==$type && o.title.toLowerCase().includes($keyword);
                });
               
            }else{
                d=_downloads.filter((o)=> {
                        return  o.title.toLowerCase().includes($keyword);
                });
            }
            console.log($keyword,$type,d,$('#search')[0]);
            renderDownload(d);
        
        }
    </script>
@endsection
