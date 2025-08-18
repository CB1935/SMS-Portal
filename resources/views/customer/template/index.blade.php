@extends('layouts.customer')

@section('title',trans('admin.template'))

@section('extra-css')

@endsection

@section('content')
    @php  $template = isset($templateData)?json_decode($templateData->value):''; @endphp
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form method="post" role="form" id="planForm" action="{{route('customer.template.store')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="card mb-3">
                            <div class="card-header">
                                <h4>Contact Info</h4>
                            </div>
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="">Address</label>
                                        <textarea name="address" id="" cols="4" rows="4" class="form-control">{!! isset($contactData->address)?$contactData->address:'' !!}</textarea>
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="">Email</label>
                                        <input type="email" value="{{isset($contactData->email_address)?$contactData->email_address:''}}" class="form-control" name="email_address" placeholder="Enter email address">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="">Phone Number</label>
                                        <input type="number" value="{{isset($contactData->phone_number)?$contactData->phone_number:''}}" class="form-control" name="phone_number" placeholder="Enter phone number">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4>Application</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-lg-12 mb-2">
                                        <label for="">{{trans('admin.form.input.app_name')}}</label>
                                        <input value="{{isset($app_name->value)?$app_name->value:''}}" type="text" name="app_name" class="form-control" placeholder="Enter application name">
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6">
                                        <label for="">{{trans('admin.form.input.recaptcha_site_key')}}</label>
                                        <input type="text" value="{{isset($recaptcha->value) && isset(json_decode($recaptcha->value)->recaptcha_site_key)?json_decode($recaptcha->value)->recaptcha_site_key:''}}" name="recaptcha_site_key" class="form-control"
                                               placeholder="{{trans('admin.form.input.ex_recaptcha_site_key')}}">
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6">
                                        <label for="">{{trans('Recaptcha Secret Key')}}</label>
                                        <input type="text" value="{{isset($recaptcha->value) && isset(json_decode($recaptcha->value)->recaptcha_secret_key)?json_decode($recaptcha->value)->recaptcha_secret_key:''}}" name="recaptcha_secret_key" class="form-control"
                                               placeholder="{{trans('Enter Recaptcha Secret Key')}}">
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6">
                                        <label>{{trans('admin.form.input.favicon')}}</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input name="favicon" type="file" class="custom-file-input" id="profile">
                                                <label class="custom-file-label"
                                                       for="profile">@lang('admin.form.input.choose_file')</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6">
                                        <label>{{trans('admin.form.input.logo')}}</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input name="logo" type="file" class="custom-file-input" id="profile">
                                                <label class="custom-file-label"
                                                       for="profile">@lang('admin.form.input.choose_file')</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_banner')</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.form.title')}}</label>
                                            <input value="{{isset($template->title)?$template->title:''}}" type="text" name="title" class="form-control" id="title"
                                                   placeholder="{{trans('admin.form.title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="profile">@lang('admin.background_image') <span class="text-danger">(@lang('admin.expecting_image_size'): 400px by 343px)</span> </label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="bg_image" type="file" class="custom-file-input" id="profile">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.page.description')</label>
                                            <textarea name="description" id="description" class="form-control"
                                                      placeholder="{{trans('admin.page.description')}}">{{isset($template->description)?$template->description:''}}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_marketing_tool')</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.first_title')}}</label>
                                            <input value="{{isset($template->first_title)?$template->first_title:''}}" type="text" name="first_title" class="form-control" id="first_title"
                                                   placeholder="{{trans('admin.first_title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="profile">@lang('admin.first_img') <span class="text-danger">(@lang('admin.expecting_image_size'): 100px by 100px)</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="first_img" type="file" class="custom-file-input" id="first_img">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.first_description')</label>
                                            <textarea name="first_description" id="first_description" class="form-control"
                                                      placeholder="{{trans('admin.first_description')}}">{{isset($template->first_description)?$template->first_description:''}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.sec_title')}}</label>
                                            <input value="{{isset($template->sec_title)?$template->sec_title:''}}" type="text" name="sec_title" class="form-control" id="sec_title"
                                                   placeholder="{{trans('admin.sec_title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="profile">@lang('admin.sec_img') <span class="text-danger">(@lang('admin.expecting_image_size'): 100px by 100px)</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="sec_img" type="file" class="custom-file-input" id="sec_img">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.sec_description')</label>
                                            <textarea name="sec_description" id="sec_description" class="form-control"
                                                      placeholder="{{trans('admin.sec_description')}}">{{isset($template->sec_description)?$template->sec_description:''}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.thr_title')}}</label>
                                            <input value="{{isset($template->thr_title)?$template->thr_title:''}}" type="text" name="thr_title" class="form-control" id="thr_title"
                                                   placeholder="{{trans('admin.thr_title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="profile">@lang('admin.thr_img') <span class="text-danger">(@lang('admin.expecting_image_size'): 100px by 100px)</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="thr_img" type="file" class="custom-file-input" id="thr_img">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.thr_description')</label>
                                            <textarea name="thr_description" id="thr_description" class="form-control"
                                                      placeholder="{{trans('admin.thr_description')}}">{{isset($template->thr_description)?$template->thr_description:''}}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_about')</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="sec_thr_title">{{trans('admin.form.title')}}</label>
                                            <input value="{{isset($template->sec_thr_title)?$template->sec_thr_title:''}}" type="text" name="sec_thr_title" class="form-control" id="sec_thr_title"
                                                   placeholder="{{trans('admin.form.title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="profile">@lang('admin.background_image') <span class="text-danger">(@lang('admin.expecting_image_size'): 400px by 343px)</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="sec_thr_bg_image" type="file" class="custom-file-input" id="profile">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.page.description')</label>
                                            <textarea name="sec_thr_description" id="sec_thr_description" class="form-control"
                                                      placeholder="{{trans('admin.page.description')}}">{{isset($template->sec_thr_description)?$template->sec_thr_description:''}}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_features')</div>
                            </div>
                            <div class="card-body" id="add_row">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="sec_thr_title">{{trans('admin.main_title')}}</label>
                                            <input value="{{isset($template->main_title)?$template->main_title:''}}" type="text" name="main_title" class="form-control" id="main_title"
                                                   placeholder="{{trans('admin.main_title')}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div class="form-group">
                                            <label for="sec_thr_title">{{trans('admin.form.title')}}</label>
                                            <input value="" type="text" name="sec_four_title[]" class="form-control" id="sec_four_title"
                                                   placeholder="{{trans('admin.form.title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <div class="form-group">
                                            <button id="plus" type="button" class="btn btn-primary float-right add-btn"><i class="fa fa-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.page.description')</label>
                                            <textarea name="sec_four_description[]" id="sec_four_description" class="form-control"
                                                      placeholder="{{trans('admin.page.description')}}"></textarea>
                                        </div>
                                    </div>
                                </div>
                                @if(isset($template->sec_four_description) && isset($template->sec_four_title ))
                                    @foreach($template->sec_four_description as $key=>$secFourDescription)
                                        @foreach($template->sec_four_title as $keyOne=>$secFourtitle)
                                            @if($key == $keyOne && $secFourDescription && $secFourtitle)
                                                <div class="row" id="delete_row_{{$key}}">
                                                    <div class="col-lg-11">
                                                        <div class="form-group">
                                                            <label for="sec_thr_title">{{trans('admin.form.title')}}</label>
                                                            <input value="{{$secFourtitle}}" type="text" name="sec_four_title[]"
                                                                   class="form-control" id="sec_four_title"
                                                                   placeholder="{{trans('admin.form.title')}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1 add-btn">
                                                        <div class="form-group">
                                                            <button type="button" data-number="{{$key}}"
                                                                    class="faq_row btn-sm btn-danger mt-1 d-block float-right">
                                                                <i class="fa fa-trash  c-pointer"></i></button>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="description">@lang('admin.page.description')</label>
                                                            <textarea name="sec_four_description[]" id="sec_four_description"
                                                                      class="form-control"
                                                                      placeholder="{{trans('admin.page.description')}}">{{$secFourDescription}}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_subscribe')</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.form.title')}}</label>
                                            <input value="{{isset($template->sec_five_title)?$template->sec_five_title:''}}" type="text" name="sec_five_title" class="form-control" id="sec_five_title"
                                                   placeholder="{{trans('admin.form.title')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_plan')</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.form.title')}}</label>
                                            <input value="{{isset($template->plan_title)?$template->plan_title:''}}" type="text" name="plan_title" class="form-control" id="plan_title"
                                                   placeholder="{{trans('admin.form.title')}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="custom_body">
                            <div class="card-header">
                                <div class="card-title font-title">@lang('admin.section_create_banner')</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="title">{{trans('admin.form.title')}}</label>
                                            <input value="{{isset($template->sec_seven_title)?$template->sec_seven_title:''}}" type="text" name="sec_seven_title" class="form-control" id="sec_seven_title"
                                                   placeholder="{{trans('admin.form.title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="profile">@lang('admin.background_image') <span class="text-danger">(@lang('admin.expecting_image_size'): 400px by 343px)</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="sec_seven_bg_image" type="file" class="custom-file-input" id="profile">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('admin.page.description')</label>
                                            <textarea name="sec_seven_description" id="description" class="form-control"
                                                      placeholder="{{trans('admin.page.description')}}">{{isset($template->sec_seven_description)?$template->sec_seven_description:''}}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}


                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('admin.section_banner')
                                        <i data-toggle="tooltip" data-placement="right"
                                            class="fa fa-question-circle alert-tooltip"
                                            title="Admin can customize frontend template according to his needs."></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title">{{trans('admin.form.title')}}</label>
                                                <input value="{{isset($template->title)?$template->title:''}}"
                                                    type="text" name="title" class="form-control" id="title"
                                                    placeholder="{{trans('admin.form.title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="profile">@lang('admin.background_image') <span
                                                        class="text-danger">(@lang('admin.expecting_image_size'): 400px
                                                        by 343px)</span> </label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input name="bg_image" type="file" class="custom-file-input"
                                                            id="profile">
                                                        <label class="custom-file-label"
                                                            for="profile">@lang('admin.form.input.choose_file')</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="description">@lang('admin.page.description')</label>
                                                <textarea name="description" id="description" class="form-control"
                                                    placeholder="{{trans('admin.page.description')}}">{{isset($template->description)?$template->description:''}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('admin.section_two')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title">{{trans('Title')}}</label>
                                                <input
                                                    value="{{isset($template->sec_two_first_title)?$template->sec_two_first_title:''}}"
                                                    type="text" name="sec_two_first_title" class="form-control"
                                                    id="sec_two_first_title" placeholder="{{trans('Enter Title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="profile">@lang('admin.first_img') <span
                                                        class="text-danger">(@lang('admin.expecting_image_size'): 100px
                                                        by 100px)</span></label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input name="section_two_bg_image" type="file"
                                                            class="custom-file-input" id="section_one_bg_image">
                                                        <label class="custom-file-label"
                                                            for="profile">@lang('admin.form.input.choose_file')</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="description">@lang('Description')</label>
                                                <textarea name="section_two_description" id="section_two_description"
                                                    class="form-control"
                                                    placeholder="{{trans('Description')}}">{{isset($template->section_two_description)?$template->section_two_description:''}}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <h5>Services list</h5>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <button type="button"
                                                    class="btn btn-info btn-sm mt-2 add-new-item float-right">Add More
                                                    +</button>
                                            </div>
                                        </div>

                                        @if (isset($template->section_two_feature_items) &&
                                        $template->section_two_feature_items != '[]')
                                        @php
                                        $sec_two_feature_items = json_decode($template->section_two_feature_items);

                                        $counter = 909;
                                        @endphp
                                        @foreach ($sec_two_feature_items as $sec_two_item)
                                        @php
                                        $counter ++;
                                        @endphp
                                        <div class="col-lg-12">
                                            <div class="row align-items-center" id="form_column_{{$counter}}">
                                                <div class="col-lg-5">
                                                    <div class="form-group">
                                                        <label for="title">{{trans('Title')}}</label>
                                                        <input type="text" name="section_two_feature_title[]"
                                                            value="{{isset($sec_two_item->sec_two_feature_title)?$sec_two_item->sec_two_feature_title:''}}"
                                                            class="form-control" id="first_title"
                                                            placeholder="{{trans('Enter Title')}}">
                                                    </div>
                                                </div>
                                                <div class="col-lg-5">
                                                    <div class="form-group">
                                                        <label for="profile">@lang('Icon')</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input name="section_two_feature_icon[]" type="file"
                                                                    class="custom-file-input" id="section_one_bg_image">
                                                                <input type="hidden" name="pre_sec_two_feature_icon[]"
                                                                    value="{{isset($sec_two_item->sec_two_feature_icon)?$sec_two_item->sec_two_feature_icon:''}}">
                                                                <label class="custom-file-label"
                                                                    for="profile">@lang('admin.form.input.choose_file')</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm mt-4 remove_btn"
                                                            data-id="{{$counter}}">X</button>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="description">@lang('Description')</label>
                                                        <textarea name="section_two_feature_description[]"
                                                            id="section_two_feature_description" class="form-control"
                                                            placeholder="{{trans('Description')}}">{{isset($sec_two_item->sec_two_feature_des)?$sec_two_item->sec_two_feature_des:''}}</textarea>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label for="title">{{trans('Title')}}</label>
                                                <input type="text" name="section_two_feature_title[]"
                                                    class="form-control" id="first_title"
                                                    placeholder="{{trans('Enter Title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label for="profile">@lang('Icon')</label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input name="section_two_feature_icon[]" type="file"
                                                            class="custom-file-input" id="section_one_bg_image">
                                                        <input type="hidden" name="pre_section_two_feature_icon[]"
                                                            value="">
                                                        <label class="custom-file-label"
                                                            for="profile">@lang('admin.form.input.choose_file')</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="description">@lang('Description')</label>
                                                <textarea name="section_two_feature_description[]"
                                                    id="section_two_feature_description" class="form-control"
                                                    placeholder="{{trans('Description')}}"></textarea>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="col-lg-12 add-new-section" id="add-new-section">

                                        </div>



                                    </div>
                                </div>
                            </div>



                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('admin.section_three')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="title">{{trans('Title')}}</label>
                                                <input
                                                    value="{{isset($template->section_three_title)?$template->section_three_title:''}}"
                                                    type="text" name="section_three_title" class="form-control"
                                                    id="section_three_title" placeholder="{{trans('Enter Title')}}">
                                            </div>
                                        </div>


                                        <div class="col-lg-12">
                                            <h5>Gateway Features List</h5>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <button type="button"
                                                    class="btn btn-info btn-sm mt-2 sec-three-add-new-item float-right">Add
                                                    More +</button>
                                            </div>
                                        </div>

                                        @if (isset($template->section_three_feature_items) &&
                                        $template->section_three_feature_items != '[]')
                                        @php
                                        $section_three_feature_items =
                                        json_decode($template->section_three_feature_items);
                                        $counter = 9099;
                                        @endphp
                                        @foreach ($section_three_feature_items as $sec_three_item)
                                        @php
                                        $counter ++;
                                        @endphp
                                        <div class="col-lg-12">
                                            <div class="row align-items-center" id="form_column_{{$counter}}">
                                                <div class="col-lg-5">
                                                    <div class="form-group">
                                                        <label for="title">{{trans('Title')}}</label>
                                                        <input type="text" name="section_three_feature_title[]"
                                                            value="{{isset($sec_three_item->sec_three_feature_title)?$sec_three_item->sec_three_feature_title:''}}"
                                                            class="form-control" id="first_title"
                                                            placeholder="{{trans('Enter Title')}}">
                                                    </div>
                                                </div>
                                                <div class="col-lg-5">
                                                    <div class="form-group">
                                                        <label for="profile">@lang('Icon')</label>
                                                        <div class="input-group">
                                                            <div class="custom-file">
                                                                <input name="section_three_feature_icon[]" type="file"
                                                                    class="custom-file-input" id="section_one_bg_image">
                                                                <input type="hidden"
                                                                    name="pre_section_three_feature_icon[]"
                                                                    value="{{isset($sec_three_item->sec_three_feature_icon)?$sec_three_item->sec_three_feature_icon:''}}">
                                                                <label class="custom-file-label"
                                                                    for="profile">@lang('admin.form.input.choose_file')</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm mt-4 sec_three_remove_btn"
                                                            data-id="{{$counter}}">X</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label for="title">{{trans('Title')}}</label>
                                                <input
                                                    value="{{isset($template->section_three_feature_title)?$template->section_three_feature_title:''}}"
                                                    type="text" name="section_three_feature_title[]"
                                                    class="form-control" id="first_title"
                                                    placeholder="{{trans('Enter Title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label for="profile">@lang('Icon')</label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input name="section_three_feature_icon[]" type="file"
                                                            class="custom-file-input" id="section_one_bg_image">
                                                        <input type="hidden" name="pre_section_three_feature_icon[]"
                                                            value="{{isset($sec_three_item->sec_three_feature_icon)?$sec_three_item->sec_three_feature_icon:''}}">
                                                        <label class="custom-file-label"
                                                            for="profile">@lang('admin.form.input.choose_file')</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @endif
                                        <div class="col-lg-12 sec-three-add-new-section" id="sec-three-add-new-section">

                                        </div>



                                    </div>
                                </div>
                            </div>



                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('Second Features ')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="title">{{trans('Title')}}</label>
                                                <input
                                                    value="{{isset($template->section_four_title)?$template->section_four_title:''}}"
                                                    type="text" name="section_four_title" class="form-control"
                                                    id="section_four_title" placeholder="{{trans('Enter Title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="profile">@lang('admin.background_image') <span
                                                        class="text-danger">(@lang('admin.expecting_image_size'): 400px
                                                        by 343px)</span></label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input name="section_four_bg_image" type="file"
                                                            class="custom-file-input" id="profile">
                                                        <label class="custom-file-label"
                                                            for="profile">@lang('admin.form.input.choose_file')</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="description">@lang('Description')</label>
                                                <textarea name="section_four_description" id="section_four_description"
                                                    class="form-control"
                                                    placeholder="{{trans('Description')}}">{{isset($template->section_four_description)?$template->section_four_description:''}}</textarea>
                                            </div>
                                        </div>


                                        <div class="col-lg-12">
                                            <h5>Add Features</h5>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <button type="button"
                                                    class="btn btn-info btn-sm mt-2 sec-four-add-new-item float-right">Add
                                                    More +</button>
                                            </div>
                                        </div>

                                        @if (isset($template->section_four_features) &&
                                        $template->section_four_features != '[]')
                                        @php
                                        $section_four_feature_items = json_decode($template->section_four_features);
                                        $counter = 29099;
                                        @endphp
                                        @foreach ($section_four_feature_items as $sec_four_item)
                                        @php
                                        $counter ++;
                                        @endphp
                                        <div class="col-lg-12">
                                            <div class="row align-items-center" id="form_column_{{$counter}}">

                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="description">@lang('Description')</label>
                                                        <textarea name="section_four_feature_des[]"
                                                            id="section_four_feature" class="form-control"
                                                            placeholder="{{trans('Description')}}">{{isset($sec_four_item->section_four_feature_des)?$sec_four_item->section_four_feature_des:''}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm mt-4 sec_four_remove_btn"
                                                            data-id="{{$counter}}">X</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="description">@lang('Description')</label>
                                                <textarea name="section_four_feature_des[]" id="section_four_feature"
                                                    class="form-control"
                                                    placeholder="{{trans('Description')}}">{{isset($sec_four_item->section_four_feature_des)?$sec_four_item->section_four_feature_des:''}}</textarea>
                                            </div>
                                        </div>

                                        @endif
                                        <div class="col-lg-12 sec-four-add-new-section" id="sec-four-add-new-section">

                                        </div>



                                    </div>
                                </div>
                            </div>



                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('Third Features ')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="section_five_title">{{trans('admin.form.title')}}</label>
                                                <input
                                                    value="{{isset($template->section_five_title)?$template->section_five_title:''}}"
                                                    type="text" name="section_five_title" class="form-control"
                                                    id="section_five_title" placeholder="{{trans('admin.form.title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="profile">@lang('admin.background_image') <span
                                                        class="text-danger">(@lang('admin.expecting_image_size'): 400px
                                                        by 343px)</span></label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input name="section_five_bg_image" type="file"
                                                            class="custom-file-input" id="profile">
                                                        <label class="custom-file-label"
                                                            for="profile">@lang('admin.form.input.choose_file')</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="section_five_title">{{trans('Sub Title')}}</label>
                                                <input
                                                    value="{{isset($template->section_five_sub_title)?$template->section_five_sub_title:''}}"
                                                    type="text" name="section_five_sub_title" class="form-control"
                                                    id="section_five_sub_title" placeholder="{{trans('Sub Title')}}">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="description">@lang('admin.page.description')</label>
                                                <textarea name="section_five_description" id="section_five_description"
                                                    class="form-control"
                                                    placeholder="{{trans('admin.page.description')}}">{{isset($template->section_five_description)?$template->section_five_description:''}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('admin.section_plan')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="title">{{trans('admin.form.title')}}</label>
                                                <input value="{{isset($template->plan_title)?$template->plan_title:''}}" type="text" name="plan_title" class="form-control" id="plan_title"
                                                    placeholder="{{trans('admin.form.title')}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('Contact Us')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="title">{{trans('admin.form.title')}}</label>
                                                <input
                                                    value="{{isset($template->contact_us_title)?$template->contact_us_title:''}}"
                                                    type="text" name="contact_us_title" class="form-control"
                                                    id="contact_us_title" placeholder="{{trans('admin.form.title')}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="custom_body">
                                <div class="card-header">
                                    <div class="card-title font-title">@lang('FAQ')</div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="title">{{trans('admin.form.title')}}</label>
                                                <input
                                                    value="{{isset($template->faq_title)?$template->faq_title:''}}"
                                                    type="text" name="faq_title" class="form-control" id="faq_title"
                                                    placeholder="{{trans('admin.form.title')}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">@lang('admin.form.button.submit')</button>
                        </div>
                    </form>
                </div>


            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
@endsection

@section('extra-scripts')
    <script src="{{asset('plugins/jquery-validation/jquery.validate.min.js')}}"></script>
    <script !src="">
        "use strict";
        $('#planForm').validate({
            rules: {
                question: {
                    required: true
                },
                answer: {
                    required: true
                },
                status: {
                    required: true
                },
            },
            messages: {
                question: { required:"Please provide plan title"},
                answer:  { required:"Please provide sms limit"},
                status:  { required:"Please select a status"}
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });

        let rowNumber = 1;

        $(document).on('click', '#plus', function (e){
            rowNumber++
            $('#add_row').prepend(`<div class="row" id="delete_row_${rowNumber}">
                                <div class="col-lg-11">
                                    <div class="form-group">
                                        <label for="sec_thr_title">{{trans('admin.form.title')}}</label>
                                        <input value="" type="text" name="sec_four_title[]" class="form-control" id="sec_four_title"
                                               placeholder="{{trans('admin.form.title')}}">
                                    </div>
                                </div>
                                <div class="col-lg-1 add-btn">
                                    <div class="form-group">
                                        <button type="button" data-number="${rowNumber}" class="faq_row btn-sm btn-danger mb-2 d-block float-right"><i class="fa fa-trash  c-pointer" ></i></button>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="description">@lang('admin.page.description')</label>
                                        <textarea name="sec_four_description[]" id="sec_four_description" class="form-control"
                                                  placeholder="{{trans('admin.page.description')}}">{{isset($page) && $page->description?$page->description:old('description')}}</textarea>
                                    </div>
                                </div>
                            </div>`);
        });

        $(document).on('click', '.faq_row', function (e){
            const number =$(this).attr('data-number');

            $('#delete_row_'+ number).remove();
        })
    </script>



<script>
    let i = 1;
        $(document).on("click", ".add-new-item", function (e) {
            i++
            let html = `<div class="row align-items-center" id="form_column_${i}">
                <div class="col-lg-5">
                                        <div class="form-group">
                                            <label for="title">{{trans('Title')}}</label>
                                            <input type="text" name="section_two_feature_title[]" class="form-control" id="first_title"
                                                   placeholder="{{trans('Enter Title')}}">
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="form-group">
                                            <label for="profile">@lang('Icon')</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input name="section_two_feature_icon[]" type="file" class="custom-file-input" id="section_one_bg_image">
                                                    <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-danger btn-sm mt-4 remove_btn" data-id="${i}">X</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="description">@lang('Description')</label>
                                            <textarea name="section_two_feature_description[]" id="section_two_feature_description" class="form-control"
                                                      placeholder="{{trans('Description')}}"></textarea>
                                        </div>
                                    </div>

                                            </div>`;
            $(".add-new-section").append(html);
        });
        $(document).on('click', '.remove_btn', function (e) {
            const id = $(this).attr('data-id');
            $('#form_column_' + id).remove();

        });
</script>

<script>
    let j = 10;
    $(document).on("click", ".sec-three-add-new-item", function (e) {
        j++
        let html = `<div class="row align-items-center" id="form_column_${j}">
            <div class="col-lg-5">
                                    <div class="form-group">
                                        <label for="title">{{trans('Title')}}</label>
                                        <input type="text" name="section_three_feature_title[]" class="form-control" id="first_title"
                                               placeholder="{{trans('Enter Title')}}">
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="form-group">
                                        <label for="profile">@lang('Icon')</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input name="section_three_feature_icon[]" type="file" class="custom-file-input" id="section_one_bg_image">
                                                <label class="custom-file-label" for="profile">@lang('admin.form.input.choose_file')</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-danger btn-sm mt-4 remove_btn" data-id="${j}">X</button>
                                    </div>
                                </div>


                                        </div>`;
        $(".sec-three-add-new-section").append(html);
    });
    $(document).on('click', '.sec_three_remove_btn', function (e) {
        const id = $(this).attr('data-id');
        $('#form_column_' + id).remove();

    });
</script>

<script>
    let k = 101;
    $(document).on("click", ".sec-four-add-new-item", function (e) {
        k++
        let html = `<div class="row align-items-center" id="form_column_${k}">
                                <div class="col-lg-10">
                                    <div class="form-group">
                                                <label for="description">@lang(key: 'Description')</label>
                                                <textarea name="section_four_feature_des[]" id="section_four_feature_des" class="form-control"
                                                        placeholder="{{trans('Description')}}"></textarea>
                                            </div>
                                </div>

                                <div class="col-lg-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-danger btn-sm mt-4 sec_four_remove_btn" data-id="${k}">X</button>
                                    </div>
                                </div>


                                        </div>`;
        $(".sec-four-add-new-section").append(html);
    });
    $(document).on('click', '.sec_four_remove_btn', function (e) {
        const id = $(this).attr('data-id');
        $('#form_column_' + id).remove();

    });
</script>
@endsection

