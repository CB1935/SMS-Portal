<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\MessageReport;
use App\Models\MessageLog;
use App\Models\Plan;
use App\Models\Report;
use App\Models\Transactions;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{

//  Transactions Report
    public function transactions(Request  $request){

        $data['request_data']=$request->only('main_type','sub_type','date');
        $data['customers']=Customer::orderByDesc('created_at')->get();

        return view('customer.report.transactions', $data);
    }

//getAlltransactions

    public function getAllTransactions(Request $request){


        $reports = Transactions::orderByDesc('created_at')->where('added_by', auth('customer')->user()->type)->where('customer_id', auth('customer')->user()->id);

        if($request->main_type){
            $reports = $reports->where('type', $request->main_type);
        }

        if($request->date){
            $dates= explode('-', $request->date);
            $fromDate= isset($dates[0])?$dates[0]:Carbon::now()->subDays(3);
            $toDate= isset($dates[1])?$dates[1]:Carbon::now();
            $reports = $reports->whereBetween('created_at',[$fromDate, $toDate]);
        }

//        $reports=$reports->get();


        return datatables()->of($reports)


            ->addColumn('amount', function ($q) {

                return formatNumberWithCurrSymbol($q->amount);
            })

            ->addColumn('type', function ($q) {

                return str_replace('_','-', $q->type);
            })

            ->addColumn('status', function ($q) {
                if($q->status=='paid'){
                    $type=' <span class="badge badge-success">Paid</span>';
                }else{
                    $type=' <span class="badge badge-danger">Unpaid</span>';
                }
                return $type;
            })

            ->rawColumns(['amount','status','type',])

            ->toJson();
    }


    //Message Reports
    public function message_report(Request  $request){
        $data['request_data']=$request->only('main_type','sub_type','date','destination','type');

        return view('customer.report.message_report', $data);
    }


    public function message_reports_download(Request $request)
    {
        $message_logs = $this->applyFilters(
            MessageLog::orderByDesc('created_at')->where('customer_id', auth('customer')->user()->id)->with('campaign', 'user'),
            $request
        )->get();

        $csvFileName = 'message_reports_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($message_logs) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Message ID', 'Profile Name', 'Email', 'Sending Number', 'Receiving Number', 'Status', 'Type', 'Campaign Title', 'Message', 'SMS Count', 'Character Count', 'Time', 'Date', 'Message Credit']);

            foreach ($message_logs as $log) {
                fputcsv($file, [
                    $log->id,
                    optional($log->user)->full_name,
                    optional($log->user)->email,
                    $log->from,
                    $log->to,
                    $log->status,
                    $this->resolveMessageType($log->from_type),
                    optional($log->campaign)->title ?? 'N/A',
                    $log->body,
                    $this->getSmsCount($log->body),
                    $this->getCharacterCount($log->body),
                    optional($log->created_at)->format('H:i A'),
                    optional($log->created_at)->format('d-m-Y'),
                    $log->credit_cost,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function getAllReports(Request $request){

        $message_logs = $this->applyFilters(MessageLog::orderByDesc('created_at')->where('customer_id', auth('customer')->user()->id), $request);

        return datatables()->of($message_logs)

            ->addColumn('profile', function ($q) {
                $name=$q->user->full_name;
                $email=$q->user->email;

                $profile='<div><h6 class="d-block">'.$name.'</h6><b>'.$email.'</b></div>';
                return $profile;
            })
            ->addColumn('details', function ($q) {
                $type='';

                $type = $this->resolveMessageType($q->from_type);
                $type='<h6>Type:'.$type.'</h6>';
                $title='<h6>Campaign Title:'.$q->campaign->title ?? ' N/A '.'</h6>';
                $date='<h6>Date:'.formatDate($q->created_at).'</h6>';

                return '<div>'.$type.$title.$date.'</div>';
            })
            ->addColumn('status', function ($q) {
                $status='';
                if($q->status=='failed'){
                    $status='<span class="badge badge-danger">Failed</span>';
                }else if ($q->status=='pending'){
                    $status='<span class="badge badge-warning">Pending</span>';
                }else{
                    $status='<span class="badge badge-success">Succeed</span>';
                }
                return $status;
            })
            // ->addColumn('title_sms', function ($q) {

            //     return $q->campaign->title ?? 'N/A';
            // })
            ->addColumn('body', function ($q) {

                return $q->body;
            })
            ->addColumn('characters_count', function ($q) {
                return $this->getCharacterCount($q->body);
            })
            ->addColumn('total', function ($q) {
                return $this->getSmsCount($q->body);
            })

            ->rawColumns(['profile','details','status'])

            ->toJson();
    }


    protected function applyFilters($message_logs, Request $request)
    {
        if ($request->destination) {
            $message_logs = $message_logs->where('status', $request->destination);
        }

        if ($request->filled('date')) {
            [$fromDate, $toDate] = $this->parseDateRange($request->date);
            $message_logs = $message_logs->whereBetween('created_at', [$fromDate, $toDate]);
        }

        if ($request->type) {
            $message_logs = $message_logs->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $message_logs = $message_logs->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhere('from', 'like', "%{$search}%")
                    ->orWhere('to', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('campaign', function ($campaignQuery) use ($search) {
                        $campaignQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        return $message_logs;
    }

    protected function parseDateRange(string $dateRange): array
    {
        $dates = array_map('trim', explode(' - ', $dateRange));
        $fromDate = Carbon::parse($dates[0] ?? Carbon::now()->subDays(3))->startOfDay();
        $toDate = Carbon::parse($dates[1] ?? Carbon::now())->endOfDay();

        return [$fromDate, $toDate];
    }

    protected function getCharacterCount(?string $messageBody): int
    {
        return mb_strlen($messageBody ?? '', 'UTF-8');
    }

    protected function getSmsCount(?string $messageBody): int
    {
        $messageBody = $messageBody ?? '';
        $characters = $this->getCharacterCount($messageBody);

        if ($characters === 0) {
            return 0;
        }

        if (strlen($messageBody) != strlen(utf8_decode($messageBody))) {
            return $characters > 70 ? (int) ceil($characters / 70) : 1;
        }

        return $characters > 155 ? (int) ceil($characters / 155) : 1;
    }

    protected function resolveMessageType(?string $fromType): string
    {
        if ($fromType == 'sms') {
            return 'SMS';
        }

        if ($fromType == 'whatsapp') {
            return 'Whatsapp';
        }

        if ($fromType == 'sender_id') {
            return 'Sender Id';
        }

        return (string) $fromType;
    }
}
