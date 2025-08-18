<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    <!-- Add icons to the links using the .nav-icon class
         with font-awesome or any other icon font library -->
    {{-- @if(auth('customer')->user()->type=='staff')
    <li class="nav-item">
        <span class="inbox_counter  counter d-none">0</span>
        <a href="{{route('customer.chat.index')}}" class="nav-link {{isSidebarActive('customer.chat.index')}}">
            <i class="nav-icon fas fa-sms n-danger-c"></i>
            <p>
                {{trans('customer.chat')}}
            </p>
        </a>
    </li>

    @else --}}
    <li class="nav-item dropdown user-menu mr-3 top-up-section ml-3">
        <div class="row credit-section card">
            <div class="card-body pb-0 pl-0">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="">
                            <div class="sms-wallet-text">{{trans('customer.balance')}}</div>
                        </div>
                        @can('manage_plans')
                        @if(Module::has('PaymentGateway') && Module::find('PaymentGateway')->isEnabled())
                        <div class="top-up-sm-btn">
                            <a href="#" class="topUpBtn btn btn-primary mr-3 btn-sm">
                                {{trans('customer.top_up')}}
                            </a>
                        </div>
                        @endif
                        @endcan
                    </div>
                </div>

                <div class="col-sm-12 sender-border m-2">
                    <div class="sender-text"><strong>{{isset(wallet()->credit)?wallet()->credit:0}}</strong> <span
                            class="text_available">({{trans('customer.available')}})</span></div>
                </div>
            </div>

        </div>
    </li>

    @can('manage_smsbox')
    <li class="nav-item sidebar-compose">
        <a href="{{route('customer.smsbox.compose')}}" class="nav-link {{isSidebarActive('customer.compose')}}">
            <i class="nav-icon fas fa-plus-circle n-primary-c"></i>
            <p>
                {{trans('customer.quick_send')}}
            </p>
        </a>
    </li>
    @endcan

    <!--Dashboard  -->
    @can('manage_dashboard')
    <li class="nav-item">
        <a href="{{route('customer.dashboard')}}" class="nav-link {{isSidebarActive('customer.dashboard')}}">
            <i class="nav-icon fas fa-tachometer-alt n-info-c"></i>
            <p>
                {{trans('customer.dashboard')}}
            </p>
        </a>
    </li>
    @endcan

    @can('manage_smsbox')
    <!--Message Overview  -->
    <li class="nav-item">
        <a href="{{route('customer.smsbox.overview')}}"
            class="nav-link {{isSidebarActive('customer.smsbox.overview')}}">
            <i class="nav-icon fas fa-envelope n-danger-c"></i>
            <p>
                {{trans('customer.message_overview')}}
            </p>
        </a>
    </li>
    @endcan

    @can('manage_campaign')
    <!--Campaign  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.campaign.index','customer.sms.template.*'])? 'menu-open' : ''}}">
        <a href="#"
            class="nav-link {{isSidebarTrue(['customer.campaign.index','customer.sms.template.*'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fa fa-bullhorn n-warning-c"></i>
            <p>
                {{trans('customer.campaign')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.campaign.*','customer.sms.template.*'])? 'block': 'none'}};">
            <li class="nav-item">
                <a href="{{route('customer.campaign.create')}}"
                    class="nav-link {{isSidebarActive('customer.campaign.create')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.campaign_create')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.campaign.index')}}"
                    class="nav-link {{isSidebarActive('customer.campaign.index')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.campaign_list')}}
                    </p>
                </a>
            </li>


            <li class="nav-item">
                <a href="{{route('customer.sms.template.index')}}"
                    class="nav-link {{isSidebarActive('customer.sms.template.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.create_sms_template')}}
                    </p>
                </a>
            </li>
        </ul>
    </li>
    @endcan

    @can('manage_dynamic_campaign')
    <!--Dynamic Campaign  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.dynamic.campaign','customer.dynamic.campaign.*','customer.dynamic-template.*'])? 'menu-open' : ''}}">
        <a href="#"
            class="nav-link {{isSidebarTrue(['customer.dynamic.campaign','customer.dynamic.campaign.*','customer.dynamic-template.*'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fa fa-bullhorn n-success-c"></i>
            <p>
                {{trans('customer.personalize_campaign')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.dynamic.campaign','customer.dynamic-template.*','customer.dynamic.campaign.*'])? 'block': 'none'}};">
            <li class="nav-item">
                <a href="{{route('customer.dynamic.campaign.create')}}"
                    class="nav-link {{isSidebarActive('customer.dynamic.campaign.create')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.campaign_create')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.dynamic.campaign')}}"
                    class="nav-link {{isSidebarActive('customer.dynamic.campaign')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.campaign_list')}}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('customer.dynamic-template.index')}}"
                    class="nav-link {{isSidebarActive('customer.dynamic-template.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.template')}}
                    </p>
                </a>
            </li>


        </ul>
    </li>
    @endcan

    @if(auth('customer')->user()->plan && auth('customer')->user()->plan->is_current == 'yes' && auth('customer')->user()->plan->dlt == 'yes')
    <!--DLT Campaign  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.dlt.campaign','customer.dlt.campaign.*','customer.dlt.template.*','customer.headerid.request'])? 'menu-open' : ''}}">
        <a href="#"
            class="nav-link {{isSidebarTrue(['customer.dlt.campaign','customer.dlt.campaign.*','customer.dlt.template.*','customer.headerid.request'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fa fa-bullhorn n-danger-c"></i>
            <p>
                {{trans('customer.dlt_campaign')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.dlt.campaign','customer.dynamic-template.*','customer.dlt.campaign.*'])? 'block': 'none'}};">
            <li class="nav-item">
                <a href="{{route('customer.dlt.campaign.create')}}"
                    class="nav-link {{isSidebarActive('customer.dlt.campaign.create')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.campaign_create')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.dlt.campaign')}}"
                    class="nav-link {{isSidebarActive('customer.dlt.campaign')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.campaign_list')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.dlt.template')}}"
                    class="nav-link {{isSidebarActive('customer.dlt.template')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.dlt_template')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.headerid.request')}}"
                    class="nav-link {{isSidebarActive('customer.headerid.request')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.header_id_request')}}
                    </p>
                </a>
            </li>
        </ul>
    </li>
    @endif

    <li  class="nav-item has-treeview d-none  {{isSidebarTrue(['customer.smsbox.*','customer.smsbox.overview'])? 'menu-open' : ''}}">
        <a href="#" class="nav-link {{isSidebarTrue(['customer.smsbox.*','customer.smsbox.overview'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fas fa-envelope n-primary-c"></i>
            <p>
                {{trans('customer.message')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.smsbox.*','customer.smsbox.overview'])? 'block': 'none'}}">

            <li class="nav-item d-none">
                <a href="{{route('customer.smsbox.compose',['type'=>'voice_call'])}}"
                    class="nav-link {{request()->get('type') == 'voice_call'?'active':''}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.sent_using_voice_call')}}
                    </p>
                </a>
            </li>
        </ul>
    </li>

    @can('manage_senders')
    <!--Senders  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.numbers*','customer.from-group.*','customer.sender-id.*','customer.whatsapp.numbers',])? 'menu-open' : ''}}">
        <a href="{{route('customer.campaign.index')}}"
            class="nav-link {{isSidebarTrue(['customer.numbers.*','customer.from-group.*','customer.sender-id.*','customer.whatsapp.numbers',])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fab fa-telegram n-info-c"></i>
            <p>
                {{trans('customer.senders')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.numbers.*','customer.from-group.*','customer.sender-id.*','customer.whatsapp.numbers',])? 'block': 'none'}}">
            @can('manage_number')
            <li class="nav-item" id="phone-number">
                <a href="{{route('customer.numbers.phone_numbers')}}"
                    class="nav-link {{isSidebarActive('customer.numbers.phone_numbers')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.phone_number')}}
                    </p>
                </a>
            </li>
            @endcan
            <li class="nav-item">
                <a href="{{route('customer.sender-id.index')}}"
                    class="nav-link {{isSidebarActive('customer.sender-id*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.sender_id')}}
                    </p>
                </a>
            </li>
            @can('manage_number')
            <li class="nav-item">
                <a href="{{route('customer.from-group.index')}}"
                    class="nav-link {{isSidebarActive('customer.from-group.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.from_group')}}
                    </p>
                </a>
            </li>
            @endcan
        </ul>
    </li>
    @endcan

    @can('manage_chat')
    <!--Chat Box  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.chat.index','customer.chat.response'])? 'menu-open' : ''}}">
        <a href="#"
            class="nav-link {{isSidebarTrue(['customer.chat.index','customer.chat.response'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fas fa-sms n-danger-c"></i>
            <p>
                {{trans('customer.chat_box')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>

        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.chat.index','customer.chat.response'])? 'block': 'none'}};">

            <li class="nav-item">
                <span class="inbox_counter  counter d-none">0</span>
                <a target="_blank" href="{{route('customer.chat.index')}}" class="nav-link {{isSidebarActive('customer.chat.index')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.chat')}}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('customer.chat.response')}}"
                    class="nav-link {{isSidebarActive('customer.chat.response')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.chat_response')}}
                    </p>
                </a>
            </li>
        </ul>
    </li>
    @endcan

    @can('manage_contacts')
    <!--Contacts  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.opt.out.number','customer.group.records','customer.label.*','customer.contacts.*','customer.groups.*'])? 'menu-open' : ''}}">
        <a href="{{route('customer.contacts.index')}}"
            class="nav-link {{isSidebarTrue(['customer.opt.out.number','customer.group.records','customer.label.*','customer.contacts.*','customer.groups.*'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fas fa-phone-alt n-warning-c"></i>
            <p>
                {{trans('customer.contacts')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.opt.out.number','customer.group.records','customer.label.*','customer.contacts.*','customer.groups.*'])? 'block': 'none'}}">
            <li class="nav-item">
                <a href="{{route('customer.contacts.index')}}"
                    class="nav-link {{isSidebarActive('customer.contacts.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.list')}}
                    </p>
                </a>
            </li>

            <li class="nav-item d-none">
                <a href="{{route('customer.group.records')}}"
                    class="nav-link {{isSidebarActive('customer.group.records')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.builder')}}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('customer.label.index')}}" class="nav-link {{isSidebarActive('customer.label.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.labels')}}
                    </p>
                </a>
            </li>
            @can('manage_group')
            <li class="nav-item">
                <a href="{{route('customer.groups.index')}}" class="nav-link {{isSidebarActive('customer.groups.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.groups')}}
                    </p>
                </a>
            </li>
            @endcan
            <li class="nav-item d-none">
                <a href="{{route('customer.opt.out.number')}}"
                    class="nav-link {{isSidebarActive('customer.opt.out.number')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.opt_out_list')}}
                    </p>
                </a>
            </li>

        </ul>

    </li>
    @endcan

    @can('manage_keyword')
    <!--Keyword  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.keywords.*','customer.keyword.group.index'])? 'menu-open' : ''}}">
        <a href="{{route('customer.keywords.index')}}"
            class="nav-link {{isSidebarTrue(['customer.keywords.*','customer.keyword.group.index'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fas fa-file-word n-success-c"></i>
            <p>
                {{trans('customer.keywords')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.keywords.*','customer.keyword.group.index'])? 'block': 'none'}}">
            <li class="nav-item">
                <a href="{{route('customer.keywords.index')}}"
                    class="nav-link {{isSidebarActive('customer.keywords.*')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.list')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.keyword.group.index')}}"
                    class="nav-link {{isSidebarActive('customer.keyword.group.index')}}">
                    <i class="nav-icon fa fa-angle-double-right"></i>
                    <p>
                        {{trans('customer.keyword_group')}}
                    </p>
                </a>
            </li>

        </ul>

    </li>
    @endcan


    @can('manage_responders')
    <!--Responder  -->
    <li class="nav-item">
        <a href="{{route('customer.responders.index')}}" class="nav-link {{isSidebarActive('customer.responders.*')}}">
            <i class="nav-icon fa fa-window-maximize n-danger-c"></i>
            <p>
                {{trans('customer.auto_responder')}}
            </p>
        </a>
    </li>
    @endcan

    @can('manage_reports')
    <!--Report  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.transactions','customer.message.reports'])? 'menu-open' : ''}}">
        <a href="#"
            class="nav-link {{isSidebarTrue(['customer.transactions','customer.message.reports'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fa fa-info n-info-c"></i>
            <p>
                {{trans('customer.reports')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.transactions','customer.message.reports'])? 'block': 'none'}};">

            <li class="nav-item">
                <a href="{{route('customer.transactions')}}"
                    class="nav-link {{isSidebarActive('customer.transactions')}}">
                    <i class="fa fa-angle-double-right nav-icon"></i>
                    <p>
                        {{trans('customer.transaction')}}
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('customer.message.reports')}}"
                    class="nav-link {{isSidebarActive('customer.message.reports')}}">
                    <i class="fa fa-angle-double-right nav-icon"></i>
                    <p>
                        {{trans('customer.section_messages')}}
                    </p>
                </a>
            </li>


        </ul>
    </li>
    @endcan

    @can('manage_plans')
    <!--Billing  -->
    <li class="nav-item">
        <a href="{{route('customer.billing.index')}}" class="nav-link {{isSidebarActive('customer.billing.*')}}">
            <i class="nav-icon fas fa-file-invoice-dollar n-primary-c"></i>
            <p>
                {{trans('customer.billings')}}
            </p>
        </a>
    </li>
    @endcan

    @if(auth('customer')->user()->type == 'reseller')
    @can('manage_staff')
    {{-- staff --}}
    <li class="nav-item d-none">
        <a href="{{route('customer.staff.index')}}" class="nav-link {{isSidebarActive('customer.staff.*')}}">
            <i class="nav-icon fa fa-user-plus n-warning-c" aria-hidden="true"></i>
            <p>
                {{trans('customer.staff')}}
            </p>
        </a>
    </li>
    @endcan
    @endif

    @can('manage_ticket')
    <!--Ticket  -->
    <li class="nav-item">
        <a href="{{route('customer.ticket.index')}}" class="nav-link {{isSidebarActive('customer.ticket.index')}}">
            <i class="nav-icon fas fa-question-circle n-success-c"></i>
            <p>
                {{trans('admin.ticket.ticket')}}
            </p>
        </a>
    </li>
    @endcan

    @can('manage_settings')
    <!--Settings  -->
    <li class="nav-item">
        <a href="{{route('customer.settings.index')}}"
            class="nav-link {{request()->get('type') == 'settings'?'':isSidebarActive('customer.settings.*') }}">
            <i class="nav-icon fas fa-cog n-warning-c"></i>
            <p>
                {{trans('customer.settings')}}
            </p>
        </a>
    </li>
    @endcan

    <!--Developer  -->
    @if(api_availability())
    <li class="nav-item">
        <a href="{{route('customer.authorization.token.create')}}"
            class="nav-link {{isSidebarActive('customer.authorization.token.create')}}">
            <i class="fas fa-laptop-code nav-icon n-info-c"></i>
            <p>
                {{trans('customer.developer')}}
            </p>
        </a>
    </li>
    @endif


    @if(auth('customer')->user()->type=='reseller')

    <li class="nav-header mt-2 ml-2 mr-2 custom-separator"></li>

    <li class="nav-item reseller-sections pl-1 text-muted pt-2">
        <h6>{{trans('customer.reseller_panel')}}</h6>
    </li>


    <!--Reseller Customers  -->
    <li class="nav-item">
        <a href="{{route('customer.reseller-customers.index')}}"
            class="nav-link {{isSidebarActive('customer.reseller-customers.*')}}">
            <i class="nav-icon fa fa-angle-double-right n-primary-c"></i>
            <p>
                {{trans('customer.customer')}}
            </p>
        </a>
    </li>

    <!--Reseller TopUp Request  -->
    <li class="nav-item">
        <span class="topup_counter  counter d-none">0</span>
        <a href="{{route('customer.topup.request')}}" class="nav-link {{isSidebarActive('customer.topup.request')}}">
            <i class="fa fa-angle-double-right nav-icon n-success-c"></i>
            <p>
                {{trans('admin.topup_request')}}
            </p>
        </a>
    </li>

    <!--Reseller Plan  -->
    <li class="nav-item">
        <span class="plan_counter  counter d-none">0</span>
        <a href="{{route('customer.plans.index')}}" class="nav-link {{isSidebarActive('customer.plans.*')}}">
            <i class="nav-icon fa fa-angle-double-right n-info-c"></i>
            <p>
                {{trans('customer.plan')}}
            </p>
        </a>
    </li>

    <!--Reseller Coverage  -->
    <li class="nav-item">
        <span class="plan_counter  counter d-none">0</span>
        <a href="{{route('customer.coverage.index')}}" class="nav-link {{isSidebarActive('customer.coverage.*')}}">
            <i class="nav-icon fa fa-angle-double-right n-warning-c"></i>
            <p>
                {{trans('customer.coverage')}}
            </p>
        </a>
    </li>

    {{--  --}}
    <li class="nav-item">
        <a href="{{route('customer.ticket.index.sub')}}"
            class="nav-link {{isSidebarActive('customer.ticket.index.sub')}}">
            <i class="nav-icon fa fa-angle-double-right n-primary-c"></i>
            <p>
                {{trans('admin.ticket.ticket')}}
            </p>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{route('customer.template')}}" class="nav-link {{isSidebarActive('customer.template')}}">
            <i class="nav-icon fa fa-angle-double-right n-danger-c"></i>
            <p>
                {{trans('customer.front_end')}}
            </p>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{route('customer.faq.index')}}" class="nav-link {{isSidebarActive('customer.faq.index')}}">
            <i class="nav-icon fa fa-angle-double-right n-warning-c"></i>
            <p>
                {{trans('admin.faq')}}
            </p>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{route('customer.page.index')}}" class="nav-link {{isSidebarActive('customer.page.index')}}">
            <i class="nav-icon fa fa-angle-double-right n-info-c"></i>
            <p>
                {{trans('admin.page.page')}}
            </p>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{route('customer.subscribe.index')}}" class="nav-link {{isSidebarActive('customer.subscribe.index')}}">
            <i class="nav-icon fa fa-angle-double-right n-primary-c"></i>
            <p>
                {{trans('admin.subscribe')}}
            </p>
        </a>
    </li>
    {{--  --}}
    <!--Reseller Customer Reports  -->
    <li
        class="nav-item has-treeview {{isSidebarTrue(['customer.user.message.reports','customer.user.transactions'])? 'menu-open' : ''}}">
        <a href="#"
            class="nav-link {{isSidebarTrue(['customer.user.message.reports','customer.user.transactions'])? 'active nav-link-active' : ''}}">
            <i class="nav-icon fa fa-file-invoice n-primary-c"></i>
            <p>
                {{trans('customer.report')}}
                <i class="right fas fa-angle-left"></i>
            </p>
        </a>
        <ul class="nav nav-treeview"
            style="display: {{isSidebarTrue(['customer.user.message.reports','customer.user.transactions'])? 'block': 'none'}};">


            <li class="nav-item">
                <a href="{{route('customer.user.transactions')}}"
                    class="nav-link {{isSidebarActive('customer.user.transactions')}}">
                    <i class="fa fa-angle-double-right nav-icon"></i>
                    <p>
                        {{trans('customer.transactions')}}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('customer.user.message.reports')}}"
                    class="nav-link {{isSidebarActive('customer.user.message.reports')}}">
                    <i class="fa fa-angle-double-right nav-icon"></i>
                    <p>
                        {{trans('admin.section_message')}}
                    </p>
                </a>
            </li>

        </ul>
    </li>
    @endif
    {{-- @endif --}}
</ul>
