@if($btnType == 'view')
    <a href="{{ !empty($class) ? 'javascript:void(0);' : $route  }}" @if (!empty($class)) data-href="{{ $route }}" @endif  class="btn btn-outline-info btn-sm {{ $class }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="@lang('global.view')"> <i class="ri-eye-fill"></i> </a>
@elseif($btnType == 'edit')
    <a href="{{ !empty($class) ? 'javascript:void(0);' : $route  }}"  @if (!empty($class)) data-href="{{ $route }}" @endif class="btn btn-outline-success btn-sm {{ $class }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="@lang('global.edit')"> <i class="ri-edit-2-line"></i> </a>

@elseif($btnType == 'delete')
    <a href="javascript:void(0);" data-href="{{ $route }}" class="btn btn-outline-danger btn-sm {{ $class }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="@lang('global.delete')"><i class="ri-delete-bin-line"></i></a>

@elseif($btnType == 'change_password')
    <a href="javascript:void(0);" data-href="{{ $route }}" class="btn btn-outline-light btn-sm {{ $class }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="@lang('global.change_password')" > <i class="fa fa-key"></i></a>

@elseif($btnType == 'view_members')
    <a href="{{ $route }}" class="btn btn-outline-primary btn-sm {{ $class }}" data-bs-toggle="tooltip"  data-bs-placement="top" data-bs-title="{{ $title ?? 'View Members' }}"> 
        <i class="ri-group-line"></i> 
    </a>
@endif




