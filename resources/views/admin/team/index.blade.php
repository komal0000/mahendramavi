@extends('admin.layout.app')
@section('css')
<link href="{{vasset('admin/plugins/DataTables/datatables.min.css')}}" rel="stylesheet">   

@endsection
@section('page-option')
<a class="btn btn-primary" href="{{route('admin.team.add',['type'=>$type->id])}}">
   Add New Member
</a>
@endsection
@section('s-title')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.team.type.index') }}">Teams</a>
    </li>
    <li class="breadcrumb-item">
        {{$type->name}}
    </li>
    
    
@endsection
@section('content')

<div class="card shadow">
    <div class="card-body">
        <table id="datatable" class="table">
            <thead>
                <tr>
                    <th>REF ID</th>
                    <th>Photo</th>
                    <th>
                        Name
                    </th>
                    <th>Designation</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($type->getPeople() as $person)
                    <tr>
                        <td>
                            {{$person->id}}
                        </td>
                        <td>
                            @if ($person->image)
                                <img src="{{asset($person->image)}}" alt="{{$person->name}}" style="width:56px;height:56px;object-fit:cover;border-radius:50%" onerror="this.onerror=null;this.src='{{asset('admin/img/user.svg')}}';">
                            @else
                                <img src="{{asset('admin/img/user.svg')}}" alt="No photo" style="width:56px;height:56px;object-fit:cover;border-radius:50%">
                            @endif
                        </td>
                        <td>
                            {{$person->name}}
                        </td>
                        <td>
                            {{$person->designation ?: '—'}}
                        </td>
                        <td>
                            <a href="{{route('team.single',['id'=>$person->id])}}" target="_blank" rel="noopener" class="btn btn-sm btn-info">
                                <i class="material-icons" style="font-size:16px;vertical-align:middle">visibility</i> Preview
                            </a>
                            <a href="{{route('admin.team.edit',['team'=>$person->id])}}" class="btn btn-sm btn-secondary">
                                Edit
                            </a>
                            <a href="{{route('admin.team.del',['team'=>$person->id])}}" onclick="return prompt('Enter yes To Delete Member')=='yes';" class="btn btn-sm btn-danger">
                                del
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@endsection
@section('script')
<script src="{{vasset('admin/plugins/DataTables/datatables.min.js')}}"></script>
<script>
    var table;
    $(function () {
        table=$('#datatable').DataTable({
            "columnDefs": [
                { "sortable":false,"searchable": false, "targets": [1, 4] }
            ]
        });
    });
</script>
@endsection
