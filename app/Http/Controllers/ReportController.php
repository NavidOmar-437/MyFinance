<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function transactions(Request $request)
    {
        $validated=$request->validate([
            'start'=>['nullable','date'],
            'end'=>['nullable','date','after_or_equal:start'],
            'type'=>['nullable','in:income,expense,transfer,savings'],
        ]);
        return Transaction::with(['account','category'])
            ->where('user_id',$request->user()->id)
            ->when($validated['start']??null,fn($q,$date)=>$q->whereDate('transaction_date','>=',$date))
            ->when($validated['end']??null,fn($q,$date)=>$q->whereDate('transaction_date','<=',$date))
            ->when($validated['type']??null,fn($q,$type)=>$q->where('type',$type))
            ->orderBy('transaction_date')
            ->get();
    }

    public function index(Request $request)
    {
        $transactions=$this->transactions($request);
        $summary=[
            'income'=>(float)$transactions->where('type','income')->sum('amount'),
            'expenses'=>(float)$transactions->where('type','expense')->sum('amount'),
            'savings'=>(float)$transactions->where('type','savings')->sum('amount'),
            'count'=>$transactions->count(),
        ];
        return view('reports.index',compact('transactions','summary'));
    }

    public function pdf(Request $request)
    {
        $transactions=$this->transactions($request);
        $summary=[
            'income'=>(float)$transactions->where('type','income')->sum('amount'),
            'expenses'=>(float)$transactions->where('type','expense')->sum('amount'),
            'savings'=>(float)$transactions->where('type','savings')->sum('amount'),
        ];
        return Pdf::loadView('reports.pdf',[
            'transactions'=>$transactions,
            'summary'=>$summary,
            'user'=>$request->user(),
            'start'=>$request->input('start'),
            'end'=>$request->input('end'),
        ])->setPaper('a4','portrait')->download('myfinance-report.pdf');
    }

    public function xlsx(Request $request)
    {
        $transactions=$this->transactions($request);
        $spreadsheet=new Spreadsheet();
        $summarySheet=$spreadsheet->getActiveSheet();
        $summarySheet->setTitle('Summary');
        $summarySheet->fromArray([
            ['MyFinance Financial Summary'],
            ['User',null],
            ['Period',null],
            ['Income',(float)$transactions->where('type','income')->sum('amount')],
            ['Expenses',(float)$transactions->where('type','expense')->sum('amount')],
            ['Savings',(float)$transactions->where('type','savings')->sum('amount')],
        ],null,'A1');
        $summarySheet->setCellValueExplicit('B2',$request->user()->name,DataType::TYPE_STRING);
        $summarySheet->setCellValueExplicit('B3',$request->input('start','All time').' - '.$request->input('end','Today'),DataType::TYPE_STRING);

        $transactionSheet=$spreadsheet->createSheet();
        $transactionSheet->setTitle('Transactions');
        $transactionSheet->fromArray([['Date','Name','Type','Category','Account','Amount','Notes']],null,'A1');
        foreach($transactions as $index=>$transaction){
            $row=$index+2;
            $transactionSheet->fromArray([[
                $transaction->transaction_date->format('Y-m-d'),
                null,
                $transaction->type,
                null,
                null,
                (float)$transaction->amount,
                null,
            ]],null,'A'.$row);
            $transactionSheet->setCellValueExplicit('B'.$row,$transaction->name,DataType::TYPE_STRING);
            $transactionSheet->setCellValueExplicit('D'.$row,$transaction->category->name??'',DataType::TYPE_STRING);
            $transactionSheet->setCellValueExplicit('E'.$row,$transaction->account->name??'',DataType::TYPE_STRING);
            $transactionSheet->setCellValueExplicit('G'.$row,$transaction->notes??'',DataType::TYPE_STRING);
        }

        $writer=new Xlsx($spreadsheet);
        $filename='myfinance-report.xlsx';
        return response()->streamDownload(function()use($writer){$writer->save('php://output');},$filename,[
            'Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
