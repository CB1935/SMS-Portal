<?php

use App\Models\Plan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GatewayController;
use App\Http\Controllers\FrontController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/maintenance', [\App\Http\Controllers\FrontController::class,'maintenance'])->name('maintenance');

Route::group(['middleware'=> 'maintenance_mode'], function(){
    Route::get('/','FrontController@home')->name('home');
    Route::get('/about-us','FrontController@aboutUs')->name('about.us');
    Route::get('/features','FrontController@services')->name('features');
    Route::get('/pricing','FrontController@pricing')->name('pricing');
    Route::get('/contact','FrontController@contact')->name('contact');
    Route::get('/see/coverage/{id}','FrontController@coverage')->name('coverage');
    Route::get('/get/coverage/','FrontController@get_coverage')->name('get.coverage');
    Route::get('/demo/login','FrontController@demo_login')->name('demo.login');
    Route::get('/li/{code}','FrontController@shortLink')->name('shorten.url');
    Route::put('/li/redirect/{code}','FrontController@shortLinkRedirect')->name('shorten.url.redirect');
    Route::post('/store','\App\Http\Controllers\Admin\UserMessageController@store')->name('user.message.store');
    Route::post('subscribe/store','\App\Http\Controllers\Admin\SubscribeController@subscribe_store')->name('subscribe.store');
});



//#region admin route
Route::group(['as' => 'admin.', 'prefix' => 'admin'], function () {

    Route::group(['middleware' => 'guest'], function () {
        Route::get('/login', ['uses' => 'Auth\AdminLoginController@index', 'as' => 'login']);
        Route::post('/login', ['uses' => 'Auth\AdminLoginController@authenticate', 'as' => 'authenticate']);
        Route::post('send/otp', ['uses' => 'Auth\AdminLoginController@sendOtp', 'as' => 'sendOtp']);

        Route::get('/password/reset', ['uses' => 'Auth\ForgotPasswordController@showLinkRequestFormAdmin', 'as' => 'password.request']);
        Route::post('/password/email', 'Auth\ForgotPasswordController@sendResetLinkEmailAdmin')->name('password.email');
    });

    Route::group(['middleware' => 'auth'], function () {
        Route::get('/logout', ['uses' => 'Auth\AdminLoginController@logout', 'as' => 'logout']);

        Route::group(['namespace' => 'Admin'], function () {
            Route::get('/dashboard', ['uses' => 'DashboardController@index', 'as' => 'dashboard'])->middleware('can:manage_dashboard');
            Route::get('/notification/counter', ['uses' => 'DashboardController@countNotification', 'as' => 'notification.counter']);
            Route::get('/clear/cache', ['uses' => 'DashboardController@clearCache', 'as' => 'clear.cache']);

            Route::get('/notifications_details', ['uses' => 'DashboardController@notifications_details', 'as' => 'notifications.details']);
            Route::get('/activity_logs', ['uses' => 'DashboardController@admin_activities', 'as' => 'activitie.logs']);
            Route::get('get/all/activity', ['uses' => 'DashboardController@getAllactivities', 'as' => 'get.all.activities']);

            Route::resource('/customers', 'CustomerController')->middleware('can:manage_user');
            Route::resource('/staff', 'StaffController')->middleware('can:manage_user');
            Route::get('/staffs/get/all', 'StaffController@getAll')->name('staffs.get.all');
            Route::post('/staff/loginas', 'StaffController@loginAs')->name('staff.loginas');
            Route::resource('/numbers', 'NumberController')->middleware('can:manage_senders');
            Route::resource('/plans', 'PlanController')->middleware('can:manage_plans');
            Route::resource('/sender-id', 'SenderIdController')->middleware('can:manage_senders');
            Route::resource('/page', 'PageController')->middleware('can:manage_site_settings');
            Route::resource('/whatsapp-number', 'WhatsAppNumberController');
            Route::get('/all/whats-app/numbers', 'WhatsAppNumberController@getAll')->name('get.all.whatsapp.number');
            Route::get('/get/all/whatsapp/number/requests', 'WhatsAppNumberController@requests')->name('get.all.whatsapp.request');
            Route::get('/whatsapp/number/requests/get', 'WhatsAppNumberController@get_requests')->name('whatsapp.request.number');
            Route::post('/whatsapp/number/requests/response', 'WhatsAppNumberController@request_response')->name('whatsapp.number.requests.response');


            Route::group(['as' => 'customer.', 'prefix' => 'customer'], function () {
                Route::get('/all', 'CustomerController@getAll')->name('get.all');
                Route::post('/assign-number', 'CustomerController@assignNumber')->name('number.assign');
                Route::post('/remove-number', 'CustomerController@removeNumber')->name('number.remove');
                Route::post('/change-plan', 'CustomerController@changePlan')->name('plan.change');
                Route::post('/login-as', 'CustomerController@loginAs')->name('login.ass');
                Route::post('/bann', 'CustomerController@bann')->name('bann');
            //                Edit Current Plan
                Route::get('/plan/edit/{customer}', 'CustomerController@editCustomerPLan')->name('current.plan.edit');
                Route::post('/plan/update/{customer}', 'CustomerController@updateCustomerPLan')->name('current.plan.update');
                Route::get('get/info', 'CustomerController@getCustomerInfo')->name('get.info');
                Route::post('/credit/subtract', 'CustomerController@subtract')->name('credit.subtract');
                Route::get('/assign/senderid', 'CustomerController@assignSenderId')->name('assign.senderid')->middleware('can:manage_senders');
                Route::post('/save/assign/senderid', 'CustomerController@saveAssignSenderId')->name('save.assign.senderid')->middleware('can:manage_senders');

            });


            Route::get('/reseller', 'CustomerController@reseller')->name('reseller');
            Route::get('/master/reseller', 'CustomerController@masterReseller')->name('master.reseller');

            Route::group(['as' => 'number.', 'prefix' => 'number'], function () {
                Route::get('/all', 'NumberController@getAll')->name('get.all')->middleware('can:manage_senders');
                Route::get('/requests', 'NumberController@requests')->name('requests')->middleware('can:manage_senders');
                Route::get('/requests/get', 'NumberController@get_requests')->name('get.requests')->middleware('can:manage_senders');
                Route::post('/requests/response', 'NumberController@request_response')->name('requests.response')->middleware('can:manage_senders');
            });

            Route::group(['as' => 'plan.', 'prefix' => 'plan'], function () {
                Route::get('/all', 'PlanController@getAll')->name('get.all');
                Route::get('/requests', 'PlanController@requests')->name('requests');
                Route::get('/requests/get', 'PlanController@get_requests')->name('get.requests');
            });

            Route::group(['as' => 'settings.', 'prefix' => 'settings'], function () {
                Route::get('/', 'SettingsController@index')->name('index')->middleware('can:manage_application_settings');
                Route::post('/update/profile', 'SettingsController@profile_update')->name('profile_update')->middleware('can:manage_application_settings');
                Route::post('/update/application', 'SettingsController@app_update')->name('app_update');
                Route::post('/update/otp/setting', 'SettingsController@otp_setting')->name('otp.setting.update')->middleware('can:manage_application_settings');
                Route::post('/whatsapp/api', 'SettingsController@whatsapp_api')->name('whatsapp.api')->middleware('can:manage_application_settings');
                Route::post('/update/smtp', 'SettingsController@smtp_update')->name('smtp_update')->middleware('can:manage_application_settings');
                Route::post('/update/api', 'SettingsController@api_update')->name('api_update')->middleware('can:manage_application_settings');
                Route::post('/email-template/store', 'SettingsController@templateStore')->name('email.template.store')->middleware('can:manage_application_settings');
                Route::post('/update/local/setting', 'SettingsController@local_settings')->name('local.setting')->middleware('can:manage_application_settings');
                Route::post('/sending-setting', 'SettingsController@sending_setting')->name('sending.setting')->middleware('can:manage_application_settings');
                Route::get('/gateway/numbers', 'SettingsController@getGatewayNumber')->name('gateway.numbers')->middleware('can:manage_application_settings');
                Route::get('/otp/index', 'SettingsController@otpSettins')->name('otp.index')->middleware('can:manage_senders')->middleware('can:manage_application_settings');
                Route::get('get/all/otp/user', 'SettingsController@activeOtpUser')->name('get.all.otp.user')->middleware('can:manage_senders')->middleware('can:manage_application_settings');
                Route::post('/otp', 'SettingsController@otpSetting')->name('otp')->middleware('can:manage_senders')->middleware('can:manage_application_settings');
                Route::get('/customer/otp/status', 'SettingsController@getOtpStatus')->name('user.otp.status')->middleware('can:manage_senders')->middleware('can:manage_application_settings');
                Route::post('/cache', 'SettingsController@cacheSettings')->name('cache');

                Route::put('/role/create','SettingsController@permissionStore')->name('role.create')->middleware('can:manage_application_settings');
                Route::put('/permission/update','SettingsController@permissionUpdate')->name('permission.update')->middleware('can:manage_application_settings');
                Route::get('/staff/role/delete','SettingsController@roleDelete')->name('staff.role.delete')->middleware('can:manage_application_settings');
            });
                //            For Database Backup
            Route::get('/db-backup', 'SettingsController@dbBackupList')->name('db.backup')->middleware('can:manage_DB_backup');
            Route::get('/download/db-backup', 'SettingsController@downloadDbBackup')->name('download.db.backup')->middleware('can:manage_DB_backup');


            Route::group(['as' => 'ticket.', 'prefix' => 'ticket'], function () {
                Route::get('/', 'TicketController@index')->name('index')->middleware('can:manage_ticket');
                Route::get('/get-all', 'TicketController@show')->name('get.all')->middleware('can:manage_ticket');
                Route::post('/store', 'TicketController@store')->name('store')->middleware('can:manage_ticket');
                Route::get('/reply', 'TicketController@reply')->name('reply')->middleware('can:manage_ticket');
                Route::post('/status', 'TicketController@status')->name('status')->middleware('can:manage_ticket');
                Route::get('/download', 'TicketController@documentDownload')->name('download')->middleware('can:manage_ticket');
            });


            Route::group(['as' => 'addon.', 'prefix' => 'addon'], function () {
                Route::get('/', 'AddonController@index')->name('index');
                Route::get('/import', 'AddonController@import')->name('import');
                Route::post('/import', 'AddonController@importPost')->name('import');
                Route::get('/get/all', 'AddonController@getAll')->name('get.all');
                Route::delete('/uninstall', 'AddonController@uninstall')->name('uninstall');
                Route::post('/change-status', 'AddonController@changeStatus')->name('change-status');

            });

            Route::group(['as' => 'page.', 'prefix' => 'page'], function () {
                Route::get('/all', 'PageController@getAll')->name('get.all');
            });
            Route::resource('/faq', 'FAQController');
            Route::get('/get-all/faq', 'FAQController@getAll')->name('get.all.faq');
            Route::group(['as' => 'sender.', 'prefix' => 'sender'], function () {
                Route::get('/all', 'SenderIdController@getAll')->name('get.all')->middleware('can:manage_senders');
                Route::post('/requests/response', 'SenderIdController@sender_id_request')->name('requests.response')->middleware('can:manage_senders');
                Route::get('/requests', 'SenderIdController@sender_id_approved')->name('requests')->middleware('can:manage_senders');
                Route::get('/requests/get', 'SenderIdController@sender_id_get_requests')->name('get.requests')->middleware('can:manage_senders');
                Route::post('/remove-sender-id', 'SenderIdController@removeSenderId')->name('senderId.remove')->middleware('can:manage_senders');
                Route::post('/sender-id-setting', 'SenderIdController@setPrice')->name('sender_id.setting')->middleware('can:manage_senders');
                // Route::get('/sender-id/details/{id}', 'SenderIdController@details')->name('sec.senderd.details');
                Route::get('/sender-id/download/{sender_id}', 'SenderIdController@downloadPdf')->name('detail.download')->middleware('can:manage_senders');
                Route::get('/sender-id/pdf/content', 'SenderIdController@pdfContent')->name('pdf.content')->middleware('can:manage_senders');
                Route::post('/sender-id/pdf/content/save', 'SenderIdController@pdfContentSave')->name('pdf.content.save')->middleware('can:manage_senders');
                Route::get('/sec/senderid/details/{id}', 'SenderIdController@details')->name('sec.details')->middleware('can:manage_senders');
                Route::get('/get/all/headerid', 'SenderIdController@getAllheaderid')->name('get.all.headerid')->middleware('can:manage_senders');
                Route::get('/get/all/headerid/requests', 'SenderIdController@getAllheaderidrequests')->name('get.all.headerid.requests')->middleware('can:manage_senders');
                Route::get('/headerid', 'SenderIdController@headerId')->name('headerid')->middleware('can:manage_senders');
                Route::get('/headerId/request', 'SenderIdController@headerIdRequest')->name('headerId.request')->middleware('can:manage_senders');
                Route::post('/request/headerId/approve', 'SenderIdController@header_id_request')->name('request.headerId.approve')->middleware('can:manage_senders');
            });

            Route::group(['as' => 'page.', 'prefix' => 'page'], function () {
                Route::get('/all', 'PageController@getAll')->name('get.all');
            });
            Route::resource('/faq', 'FAQController')->middleware('can:manage_site_settings');
            Route::get('/get-all/faq', 'FAQController@getAll')->name('get.all.faq')->middleware('can:manage_site_settings');

            Route::group(['as' => 'subscribe.', 'prefix' => 'subscribe'], function () {
                Route::get('/index','SubscribeController@index')->name('index')->middleware('can:manage_subscribers');
                // Route::post('/store','SubscribeController@subscribe_store')->name('subscribe.store');
            });

            Route::get('/user/message/index','UserMessageController@index')->name('user.message.index')->middleware('can:manage_user_message');
            // Route::post('/store','UserMessageController@store')->name('user.message.store');

            Route::get('/template','TemplateController@index')->name('template')->middleware('can:manage_site_settings');
            Route::post('/template/store','TemplateController@store')->name('template.store')->middleware('can:manage_site_settings');
            Route::get('/theme/customize','TemplateController@theme')->name('theme.customize')->middleware('can:manage_site_settings');
            Route::post('/theme/customize/store','TemplateController@themeStore')->name('theme.customize.store')->middleware('can:manage_site_settings');
            Route::get('/partner/image/delete','TemplateController@paymentPartnerImage')->name('partner.image.delete')->middleware('can:manage_site_settings');


            //    Became Seller
            Route::get('/verification/list', 'BecameSellerController@index')->name('became.seller.list')->middleware('can:manage_reseller_verification');
            Route::get('/verification/seller/{id}', 'BecameSellerController@details')->name('became.seller.details')->middleware('can:manage_reseller_verification');
            Route::post('/verification/seller/status', 'BecameSellerController@status')->name('became.seller.status')->middleware('can:manage_reseller_verification');
            Route::get('/download/seller/document', 'BecameSellerController@downloadDocument')->name('download.seller.document')->middleware('can:manage_reseller_verification');

            //            TopUp Request
            Route::get('/top-up/request', 'TopUpController@request')->name('topup.request')->middleware('can:manage_topup_request');
            Route::get('/getall/top-up/request', 'TopUpController@getAllRequest')->name('get.all.topup.request')->middleware('can:manage_topup_request');
            Route::post('/top-up/request/status', 'TopUpController@requestStatus')->name('topup.request.status')->middleware('can:manage_topup_request');

            //            Domain Request
            Route::get('/domain/request', 'DomainController@index')->name('domain.request')->middleware('can:manage_domains');
            Route::delete('/domain/delete/{id}', 'DomainController@delete')->name('domain.delete')->middleware('can:manage_domains');
            Route::post('/domain/status', 'DomainController@status')->name('domain.status')->middleware('can:manage_domains');
            Route::get('/get-all/domain/request', 'DomainController@getAll')->name('getall.domain.request')->middleware('can:manage_domains');

            Route::get('/getall/notice', 'NoticeController@getAll')->name('get.all.notice')->middleware('can:manage_notice');
            Route::resource('/notice', 'NoticeController')->middleware('can:manage_notice');


            //        TopUp    Reports
            Route::get('/transactions', 'ReportController@transactions')->name('transactions')->middleware('can:manage_reports');
            Route::get('/get/all/transactions', 'ReportController@getAllTransactions')->name('get.all.transactions')->middleware('can:manage_reports');
            //        Message    Reports
            Route::get('/message/reports', 'MessageReportController@report')->name('message.reports')->middleware('can:manage_reports');
            Route::get('/message/get/all/reports', 'MessageReportController@getAllReports')->name('message.getall.reports')->middleware('can:manage_reports');

            Route::get('/message/reports/download', 'MessageReportController@message_reports_download')->name('message.reports.download')->middleware('can:manage_reports');
            Route::get('/billing/reports', 'ReportController@billing')->name('billing.reports')->middleware('can:manage_reports');
            Route::get('/billing/get/all/reports', 'ReportController@getAllbillingReports')->name('billing.getall.reports')->middleware('can:manage_reports');
            //Dynamic Gateway
            Route::get('/get/all/gateways', 'GatewayController@getAll')->name('get.all.gateways')->middleware('can:manage_senders');
            Route::resource('/gateway', 'GatewayController')->middleware('can:manage_senders');
            Route::get('/gateway/prefill/data', 'GatewayController@getPrefill')->middleware('can:manage_senders');
            Route::post('/gateway/prefill/store', 'GatewayController@storePrefillGateway')->name('gateway.prefill.store')->middleware('can:manage_senders');
            Route::post('/gateway/prefill/update', 'GatewayController@updatePrefillGateway')->name('gateway.prefill.update')->middleware('can:manage_senders');

            //Admin Coverage
            Route::get('/get/all/coverage', 'CoverageController@getAll')->name('get.all.coverage')->middleware('can:manage_plans');
            Route::resource('/coverage', 'CoverageController')->middleware('can:manage_plans');
        });
    });

});
//#endregion


//#region customer routes

//Guest customer route
Route::group(['middleware' => 'guest','maintenance_mode'], function () {
    Route::get('admin/password/reset', 'Admin\ForgotPasswordController@show_form')->name('admin.password.request');
    Route::post('admin/password/reset', 'Admin\ForgotPasswordController@sent_email')->name('admin.password.sent');
    Route::get('admin/password/reset/confirm', 'Admin\ForgotPasswordController@reset_form')->name('admin.password.reset.confirm');
    Route::post('admin/password/reset/confirm', 'Admin\ForgotPasswordController@reset_confirm')->name('admin.password.reset.confirm');
});

Route::group(['middleware' => ['guest:customer','maintenance_mode']], function () {
    Route::get('/login', ['uses' => 'Auth\CustomerLoginController@index', 'as' => 'login']);
    Route::post('/login', ['uses' => 'Auth\CustomerLoginController@authenticate', 'as' => 'authenticate']);

    Route::get('/sign-up', ['uses' => 'Auth\CustomerLoginController@sign_up', 'as' => 'signup']);
    Route::post('/sign-up', ['uses' => 'Auth\CustomerLoginController@sign_up_create', 'as' => 'signup']);

    Route::get('password/reset', 'Auth\ForgotPasswordController@show_form')->name('password.request');
    Route::post('password/reset', 'Auth\ForgotPasswordController@sent_email')->name('password.sent');
    Route::get('password/reset/confirm', 'Auth\ForgotPasswordController@reset_form')->name('password.reset.confirm');
    Route::post('password/reset/confirm', 'Auth\ForgotPasswordController@reset_confirm')->name('password.reset.confirm');

    Route::any('/inbound/{type}', ['uses' => 'InboundController@process', 'as' => 'inbound.process']);
    Route::any('/plivo/webhook/{id}', ['uses' => 'InboundController@plivoWebhook', 'as' => 'plivo.webhook']);
    Route::any('/webhook/deliver', ['uses' => 'InboundController@webhookDeliver', 'as' => 'webhook.deliver']);
    Route::get('/check/schedule', ['uses' => 'ScheduleController@process', 'as' => 'schedule.process']);
    Route::get('/verify/', ['uses' => 'Auth\CustomerLoginController@verifyView', 'as' => 'customer.verify.view']);
    Route::get('/verify/customer', ['uses' => 'Auth\CustomerLoginController@verify', 'as' => 'customer.verify']);
    Route::get('/gateway/notification', ['uses' => 'InboundController@gatewayStatus', 'as' => 'sms.gateway.status']);

    Route::any('/stripe/webhook', ['uses' => 'InboundController@stripeWebhook', 'as' => 'stripe.webhook']);
});

//Auth customer route
Route::group(['as' => 'customer.', 'middleware' => ['auth:customer', 'email.verify:customer','checkcustomer_status']], function () {

    Route::get('/logout', ['uses' => 'Auth\CustomerLoginController@logout', 'as' => 'logout']);
    Route::post('/login-as-admin', 'Auth\CustomerLoginController@loginAsAdmin')->name('login.as.admin');
    Route::get('/check/plan', function (\Illuminate\Http\Request $request){
        if (!$request->plan_id){
            return abort('404');
        }
        $data['plan']=Plan::find($request->plan_id);
        return view('customer.trigger_plan', $data);
    })->name('trigger.plan');

    Route::group(['namespace' => 'Customer'], function () {
        Route::group(['auth:customer','middleware' => ['plan.validation']], function () {
            Route::get('/dashboard', ['uses' => 'DashboardController@index', 'as' => 'dashboard'])->middleware('can:manage_dashboard');
            Route::get('/download/notice/file', ['uses' => 'DashboardController@downloadAttach', 'as' => 'download.notice.file'])->middleware('can:manage_dashboard');
            Route::get('/all/notice', ['uses' => 'DashboardController@viewAllNotices', 'as' => 'all.notices'])->middleware('can:manage_dashboard');
            Route::get('/notification/counter', ['uses' => 'DashboardController@countNotification', 'as' => 'notification.counter'])->middleware('can:manage_dashboard');
            Route::get('/clear/cache', ['uses' => 'DashboardController@clearCache', 'as' => 'clear.cache'])->middleware('can:manage_dashboard');
            Route::get('/notifications_details', ['uses' => 'DashboardController@notifications_details', 'as' => 'notifications.details'])->middleware('can:manage_dashboard');
            // User Analytics
            // Route::post('/user/browser/data', [CustomerDashboardController::class, 'store_user_browser_data'])->name('analytics.data');
            Route::post('/user/browser/data', ['uses' => 'DashboardController@store_user_browser_data', 'as' => 'store_user_browser_data'])->middleware('can:manage_dashboard');

            Route::group(['as' => 'settings.', 'prefix' => 'settings'], function () {
                Route::get('/index', ['uses' => 'SettingsController@index', 'as' => 'index'])->middleware('can:manage_settings');
                Route::post('/profile-update', ['uses' => 'SettingsController@profile_update', 'as' => 'profile_update'])->middleware('can:managemanage_settings_dashboard');
                Route::post('/update/webhook', 'SettingsController@webhook_update')->name('webhook_update_api')->middleware('can:manage_settings');
                Route::post('/password-update', ['uses' => 'SettingsController@password_update', 'as' => 'password_update'])->middleware('can:manage_settings');
                Route::post('/notification-update', ['uses' => 'SettingsController@notification_update', 'as' => 'notification_update'])->middleware('can:manage_settings');
                Route::post('/webhook/update', ['uses' => 'SettingsController@webhookUpdate', 'as' => 'webhook_update'])->middleware('can:manage_settings');
                Route::post('/data/posting', ['uses' => 'SettingsController@dataPosting', 'as' => 'data_posting'])->middleware('can:manage_settings');
                Route::put('/role/create', ['uses' => 'SettingsController@permissionStore', 'as' => 'role.create'])->middleware('can:manage_settings');
                Route::put('/role/update', ['uses' => 'SettingsController@permissionUpdate', 'as' => 'role.update'])->middleware('can:manage_settings');
                Route::get('/role/delete', ['uses' => 'SettingsController@roleDelete', 'as' => 'role.delete'])->middleware('can:manage_settings');
            });
            Route::group(['as' => 'smsbox.', 'prefix' => 'smsbox'], function () {
                //inbox
                Route::get('/inbox', 'InboxController@index')->name('inbox')->middleware('can:manage_smsbox');
                Route::post('/inbox/trash', 'InboxController@move_trash')->name('inbox.trash')->middleware('can:manage_smsbox');
                Route::post('/inbox/change-status', 'InboxController@changeStatus')->name('inbox.change-status')->middleware('can:manage_smsbox');

                //sent
                Route::get('/sent', 'SentController@index')->name('sent')->middleware('can:manage_smsbox');
                Route::post('/sent/trash', 'SentController@move_trash')->name('sent.trash')->middleware('can:manage_smsbox');

                //draft
                Route::get('/draft', 'DraftController@index')->name('draft')->middleware('can:manage_smsbox');
                Route::post('/draft/store', 'DraftController@store')->name('draft.store')->middleware('can:manage_smsbox');
                Route::post('/draft/delete', 'DraftController@delete')->name('draft.delete')->middleware('can:manage_smsbox');

                //trash
                Route::get('/trash', 'TrashController@index')->name('trash')->middleware('can:manage_smsbox');

                //compose
                Route::get('/compose', 'ComposeController@index')->name('compose')->middleware('can:manage_smsbox');
                Route::post('/compose/sent', 'ComposeController@sentCompose')->name('compose.sent')->middleware('can:manage_smsbox');
                Route::get('/compose/sms/calculate', 'ComposeController@smsCalculate')->name('compose.sms.calculate')->middleware('can:manage_smsbox');

                //overview
                Route::get('/overview', 'ComposeController@overview')->name('overview')->middleware('can:manage_smsbox');
                Route::get('/overview/get/data', 'ComposeController@overview_get_data')->name('overview.get.data')->middleware('can:manage_smsbox');
                Route::delete('/overview/data/delete', 'ComposeController@overview_data_delete')->name('overview.data.delete')->middleware('can:manage_smsbox');


                //Queue
                Route::get('/queue', 'ComposeController@queueList')->name('queue');

            });


            Route::post('/buy/number', 'NumberController@buyNumber')->name('buy.number')->middleware('can:manage_number');
            Route::group(['as' => 'numbers.', 'prefix' => 'phone-numbers'], function () {
                Route::get('/', 'NumberController@phone_numbers')->name('phone_numbers')->middleware('can:manage_number');
                Route::get('/get', 'NumberController@get_numbers')->name('get.numbers')->middleware('can:manage_number');
                Route::get('/purchase', 'NumberController@purchaseList')->name('purchase')->middleware('can:manage_number');
                Route::post('/purchase', 'NumberController@purchaseStore')->name('purchase')->middleware('can:manage_number');
                Route::post('/purchase/remove', 'NumberController@purchase_remove')->name('purchase.remove')->middleware('can:manage_number');
                Route::get('/purchase/list-get', 'NumberController@purchaseListGet')->name('purchase.list_get')->middleware('can:manage_number');
                Route::post('/update-forward', 'NumberController@updateForwardTo')->name('update-forward')->middleware('can:manage_number');


                Route::get('/purchase/bypayment', 'NumberController@purchaseUpdateForwardTo')->name('purchase.bypayment')->middleware('can:manage_number');
            });

//        WhatsApp Numbers
            Route::get('/whatsapp/numbers', 'WhatsAppNumberController@phone_numbers')->name('whatsapp.numbers');
            Route::post('/buy/whatsapp/numbers', 'WhatsAppNumberController@buyWpNumber')->name('buy.whatsapp.numbers');
            Route::get('/get/whatsapp/numbers', 'WhatsAppNumberController@get_whatsapp_numbers')->name('get.whatsapp.numbers');
            Route::get('/whatsapp/number/purchase', 'WhatsAppNumberController@purchaseList')->name('whatsapp.number.purchase');
            Route::post('/whatsapp/number/purchase', 'WhatsAppNumberController@purchaseStore')->name('whatsapp.number.purchase.store');
            Route::post('/whatsapp/number/purchase/remove', 'WhatsAppNumberController@purchase_remove')->name('whatsapp.number.purchase.remove');
            Route::get('/whatsapp/number/purchase/list-get', 'WhatsAppNumberController@wpNumberPurchaseListGet')->name('whatsapp.number.purchase.list_get');
            Route::post('/whatsapp/number/update-forward', 'WhatsAppNumberController@updateForwardTo')->name('whatsapp.number.update-forward');

//            API Token
            Route::get('/authorization/token/create', 'AuthorizationController@index')->name('authorization.token.create');
            Route::post('/authorization/token/store', 'AuthorizationController@store')->name('authorization.token.store');
            Route::post('/authorization/token/recreate', 'AuthorizationController@recreate')->name('authorization.token.recreate');


            //Contacts
            Route::resource('/contacts', 'ContactController')->middleware('can:manage_contacts');
            Route::group(['as' => 'contact.', 'prefix' => 'contact'], function () {
                Route::get('/get', 'ContactController@getAll')->name('get.all')->middleware('can:manage_contacts');
                Route::get('/search', 'ContactController@search')->name('get.search')->middleware('can:manage_contacts');
                Route::get('/import/contacts/create', 'ContactController@import_contacts')->name('import.contacts')->middleware('can:manage_contacts');
                Route::post('/import/contacts/show', 'ContactController@import_contacts_show')->name('import.contacts.show')->middleware('can:manage_contacts');
                Route::post('/import/contacts/store', 'ContactController@import_contacts_store')->name('import.contacts.store')->middleware('can:manage_contacts');
            });
            Route::get('/opt-out/numbers', [\App\Http\Controllers\Customer\ContactController::class,'otpNumbers'])->name('opt.out.number')->middleware('can:manage_contacts');
            Route::get('/get/all/opt-out/numbers', [\App\Http\Controllers\Customer\ContactController::class,'getAllOtpNumbers'])->name('get.all.opt.out.number')->middleware('can:manage_contacts');
            Route::get('/get/all/opt-out/export', [\App\Http\Controllers\Customer\ContactController::class,'exportOtpNumbers'])->name('get.all.opt.out.export')->middleware('can:manage_contacts');
//From Group
            Route::resource('/from-group', 'FromGroupController')->middleware('can:manage_number');
            Route::get('/get/all/from-group', 'FromGroupController@show')->name('get.all.from.group')->middleware('can:manage_number');
// DLT Template
        Route::group(['middleware' => ['auth', 'checkdlt_access']], function () {
            Route::get('/dlt/template', 'DLTTemplateController@index')->name('dlt.template');
            Route::get('/dlt/template/create', 'DLTTemplateController@create')->name('dlt.template.create');
            Route::post('/dlt/template/store', 'DLTTemplateController@store')->name('dlt.template.store');
            Route::get('/get/all/dlt/template/', 'DLTTemplateController@getAll')->name('get.all.dlt.template');
            Route::get('/dlt/template/edit/{id}', 'DLTTemplateController@edit')->name('dlt.template.edit');
            Route::put('/dlt/template/update/{id}', 'DLTTemplateController@update')->name('dlt.template.update');
            Route::delete('/dlt/template/destroy/{id}', 'DLTTemplateController@destroy')->name('dlt.template.destroy');
            Route::get('/check/dlt/template/name', 'DLTTemplateController@checkTemplateName')->name('check.dlt.template.name');
            Route::post('/dlt/import/template/store', 'DLTTemplateController@import_store')->name('dlt.import.template.store');
            Route::get('/headerid/request', 'DLTTemplateController@headerIdRequest')->name('headerid.request');
            Route::post('/headerid/request/store', 'DLTTemplateController@headerIdRequestStore')->name('headerid.request.store');
            Route::get('/get/all/headerid/request/', 'DLTTemplateController@getAllheaderIdRequest')->name('get.all.headerid.request');
            Route::put('/headerid/request/update/{header_id}', 'DLTTemplateController@updateheaderIdRequest')->name('headerid.request.update');
        });
//        Chat Response
            Route::get('/chat/response/', 'ChatResponseController@index')->name('chat.response')->middleware('can:manage_chat');
            Route::get('/get/all/chat/response/', 'ChatResponseController@getAll')->name('get.all.chat.response')->middleware('can:manage_chat');
            Route::post('/chat/response/store', 'ChatResponseController@store')->name('chat.response.store')->middleware('can:manage_chat');
            Route::post('/chat/response/update', 'ChatResponseController@update')->name('chat.response.update')->middleware('can:manage_chat');
            Route::get('/chat/response/delete', 'ChatResponseController@delete')->name('chat.response.delete')->middleware('can:manage_chat');


            //Groups
            Route::resource('/groups', 'GroupController')->middleware('can:manage_group');
            Route::get('/get/all/staff', [\App\Http\Controllers\Customer\StaffController::class,'getAll'])->name('get.all.staff')->middleware('can:manage_staff');
            Route::resource('/staff', 'StaffController')->middleware('can:manage_staff');
            Route::group(['as' => 'group.', 'prefix' => 'group'], function () {
                Route::get('/get', 'GroupController@getAll')->name('get.all')->middleware('can:manage_group');
                Route::post('/bulk/delete', 'GroupController@bulkDelete')->name('bulk.delete')->middleware('can:manage_group');
                Route::get('/get/numbers', 'GroupController@getAllNumbers')->name('get.numbers')->middleware('can:manage_group');
                Route::get('/check/import/status', 'GroupController@checkImportStatus')->name('check.import.status')->middleware('can:manage_group');

            });
            Route::get('/export/group/contact/', 'GroupController@exportContact')->name('export.group.contact')->middleware('can:manage_group');
            Route::get('/group-records', 'GroupController@groupRecords')->name('group.records')->middleware('can:manage_group');
            Route::get('/filtered-records', 'GroupController@filteredRecord')->name('group.filter.records')->middleware('can:manage_group');
            Route::post('/new-group', 'GroupController@newGroup')->name('create.new.group')->middleware('can:manage_group');

            //Keywords
            Route::resource('/keywords', 'KeywordController')->middleware('can:manage_keyword');
            Route::group(['as' => 'keyword.', 'prefix' => 'keyword'], function () {
                Route::get('/get', 'KeywordController@getAll')->name('get.all')->middleware('can:manage_keyword');

            });

            Route::get('keyword/groups', [\App\Http\Controllers\Customer\KeywordGroupController::class, 'index'])->name('keyword.group.index')->middleware('can:manage_keyword');
            Route::post('keyword/group/store', [\App\Http\Controllers\Customer\KeywordGroupController::class, 'store'])->name('keyword.group.store')->middleware('can:manage_keyword');
            Route::delete('keyword/group/delete/{id}', [\App\Http\Controllers\Customer\KeywordGroupController::class, 'update'])->name('keyword.group.delete')->middleware('can:manage_keyword');
            Route::get('get/all/keyword/groups', [\App\Http\Controllers\Customer\KeywordGroupController::class, 'getAll'])->name('get.all.keyword.group')->middleware('can:manage_keyword');
            //SenderId
            Route::post('/buy/senderid', 'SenderIdController@buySenderId')->name('buy.sender.id')->middleware('can:manage_senders');
            Route::resource('/sender-id', 'SenderIdController')->middleware('can:manage_senders');
            Route::group(['as' => 'sender.', 'prefix' => 'sender'], function () {
                Route::get('/get', 'SenderIdController@getAll')->name('get.all')->middleware('can:manage_senders');

            });


//Campaign Reports
            Route::get('/campaign/report/', 'CampaignController@report')->name('campaign.report')->middleware('can:manage_campaign');
//        Campaign Statistic
            Route::get('/campaign/statistic/{id}', 'CampaignController@statistic')->name('campaign.statistic')->middleware('can:manage_campaign');
            //            Overview
            Route::get('/campaign/overview/{id}', 'CampaignController@overview')->name('campaign.overview')->middleware('can:manage_campaign');
            Route::get('/shortlink/url/statistic', 'CampaignController@getUrlResult')->name('shortlink.url.statistic')->middleware('can:manage_campaign');
//        SMS Template For Campaign
            Route::get('/sms-template', 'CampaignController@smsTemplate')->name('sms.template.index')->middleware('can:manage_campaign');

            Route::resource('/campaign', 'CampaignController')->middleware('can:manage_campaign');
            Route::get('/get/sms-template', 'CampaignController@getTemplate')->name('get.sms.template')->middleware('can:manage_campaign');
            Route::get('/get/campaigns', 'CampaignController@getAll')->name('get.campaings')->middleware('can:manage_campaign');
            Route::post('/campaigns/status', 'CampaignController@status')->name('campaign.status')->middleware('can:manage_campaign');
            Route::any('/campaigns/check/duplicates', 'CampaignController@checkDuplicates')->name('campaign.check.duplicate_numbers')->middleware('can:manage_campaign');


            //        Get Senders
            Route::get('/all/senders', [\App\Http\Controllers\Customer\CampaignController::class, 'allSenders'])->name('all.senders');
            Route::get('/get/capabilities/number', [\App\Http\Controllers\Customer\CampaignController::class, 'get_from_numbers'])->name('get.capabilities.numbers');
            Route::get('/campaign/check/import/status', 'CampaignController@checkImportStatus')->name('campaign.check.import.status')->middleware('can:manage_campaign');
//        sms template
            Route::post('sms/template', 'SmsTemplateController@store')->name('sms.template');
            Route::delete('sms/template/delete', 'SmsTemplateController@delete')->name('sms.template.delete');

            //Chat
            Route::group(['as' => 'chat.', 'prefix' => 'chat'], function () {
                Route::get('/index', 'ChatController@index')->name('index')->middleware('can:manage_chat');
                Route::get('/get/data', 'ChatController@get_data')->name('get.data')->middleware('can:manage_chat');
                Route::post('/label/update', 'ChatController@label_update')->name('label.update')->middleware('can:manage_chat');
                Route::get('/get/numbers', 'ChatController@get_numbers')->name('get.numbers')->middleware('can:manage_chat');
                Route::get('/get/chats', 'ChatController@get_chats')->name('get.chats');
                Route::get('/get/chat/response', 'ChatController@get_chat_response')->name('get.chat.response')->middleware('can:manage_chat');
                Route::post('/delete/chat', 'ChatController@deleteFullConversation')->name('delete')->middleware('can:manage_chat');
                Route::get('/get/new', 'ChatController@getNewChat')->name('get.new')->middleware('can:manage_chat');
                Route::post('pop/up/message', 'ChatController@pop_up_message_send')->name('pop.up.message.send')->middleware('can:manage_chat');

            });
            Route::get('/search/contacts', 'ChatController@findUser')->name('search.contacts');

            //Get Campaign Staffs
            Route::get('/get/campaign/staffs', 'ChatController@getCampaignStaffs')->name('get.campaign.staffs');
            Route::post('/staffs/assign/in/campaign', 'ChatController@assignStaffInContact')->name('staff.assign.in.campaign');
            //Staff Message View Access
            Route::post('/access/staff/message/view/', 'SettingsController@accessStaffViewMessage')->name('access.staff.message.view');
            //Flag Contact
            Route::post('/flag/contact', 'ChatController@flaggedContact')->name('flag.contact');
            //Delete Contact Staff
            Route::get('/delete/contact.staff', 'ChatController@deleteContactStaff')->name('delete.contact.staff');
            //Count Message & Channel
            Route::get('/message/counter', 'ChatController@messageCount')->name('message.counter');
            //Conversation Moved To Trash
            Route::post('/message/move/trash', 'ChatController@trashContact')->name('message.move.trash');
            Route::post('/remove/trash/contact', 'ChatController@removeTrashContact')->name('remove.trash.contact');

            Route::post('/exception/', 'ChatController@exception')->name('exception');
            Route::post('/add/new/contact', 'ChatController@addNewContact')->name('add.new.contact');
            Route::post('/send/contact/data', 'ChatController@sendContactInfo')->name('send.contact.data');

            Route::resource('/label', 'LabelController')->middleware('can:manage_contacts');
            Route::get('/get/all/labels', 'LabelController@getAll')->name('get.all.labels')->middleware('can:manage_contacts');
            Route::group(['as' => 'ticket.', 'prefix' => 'ticket'], function () {
                Route::get('/', 'TicketController@index')->name('index')->middleware('can:manage_ticket');
                Route::post('/store', 'TicketController@store')->name('store')->middleware('can:manage_ticket');
                Route::get('/get-all', 'TicketController@show')->name('get.all')->middleware('can:manage_ticket');
                Route::get('/details', 'TicketController@details')->name('details')->middleware('can:manage_ticket');
                Route::post('/reply', 'TicketController@reply')->name('reply')->middleware('can:manage_ticket');
                Route::get('/download', 'TicketController@documentDownload')->name('download')->middleware('can:manage_ticket');

                Route::get('/sub', 'TicketController@subindex')->name('index.sub')->middleware('can:manage_ticket');
                Route::get('/sub/get-all', 'TicketController@subshow')->name('get.all.sub')->middleware('can:manage_ticket');
                Route::get('/sub/details', 'TicketController@subdetails')->name('details.sub')->middleware('can:manage_ticket');
                Route::post('/sub/reply', 'TicketController@replysub')->name('reply.sub')->middleware('can:manage_ticket');
            });

            Route::resource('/campaign', 'CampaignController')->middleware('can:manage_campaign');
            Route::get('/get/sms-template', 'CampaignController@getTemplate')->name('get.sms.template')->middleware('can:manage_campaign');
            Route::get('/get/campaigns', 'CampaignController@getAll')->name('get.campaings')->middleware('can:manage_campaign');
            Route::post('/campaigns/status', 'CampaignController@status')->name('campaign.status')->middleware('can:manage_campaign');

//        sms template
            Route::post('sms/template', 'SmsTemplateController@store')->name('sms.template');
            Route::delete('sms/template/delete', 'SmsTemplateController@delete')->name('sms.template.delete');

            //download sample
            Route::get('/download/sample/{type}', 'SettingsController@downloadSample')->name('download.sample');
            Route::post('/otp/settings', 'SettingsController@otpSettings')->name('opt.settings');
            Route::post('/smtp/settings', 'SettingsController@smtp_update')->name('smtp.settings');
            //            Email Template
            Route::post('/settings/email/template', [\App\Http\Controllers\Customer\SettingsController::class,'templateStore'])->name('settings.email.template');

            //Inbound Setting
            Route::post('/from/inb/settings', 'SettingsController@inbound_settings')->name('inbound.settings');



            //          Customer  Reports
            Route::get('/transactions', 'ReportController@transactions')->name('transactions')->middleware('can:manage_reports');
            Route::get('/get/all/transactions', 'ReportController@getAllTransactions')->name('get.all.transactions')->middleware('can:manage_reports');
            Route::get('/message/reports', 'ReportController@message_report')->name('message.reports')->middleware('can:manage_reports');
            Route::get('/get/all/messages/report', 'ReportController@getAllReports')->name('get.all.messages.report')->middleware('can:manage_reports');
            Route::get('/message/reports/download', 'ReportController@message_reports_download')->name('download.messages.report')->middleware('can:manage_reports');


            //reseller
            Route::group(['middleware' => ['auth:customer', 'verify.seller:customer']], function () {
                Route::get('resellers', [\App\Http\Controllers\Customer\ResellerController::class, 'index'])->name('reseller.index');
                // Route::get('reseller/plans', [\App\Http\Controllers\Customer\ResellerController::class,'plan'])->name('reseller.plan');

// Reseller Plan
                Route::get('get/all/plans', 'ResellerPlanController@getAll')->name('get.all.plans');
                Route::get('/plans/requests', 'ResellerPlanController@requests')->name('plans.requests');
                Route::get('/plans/requests/get', 'ResellerPlanController@get_requests')->name('get.plans.requests');
                Route::resource('/plans', 'ResellerPlanController');

                //Reseller Customer
                Route::post('/change-plan', 'ResellerCustomerController@changePlan')->name('plan.change');

                Route::get('/all/reseller-customers', 'ResellerCustomerController@getAll')->name('get.all.reseller.customers');
// Number
                Route::post('/reseller-customer/assign-number', 'ResellerCustomerController@assignNumber')->name('reseller.customer.number.assign');
                Route::post('/reseller-customer/remove-number', 'ResellerCustomerController@removeNumber')->name('reseller.customer.number.remove');
                // SenderID
                Route::post('/reseller-customer/sender-id', 'ResellerCustomerController@senderId')->name('reseller.customer.senderId');
                Route::get('/resellers', 'ResellerCustomerController@reseller')->name('reseller');
                Route::resource('/reseller-customers', 'ResellerCustomerController');
//Subtract
                Route::get('get/info', 'ResellerCustomerController@getCustomerInfo')->name('get.info');
                Route::post('/credit/subtract', 'ResellerCustomerController@subtract')->name('credit.subtract');

                //                Edit Current Plan
                Route::get('/plan/edit/{customer}', 'ResellerCustomerController@editCustomerPLan')->name('current.plan.edit');
                Route::post('/plan/update/{customer}', 'ResellerCustomerController@updateCustomerPLan')->name('current.plan.update');
//                Get Plan
                Route::get('/get/masterreseller/plans', 'ResellerCustomerController@getPlan')->name('get.masterreseller.plans');

                //Reseller Customer Login As
                Route::post('/reseller/customer/loginas', 'ResellerCustomerController@loginAs')->name('reseller.customer.loginas');
                Route::post('/reseller/customer/loginas', 'ResellerCustomerController@loginAs')->name('reseller.customer.loginas');

                //            TopUp Request
                Route::get('/top-up/request', 'TopUpController@request')->name('topup.request');
                Route::get('/getall/top-up/request', 'TopUpController@getAllRequest')->name('get.all.topup.request');
                Route::post('/top-up/request/status', 'TopUpController@requestStatus')->name('topup.request.status');

                // Front-end template settings
                Route::get('/template', 'TemplateController@index')->name('template');
                Route::post('/template/store', 'TemplateController@store')->name('template.store');

                //Reseller  Front-end
                Route::post('/domain/store', 'DomainController@store')->name('domain.store');
                Route::get('/domain/delete', 'DomainController@delete')->name('domain.delete');


                //          Customer  Reports
                Route::get('/customer/transactions', 'CustomerReportController@transactions')->name('user.transactions')->middleware('can:manage_reports');
                Route::get('/customer/get/all/transactions', 'CustomerReportController@getAllTransactions')->name('user.get.all.transactions')->middleware('can:manage_reports');
                Route::get('/customer/message/reports', 'CustomerReportController@message_report')->name('user.message.reports')->middleware('can:manage_reports');
                Route::get('/customer/get/all/messages/report', 'CustomerReportController@getAllReports')->name('user.get.all.messages.report')->middleware('can:manage_reports');



            });

//Became A Seller
            Route::get('/became/seller', 'BecameSellerController@create')->name('became.seller');
            Route::post('/became/seller', 'BecameSellerController@store')->name('became.seller.store');

        });

        Route::group(['as' => 'billing.', 'prefix' => 'billing'], function () {
            Route::get('/', 'BillingController@index')->name('index')->middleware('can:manage_plans');
            Route::get('/change/plan', 'BillingController@changePLan')->name('change.plan')->middleware('can:manage_plans');
            Route::get('/reseller/plan', 'BillingController@resellerPlan')->name('reseller.plan')->middleware('can:manage_plans');
            Route::get('/phone-numbers', 'BillingController@phone_numbers')->name('phone_numbers')->middleware('can:manage_plans');
            Route::get('/get-numbers', 'BillingController@get_numbers')->name('get.numbers')->middleware('can:manage_plans');
            Route::post('/update', 'BillingController@update')->name('update')->middleware('can:manage_plans');
        });

        Route::post('/cancel/billing', [\App\Http\Controllers\Customer\BillingController::class, 'cancelRequest'])->name('cancel.billing.request')->middleware('can:manage_plans');
        //Dynamic Template
        Route::get('get/all/dynamic/template','DynamicTemplateController@getAll')->name('get.all.dynamic.template')->middleware('can:manage_dynamic_campaign');
        Route::get('export/dynamic/template','DynamicTemplateController@export')->name('export.dynamic.template')->middleware('can:manage_dynamic_campaign');
        Route::resource('/dynamic-template', 'DynamicTemplateController')->middleware('can:manage_dynamic_campaign');


        //Dynamic Template
        Route::get('/dynamic/campaign','DynamicCampaignController@index')->name('dynamic.campaign')->middleware('can:manage_dynamic_campaign');
        Route::get('get/all/dynamic/campaign','DynamicCampaignController@getAll')->name('get.all.dynamic.campaign')->middleware('can:manage_dynamic_campaign');
        Route::get('/dynamic/campaign/create','DynamicCampaignController@create')->name('dynamic.campaign.create')->middleware('can:manage_dynamic_campaign');
        Route::post('/import/template','DynamicCampaignController@import_template')->name('import.template')->middleware('can:manage_dynamic_campaign');
        Route::post('/dynamic/campaign/store', 'DynamicCampaignController@store')->name('dynamic.campaign.store')->middleware('can:manage_dynamic_campaign');

        // DLT Campaign
        Route::group(['middleware' => ['auth', 'checkdlt_access']], function () {
        Route::get('/dlt/campaign','DLTCampaignController@index')->name('dlt.campaign');
        Route::get('/dlt/campaign/create','DLTCampaignController@create')->name('dlt.campaign.create');
        Route::post('/dlt/campaign/store', 'DLTCampaignController@store')->name('dlt.campaign.store');
        Route::get('get/all/dlt/campaign','DLTCampaignController@getAll')->name('get.all.dlt.campaign');
        Route::delete('/dlt/campaign/delete/{campaign}','DLTCampaignController@destroy')->name('dlt.campaign.delete');
        Route::post('/dlt/campaigns/status', 'DLTCampaignController@status')->name('dlt.campaign.status');
        });
        Route::resource('/faq', 'FAQController');
        Route::get('/get-all/faq', 'FAQController@getAll')->name('get.all.faq');
        Route::group(['as' => 'subscribe.', 'prefix' => 'subscribe'], function () {
            Route::get('/index','SubscribeController@index')->name('index');
        });
        Route::resource('/page', 'PageController');
        Route::group(['as' => 'page.', 'prefix' => 'page'], function () {
            Route::get('/all', 'PageController@getAll')->name('get.all');
        });
        //Customer Coverage
        Route::get('/get/all/coverage', 'CoverageController@getAll')->name('get.all.coverage');
        Route::resource('/coverage', 'CoverageController');

        //Responders
        Route::resource('/responders', 'ResponderController')->middleware('can:manage_responders');
        Route::get('/get/all/sms/templates', 'ResponderController@getTemplates')->name('get.all.sms.templates');
        Route::post('/save/sms/template', 'ResponderController@saveTemplates')->name('save.sms.template');
        Route::group(['as' => 'responders.', 'prefix' => 'responder'], function () {
            Route::get('/get', 'ResponderController@getAll')->name('get.all')->middleware('can:manage_responders');
            Route::post('/detail/create', 'ResponderController@create_responder_details')->name('detail.create')->middleware('can:manage_responders');
            Route::post('/detail/store', 'ResponderController@detail_store')->name('detail.store')->middleware('can:manage_responders');
            Route::get('/detail/delete', 'ResponderController@delete_detail')->name('detail.delete')->middleware('can:manage_responders');

        });
        Route::get('get/responder/detail', 'ResponderController@redponder_detail')->name('get.responder.detail')->middleware('can:manage_responders');
    });
});

Route::get('/billing-credit/download/{id}', [\App\Http\Controllers\Customer\BillingController::class, 'downloadSingleCSV'])->name('billing-credit.download');

//#endregion

Route::get('/process/email', ['uses' => 'ScheduleController@processEmail', 'as' => 'email.process']);

//Db Backup
Route::get('/db/backup', ['uses' => 'ScheduleController@processDbBackup', 'as' => 'db.backup']);

Route::get('/process/upgrade', ['uses' => 'UpgradeController@process', 'as' => 'process.upgrade']);

//Route::redirect('/', route('login'));
Route::redirect('/admin', route('admin.login'));

Route::get('demo/login', [FrontController::class, 'demoLogin'])->name('demo.login');

//Route::get('{url}',['uses' => 'RouteController@index']);

Route::post('/verify/user','FrontController@verifyCode')->name('verify');

Route::get('locale/{type}', [\App\Http\Controllers\Admin\DashboardController::class, 'setLocale'])->name('set.locale');

Route::get('/webhook/voicehub/dlr', '\App\Http\Controllers\Customer\SettingsController@webhook_url')->name('webhook.url');

Route::get('/{page}','FrontController@page')->name('page');
