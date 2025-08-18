<?php

namespace App\Http\Controllers\Customer;

use App\Events\SendMail;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketDescription;
use Illuminate\Http\Request;
use Response;
use App\Models\Notification;

class TicketController extends Controller
{
    public function index()
    {
        return view('customer.ticket.index');
    }

    public function show()
    {
        $customers = auth('customer')->user()->tickets()->select(['id', 'subject', 'status']);
        return datatables()->of($customers)
            ->addColumn('description', function ($q) {
                $ticketDesc=TicketDescription::where('ticket_id', $q->id)->first();
                $desc= substr($ticketDesc->description, 0,25);
                return $desc;
            })
            ->addColumn('action', function ($q) {
                return "<a target='_blank' class='btn btn-sm btn-info' href='" . route('customer.ticket.details', ['id'=>$q->id]) . "' title='Reply'><i class='fa fa-reply'></i></a> &nbsp; &nbsp;";
            })
            ->rawColumns(['action'])
            ->toJson();
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'description' => 'required'
        ]);

        $user = auth('customer')->user();

        $ticket = new Ticket();
        $ticket->subject = $request->subject;
        $ticket->admin_id = $user->admin_id;
        $ticket->status = 'pending';
        $ticket->customer_id = $user->id;
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('/uploads'), $imageName);
            $ticket->document = $imageName;
        }
        $ticket->save();

        $ticket_description = new TicketDescription();
        $ticket_description->ticket_id = $ticket->id;
        $ticket_description->description = $request->description;
        $ticket_description->sender = $user->id;
        $ticket_description->sent_status = 'sent';
        $ticket_description->save();

        /*$template = EmailTemplate::where('type','ticket')->first();
        if ($template) {
            $template = str_replace('{customer_name}', $user->first_name, $template->body);
            $template = str_replace('{message}', $request->description, $template->body);
            SendMail::dispatch($user->email, $template->subject, $template);
        }*/
        $userFirst = User::first();
        if ($ticket_description) {
            $templateBody = $request->description;
            $mail_host=get_settings('mail_host');
            $mail_port=get_settings('mail_port');
            if ($mail_host && $mail_port) {
                SendMail::dispatch($userFirst->email, $subject, $templateBody);
            }
        }

        $notification = new Notification();
        $notification->customer_id = $user->id;
        $notification->subject = $request->subject;
        $notification->details = $templateBody;
        $notification->save();

        return redirect()->route('customer.ticket.index')->with('success', trans('customer.messages.ticket_submitted'));
    }

    public function details(Request $request)
    {
        $data['customer']=$customer = auth('customer')->user();
        $data['ticket'] = $ticket = Ticket::where('customer_id', $customer->id)->where('id', $request->id)->firstOrFail();

        $data['conversations'] = TicketDescription::where('ticket_id', $ticket->id)->get();

        return view('customer.ticket.details', $data);
    }


    public function reply(Request $request)
    {
        $customer = auth('customer')->user();
        $ticket = Ticket::where('id', $request->id)->where('customer_id', $customer->id)->firstOrFail();

        $ticket_description = new TicketDescription();

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('/uploads'), $imageName);
            $ticket_description->document = $imageName;
        }

        $ticket_description->ticket_id = $ticket->id;
        $ticket_description->description = $request->description;
        $ticket_description->sender = $ticket->customer_id;
        $ticket_description->receiver = $ticket->admin_id;
        $ticket_description->sent_status = 'customer';
        $ticket_description->save();

    /*    $template = EmailTemplate::where('type','ticket')->first();
        if ($template) {
            $template = str_replace('{customer_name}', $customer->first_name, $template->body);
            $template = str_replace('{message}', $request->description, $template->body);
            SendMail::dispatch($customer->email, $template->subject, $template);
        }*/
        $userFirst = User::first();
        if ($ticket_description) {
            $templateBody = $request->description;
            SendMail::dispatch($userFirst->email, $ticket->subject, $templateBody);
        }

        $notification = new Notification();
        $notification->customer_id = $customer->id;
        $notification->subject = $ticket->subject;
        $notification->details = $templateBody;
        $notification->save();

        return redirect()->route('customer.ticket.details', ['id' => $ticket->id]);
    }

    public function documentDownload(Request $request)
    {
        $ticketDescription = TicketDescription::where('id',$request->id)->where('document',$request->file)->firstOrFail();
        $filepath = public_path('uploads/') . "$ticketDescription->document";

        return Response::download($filepath);
    }




    public function subindex()
    {
        return view('customer.ticket.sub_index');
    }

    public function subshow()
    {
        $customer = auth('customer')->user();
        $tickets = Ticket::where('admin_id',$customer->id)->get();
        return datatables()->of($tickets)
            ->addColumn('description', function ($q) {
                $ticketDesc=TicketDescription::where('ticket_id', $q->id)->first();
                $desc= substr($ticketDesc->description, 0,25);
                return $desc;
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

            })
            ->addColumn('action', function ($q) {
                return "<a target='_blank' class='btn btn-sm btn-info' href='" . route('customer.ticket.details.sub', ['id'=>$q->customer_id]) . "' title='Reply'><i class='fa fa-reply'></i></a> &nbsp; &nbsp;";
            })
            ->rawColumns(['action','status'])
            ->toJson();
    }

    public function subdetails(Request $request)
    {
        $data['customer']=$customer = auth('customer')->user();
        $data['ticket'] = $ticket = Ticket::where('customer_id', $request->id)->where('admin_id', $customer->id)->firstOrFail();

        $data['conversations'] = TicketDescription::where('ticket_id', $ticket->id)->get();

        return view('customer.ticket.sub_details', $data);
    }

    public function replysub(Request $request)
    {
        $customer = auth('customer')->user();
        $ticket = Ticket::where('id', $request->id)->where('admin_id', $customer->id)->firstOrFail();

        $ticket_description = new TicketDescription();

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $imageName = time() . '.' . $file->extension();
            $file->move(public_path('/uploads'), $imageName);
            $ticket_description->document = $imageName;
        }

        $ticket_description->ticket_id = $ticket->id;
        $ticket_description->description = $request->description;
        $ticket_description->sender = $ticket->customer_id;
        $ticket_description->receiver = $ticket->admin_id;
        $ticket_description->sent_status = 'admin';
        $ticket_description->save();


        return redirect()->route('customer.ticket.details.sub', ['id' => $ticket->customer_id]);
    }
}
