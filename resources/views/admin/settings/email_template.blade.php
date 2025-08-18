@php
        $emailTemplateReg = get_email_template('registration');
        $emailTemplatePass = get_email_template('forget_password');
        $emailTemplatePlanRequest = get_email_template('plan_request');
        $emailTemplatePlanAccepted = get_email_template('plan_accepted');
        $emailTemplatePlanExpire = get_email_template('plan_expired');
        $emailTemplatecredit_percentage = get_email_template('credit_percentage');
        $emailTemplatesent_fail = get_email_template('sent_fail');
        $emailTemplateseller_verification = get_email_template('seller_verification');
        $emailTemplateticket = get_email_template('ticket');
        $emailTemplatenumber_request = get_email_template('number_request');
        $emailTemplatenumber_expire = get_email_template('number_expire');
@endphp

<div class="pt-4">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-4">
                        <div class="nav nav-pills mb-3 nav-flex" id="email_temp">
                            <a href="#v-pills-registration" data-toggle="pill"
                               class="nav-link active  custom-nav flex-content">{{trans('admin.settings.registration')}}</a>
                            <a href="#v-pills-forgetPass" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('admin.settings.forget_password')}}</a>
                            <a href="#v-pills-planRequest" data-toggle="pill"
                               class="nav-link custom-nav d-block flex-content">{{trans('admin.settings.plan_request')}}</a>
                            <a href="#v-pills-planAccepted" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('admin.settings.plan_accept')}}</a>
                            <a href="#v-pills-planExpire" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('admin.settings.plan_expire')}}</a>
                            <a href="#v-pills-credit_percentage" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('Credit Percentage')}}</a>
                            <a href="#v-pills-sent_fail" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('Sent Fail')}}</a>
                            <a href="#v-pills-seller_verification" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('Seller verification')}}</a>
                            <a href="#v-pills-ticket" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('Ticket')}}</a>
                            <a href="#v-pills-number_request" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('Number Request')}}</a>
                            <a href="#v-pills-number_expire" data-toggle="pill"
                               class="nav-link custom-nav flex-content">{{trans('Number Expire')}}</a>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="tab-content">
                            <div id="v-pills-registration"
                                 class="tab-pane fade active show">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplateReg)
                                        <input type="hidden"
                                               value="{{$emailTemplateReg->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplateReg->type)?$emailTemplateReg->type:'registration'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplateReg->subject)?$emailTemplateReg->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplateReg->body)?$emailTemplateReg->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{click_here} = For verification link</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-forgetPass" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatePass)
                                        <input type="hidden"
                                               value="{{$emailTemplatePass->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatePass->type)?$emailTemplatePass->type:'forget_password'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatePass->subject)?$emailTemplatePass->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatePass->body)?$emailTemplatePass->body:''}}</textarea>
                                    <div>{customer_name} = Customer Name</div>
                                    <div>{reset_url} = Reset URL Link</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-orderPlaced" class="tab-pane fade">
                            </div>

                            <div id="v-pills-planRequest" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatePlanRequest)
                                        <input type="hidden"
                                               value="{{$emailTemplatePlanRequest->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatePlanRequest->type)?$emailTemplatePlanRequest->type:'plan_request'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatePlanRequest->subject)?$emailTemplatePlanRequest->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatePlanRequest->body)?$emailTemplatePlanRequest->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-planAccepted" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatePlanAccepted)
                                        <input type="hidden"
                                               value="{{$emailTemplatePlanAccepted->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatePlanAccepted->type)?$emailTemplatePlanAccepted->type:'plan_accepted'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatePlanAccepted->subject)?$emailTemplatePlanAccepted->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatePlanAccepted->body)?$emailTemplatePlanAccepted->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-planExpire" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatePlanExpire)
                                        <input type="hidden"
                                               value="{{$emailTemplatePlanExpire->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatePlanExpire->type)?$emailTemplatePlanExpire->type:'plan_expired'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatePlanExpire->subject)?$emailTemplatePlanExpire->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatePlanExpire->body)?$emailTemplatePlanExpire->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-credit_percentage" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatecredit_percentage)
                                        <input type="hidden"
                                               value="{{$emailTemplatecredit_percentage->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatecredit_percentage->type)?$emailTemplatecredit_percentage->type:'credit_percentage'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatecredit_percentage->subject)?$emailTemplatecredit_percentage->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatecredit_percentage->body)?$emailTemplatecredit_percentage->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{percentageUsed} = Credit Percentage</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-sent_fail" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatesent_fail)
                                        <input type="hidden"
                                               value="{{$emailTemplatesent_fail->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatesent_fail->type)?$emailTemplatesent_fail->type:'sent_fail'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatesent_fail->subject)?$emailTemplatesent_fail->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatesent_fail->body)?$emailTemplatesent_fail->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{to} = To Number</div>
                                    <div>{form} = Form Number</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>

                            <div id="v-pills-seller_verification" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplateseller_verification)
                                        <input type="hidden"
                                               value="{{$emailTemplateseller_verification->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplateseller_verification->type)?$emailTemplateseller_verification->type:'seller_verification'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplateseller_verification->subject)?$emailTemplateseller_verification->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplateseller_verification->body)?$emailTemplateseller_verification->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{status} = Verification Status</div>
                                    <div>{reason} = Rejected Reason</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>
                            <div id="v-pills-ticket" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplateticket)
                                        <input type="hidden"
                                               value="{{$emailTemplateticket->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplateticket->type)?$emailTemplateticket->type:'ticket'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplateticket->subject)?$emailTemplateticket->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplateticket->body)?$emailTemplateticket->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{message} = Message</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>
                            <div id="v-pills-number_request" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatenumber_request)
                                        <input type="hidden"
                                               value="{{$emailTemplatenumber_request->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatenumber_request->type)?$emailTemplatenumber_request->type:'number_request'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatenumber_request->subject)?$emailTemplatenumber_request->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatenumber_request->body)?$emailTemplatenumber_request->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{number} = Number</div>
                                    <div>{status} = status</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>
                            <div id="v-pills-number_expire" class="tab-pane fade">
                                <form action="{{route('admin.settings.email.template.store')}}"
                                      method="post">
                                    @csrf
                                    @isset($emailTemplatenumber_expire)
                                        <input type="hidden"
                                               value="{{$emailTemplatenumber_expire->id}}"
                                               name="emailTemplateID">
                                    @endisset
                                    <input type="hidden" name="type"
                                           value="{{isset($emailTemplatenumber_expire->type)?$emailTemplatenumber_expire->type:'number_expire'}}">
                                    <textarea class="form-control" name="subject"
                                              rows="2"
                                              placeholder="{{trans('admin.settings.email_subject')}}">{{isset($emailTemplatenumber_expire->subject)?$emailTemplatenumber_expire->subject:''}}</textarea>
                                    <textarea class="form-control mt-2" name="body"

                                              rows="5"
                                              placeholder="{{trans('admin.settings.email_body')}}">{{isset($emailTemplatenumber_expire->body)?$emailTemplatenumber_expire->body:''}}</textarea>

                                    <div>{customer_name} = Customer Name</div>
                                    <div>{number} = Number</div>
                                    <div>{date} = Expired Date</div>
                                    <button type="submit"
                                            class="btn btn-primary btn-sm  float-right mt-4">
                                        {{trans('admin.settings.submit')}}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
