<?php

namespace App\Services;

class TransactionService
{
    private $tanks;

    public function initializeTanks($initialStocks)
    {
        foreach ($initialStocks as $stock) {
            $this->tanks[$stock['tank_id']] = [
                'product' => $stock['product'],
                'opening_stock' => $stock['mass_ton'],
                'total_in' => 0,
                'total_out' => 0,
            ];
        }

        return $this->tanks;
    }

    public function processTransactions($initialStocks = [], $transactions = [])
    {
        $this->initializeTanks($initialStocks);
        foreach ($transactions as $value) {
            if (in_array($value['type'], ['RECEIVE', 'PROCESS_IN'])) {
                $this->addIn($value['to_tank_id'], $value['quantity_ton']);
                continue;
            }

            if (in_array($value['type'], ['PROCESS_OUT', 'SELL'])) {
                $this->addOut($value['from_tank_id'], $value['quantity_ton']);
                continue;
            }

            if ($value['type'] == 'TRANSFER') {
                $this->addOut($value['from_tank_id'], $value['quantity_ton']);
                $this->addIn($value['to_tank_id'], $value['quantity_ton']);
            }

        }
    }

    private function addIn($tankId, $qty)
    {
        $this->tanks[$tankId]['total_in'] += $qty;
    }

    private function addOut($tankId, $qty)
    {
        $this->tanks[$tankId]['total_out'] += $qty;
    }

    public function getTankStatus()
    {
        return $this->tanks;
    }
}
