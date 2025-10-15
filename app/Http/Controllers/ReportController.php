<?php

namespace App\Http\Controllers;

use App\Services\TransactionService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $trxService;

    public function __construct(TransactionService $trxService)
    {
        $this->trxService = $trxService;
    }

    public function process(Request $request)
    {
        try {
            $transactions = $request->transactions;
            $this->trxService->processTransactions($request->initial_stock, $transactions);
            return response()->json([
                'status' => true,
                'errors' => null,
                'data' => $request->report_date,
                'tank_summaries' => $this->trxService->calculateClosing($request->final_physical_stock),
                'production_summary'=> $this->trxService->calculateYield($transactions),
                'transaction_summary' => $this->trxService->calculateTransactionSummary($transactions),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }
}
