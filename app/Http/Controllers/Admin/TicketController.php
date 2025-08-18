<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\TicketDescription;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdminActivity;
use Response;
use App\Models\Notification;
use App\Events\SendMail;

class TicketController extends Controller
{
    public function index()
    {

        return view('admin.ticket.index');
    }

    public function show()
    {
        $userfirst = User::first();
        $customers = $userfirst->tickets()->select(['id', 'subject','customer_id','status'])->orderByDesc('created_at');
        return datatables()->of($customers)
            ->addColumn('description', function ($q) {
                $ticketDesc=TicketDescription::where('ticket_id', $q->id)->first();
                $desc= substr($ticketDesc->description, 0,25);
                return $ticketDesc->description;
            })
            ->addColumn('customer_id', function ($q) {
                $customer = Customer::where('id', $q->customer_id)->first();
                $name = isset($customer) && isset($customer->first_name) ? $customer->first_name : '';
                return $name;
            })
            ->addColumn('status', function ($q) {
                if ($q->status=='pending'){
                    return '<button type="button" class="btn light btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                Pending
                               </button>
                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                     <button data-message="Are you sure, you want to open this ticket?" data-action=' . route('admin.ticket.status', ['id' => $q->id, 'status' => 'open']) . '
                                        data-input={"_method":"post"} data-toggle="modal" data-target="#modal-confirm" class="dropdown-item">
                                                    Open
                                     </button>
                                     <button data-message="Are you sure, you want to processing this ticket?" data-action=' . route('admin.ticket.status', ['id' => $q->id, 'status' => 'processing']) . '
                                        data-input={"_method":"post"} data-toggle="modal" data-target="#modal-confirm" class="dropdown-item">
                                                    Processing
                                     </button>
                                </div>';
                }elseif($q->status=='open'){
                    return '<button type="button" class="btn light btn-sm btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                Open
                               </button>
                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                     <button data-message="Are you sure, you want to processing this ticket?" data-action=' . route('admin.ticket.status', ['id' => $q->id, 'status' => 'processing']) . '
                                        data-input={"_method":"post"} data-toggle="modal" data-target="#modal-confirm" class="dropdown-item">
                                                    Processing
                                     </button>
                                </div>';
                } elseif($q->status=='processing'){
                    return '<button type="button" class="btn light btn-sm btn-success dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                Processing
                               </button>
                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                                     <button data-message="Are you sure, you want to solved this ticket?" data-action=' . route('admin.ticket.status', ['id' => $q->id, 'status' => 'solved']) . '
                                        data-input={"_method":"post"} data-toggle="modal" data-target="#modal-confirm" class="dropdown-item">
                                                    Solved
                                     </button>
                                </div>';
                }else{
                    return $q->status;
                }

            })->addColumn('action', function ($q) {
                if ($q->status=='solved'){
                    return "<a class='btn btn-sm btn-info disabled' href='#' title='Reply'><i class='fa fa-reply'></i></a> &nbsp; &nbsp;";
                }else {
                    return "<a target='_blank' class='btn btn-sm btn-info' href='" . route('admin.ticket.reply', ['id' => $q->id]) . "' title='Reply'><i class='fa fa-reply'></i></a> &nbsp; &nbsp;";
                }
            })->rawColumns(['description','customer_id','status','action'])->toJson();
    }

    public function store(Request $request)
    {
        $userfirst = User::first();
        $admin = $userfirst;
        $ticket = Ticket::where('id', $request->id)->where('admin_id', $admin->id)->firstOrFail();
        $customer = Customer::where('id',$ticket->customer_id)->first();

        $data['admin']=$admin;
        $ticket_description = new TicketDescription();

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('/uploads'), $imageName);
            $ticket_description->document = $imageName;
        }

        $ticket_description->ticket_id = $ticket->id;
        $ticket_description->description = $request->description;
        $ticket_description->sender =$admin->admin_id;
        $ticket_description->receiver = $ticket->customer_id;
        $ticket_description->sent_status = 'admin';
        $ticket_description->save();
        // $template = EmailTemplate::where('type','ticket')->first();
        $template = get_email_template('ticket');
            if ($template) {
                $templateBody = str_replace('{customer_name}', $customer->first_name . ' ' . $customer->last_name, $template->body);
                $templateBody = str_replace('{message}', $request->description, $templateBody);
                SendMail::dispatch($customer->email, $template->subject, $templateBody);
            }

        $notification = new Notification();
        $notification->customer_id = $customer->id;
        $notification->subject = $template->subject;
        $notification->details = $templateBody;
        $notification->save();

        $user = auth()->user();

        if ($user->type == 'staff') {

            $hasPermission = $user->hasPermissionTo('manage_ticket');
            if ($hasPermission) {
                $adminActivity = new AdminActivity();
                $adminActivity->admin_id = $user->id;
                $adminActivity->role_id = $user->role_id;
                $adminActivity->name = $user->name;
                $adminActivity->model = 'Ticket';
                $adminActivity->model_id = $ticket->id;
                $adminActivity->action_type = 'reply';

                $adminActivity->details = "Ticket reply #{$ticket->id}, TicketDescription #{$request->ticket_description} {$ticket_description->description}";

                $adminActivity->save();
            }
        }

        return redirect()->route('admin.ticket.reply', ['id' => $ticket->id]);
    }

    public function reply(Request $request)
    {
        $customer = auth('customer')->user();
        $userfirst = User::first();

       $data['admin'] = $userfirst;
        $data['ticket'] =$ticket= Ticket::where('id', $request->id)->firstOrFail();

        $data['conversations'] = TicketDescription::where('ticket_id', $ticket->id)->orderBy('created_at','asc')->get();

        return view('admin.ticket.details', $data);
    }

    public function status(Request $request){

        $ticket=Ticket::where('id',$request->id)->firstOrFail();
        $ticket->status=$request->status;
        $ticket->save();

        $user = auth()->user();

        if ($user->type == 'staff') {

            $hasPermission = $user->hasPermissionTo('manage_ticket');
            if ($hasPermission) {
                $adminActivity = new AdminActivity();
                $adminActivity->admin_id = $user->id;
                $adminActivity->role_id = $user->role_id;
                $adminActivity->name = $user->name;
                $adminActivity->model = 'Ticket';
                $adminActivity->model_id = $ticket->id;
                $adminActivity->action_type = 'request_response';

                $adminActivity->details = "Request Ticket #{$ticket->id} has {$request->status}";

                $adminActivity->save();
            }
        }

        return redirect()->back()->with('success', trans('admin.message.status_changes'));
    }

    public function documentDownload(Request $request)
    {
        $ticketDescription = TicketDescription::where('id',$request->id)->where('document',$request->file)->firstOrFail();
        $filepath = public_path('uploads/') . "$ticketDescription->document";

        return Response::download($filepath);
    }

}
