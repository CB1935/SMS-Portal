<div class="form-group">
    <label for="name">@lang('admin.page.name')</label>
    <input value="{{isset($staff)?$staff->name:old('name')}}" type="text" name="name" class="form-control" id="name"
           placeholder="@lang('admin.form.input.name')">
</div>
<div class="form-group">
    <label for="email">@lang('admin.form.email')</label>
    <input value="{{isset($staff)?$staff->email:old('email')}}" type="email" name="email" class="form-control" id="email"
           placeholder="@lang('admin.form.input.email')" autocomplete="off" readonly
           onfocus="remove_readonly(this)">
</div>
<div class="form-group">
    <label for="password">@lang('admin.form.password')</label>
    <input type="password" name="password" class="form-control" id="password"
           placeholder="@lang('admin.form.input.password')">
</div>
<div class="form-group">
    <label for="status">@lang('Role')</label>
    <select class="form-control" name="role_id" id="role">
        @foreach ($roles as $role)
            <option {{isset($staff) && $staff->role_id==$role->id?'selected':(old('role_id')=='normal'?'selected':'')}} value={{$role->id}}>{{$role->name}}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="status">@lang('admin.form.status')</label>
    <select class="form-control" name="status" id="status">
        <option {{isset($staff) && $staff->status=='Active'?'selected':(old('status')=='active'?'selected':'')}} value="active">
            {{trans('admin.active')}}</option>
        <option {{isset($staff) && $staff->status=='Inactive'?'selected':(old('status')=='inactive'?'selected':'')}} value="inactive">
            {{trans('admin.inactive')}}</option>
    </select>
</div>
