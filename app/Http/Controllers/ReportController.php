<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTransactionRequest;
use App\Services\FileService;
use App\Services\TransactionService;

class ReportController extends Controller
{
    protected $trxService;

    protected $fileService;

    public function __construct(TransactionService $trxService, FileService $fileService)
    {
        $this->trxService = $trxService;
        $this->fileService = $fileService;
    }

    public function process(CreateTransactionRequest $request)
    {
        try {
            $data = $request->validated();
            dd($data);
            $transactions = $request->transactions;
            $this->trxService->processTransactions($request->initial_stock, $transactions);
            $response = [
                'status' => true,
                'report_date' => $request->report_date,
                'tank_summaries' => $this->trxService->calculateClosing($request->final_physical_stock),
                'production_summary' => $this->trxService->calculateYield($transactions),
                'transaction_summary' => $this->trxService->calculateTransactionSummary($transactions),
            ];

            $output = $this->fileService->writeOutputFile($response);

            return response()->download($output['filePath'], $output['fileName'], [
                'Content-Type' => 'application/json',
            ])->deleteFileAfterSend(false); // true -> remove file after download
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->getMessage(),
            ], 500);
        }
    }
}
