@php
$skip_permission=['number_purchase','sender_id_request','manage_sender_id','sender_id_list','staff_list','staff_create','staff_edit','staff_delete','staff_manage','staff_login_as'];
$counter = 0;
@endphp

<div class="float-right">
    <button type="button" class="btn btn-md btn-primary float-left" id="add_new_role">{{ trans('Add New Role') }}
    </button>
</div>
<div class="pt-4">
    <div class="col-xl-12">
        <div>Permission Name</div>
        <hr>
        <form action="{{ route('customer.settings.role.update') }}" method="post">
            @csrf
            @method('put')
            @foreach ($roles as $role)
                @if ($role->name != 'agency_admin')
                    @if (auth()->user())
                        <div class="row mb-2" id="show_role_{{ $role->name }}">
                            <div class="col-lg-2">
                                <label>{{ $role->name }} <span class="float-right ml-3"><a href="#"><i
                                                data-role="{{ $role->name }}"
                                                class="fa fa-trash text-danger"></i></a></span></label>
                            </div>
                            <div class="col-lg-10">
                                <div class="row">
                                    <input type="hidden" value="{{ $role->name }}" name="role_name[]">
                                    @php
                                        $pre_role = \Spatie\Permission\Models\Role::where('name', $role->name)
                                            ->where('admin_id', auth()->user()->id)
                                            ->first();
                                        $rolePermissions = $pre_role->getAllPermissions()->pluck('name')->toArray();
                                    @endphp
                                    @foreach (get_customer_staff_permission() as $key => $permission)
                                        @if (!in_array($permission, $skip_permission))
                                            @php $counter++; @endphp
                                            <div class="col-sm-4 display">
                                                <div class="form-group clearfix">
                                                    <div class="icheck-success">
                                                        <input name="permission[{{ $role->id }}][]"
                                                            value="{{ $permission }}"
                                                            {{ in_array($permission, $rolePermissions) ? 'checked' : '' }}
                                                            type="checkbox"
                                                            id="checkboxSuccess_{{ $permission }}_{{ $role->name }}">
                                                        <label
                                                            for="checkboxSuccess_{{ $permission }}_{{ $role->name }}"
                                                            class="text-muted d-inline ml-2">
                                                            {{ ucfirst(str_replace('_', ' ', $permission)) }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            @endforeach

            @if (isset($counter) && $counter > 0)
                <div class="text-right mt-2">
                    <button type="submit" class="btn btn-primary">{{ trans('Submit') }}</button>
                </div>
            @endif
        </form>


    </div>
</div>


    <div class="modal fade" id="add_role_new_modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{route('customer.settings.role.create')}}" method="post">
                    @csrf
                    @method('put')
                    <div class="modal-header">
                        <h4 class="modal-title">Role Permission</h4>
                        <button type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">


                                <div class="form-group">
                                    <label for="">{{trans('Role Name')}}</label>
                                    <input type="text" name="role_name"
                                           class="form-control">
                                </div>
                            </div>
                            @foreach($permissions->whereIn('name',get_customer_staff_permission()) as $permission)
                                @if(in_array($permission->name, get_customer_staff_permission()))
                                    @if(!in_array($permission->name, $skip_permission))
                                        <div class="col-sm-4" style="text-wrap: inherit">
                                    <div class="form-group clearfix display">
                                        <div class="icheck-success">
                                            <input type="checkbox"
                                                   id="checkboxSuccess_{{$permission->name}}"
                                                   value="{{$permission->name}}"
                                                   name="permission[]">
                                            <label class="text-muted d-inline"
                                                   for="checkboxSuccess_{{$permission->name}}">
                                                {{ucfirst(str_replace('_',' ',$permission->name))}}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                    @endif
                                @endif
                            @endforeach

                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default"
                                data-dismiss="modal">
                            {{trans('Close')}}
                        </button>
                        <button type="submit"
                                class="btn btn-primary">{{trans('Submit')}}</button>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
