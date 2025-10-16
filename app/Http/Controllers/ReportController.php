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
            $request->validated();
            $data = $this->fileService->uploadFile($request)['data_preview'];
           
            $transactions = $data['transactions'];
            $this->trxService->processTransactions($data['initial_stock'], $transactions);
            $response = [
                'report_date' => $data['report_date'],
                'tank_summaries' => $this->trxService->calculateClosing($data['final_physical_stock']),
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
