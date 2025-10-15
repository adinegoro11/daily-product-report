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

    public function calculateClosing($physicalStocks)
    {
        foreach ($this->tanks as $tankId => $data) {
            $physical = collect($physicalStocks)->firstWhere('tank_id', $tankId);
            $calc = $data['opening_stock'] + $data['total_in'] - $data['total_out'];
            $loss = round($calc - $physical['mass_ton'], 2);
            $result[] = [
                'tank_id' => $tankId,
                'product' => $data['product'],
                'opening_stock' => $data['opening_stock'],
                'total_in' => $data['total_in'],
                'total_out' => $data['total_out'],
                'calculated_closing_stock' => $calc,
                'physical_closing_stock' => $physical['mass_ton'],
                'loss_gain' => $loss,
            ];
        }

        return $result;
    }

    public function calculateYield($transactions)
    {
        $cpoOut = 0;
        $olein = 0;
        $stearin = 0;

        foreach ($transactions as $trx) {
            if ($trx['type'] === 'PROCESS_OUT' && $trx['product'] === 'CPO') {
                $cpoOut += $trx['quantity_ton'];
            }

            if ($trx['type'] === 'PROCESS_IN' && $trx['product'] === 'Olein') {
                $olein += $trx['quantity_ton'];
            }

            if ($trx['type'] === 'PROCESS_IN' && $trx['product'] === 'Stearin') {
                $stearin += $trx['quantity_ton'];
            }
        }

        $totalProduct = $olein + $stearin;
        $yield = $cpoOut ? round(($totalProduct / $cpoOut) * 100, 2) : 0;

        return [
            'cpo_processed_ton' => $cpoOut,
            'olein_produced_ton' => $olein,
            'stearin_produced_ton' => $stearin,
            'total_product_produced_ton' => $totalProduct,
            'yield_percentage' => $yield,
        ];
    }

    public function calculateTransactionSummary($transactions = [])
    {
        $receive = $sell = 0;
        foreach ($transactions as $trx) {
            if (! isset($trx['type'], $trx['quantity_ton'])) {
                continue;
            }
            if ($trx['type'] === 'RECEIVE') {
                $receive += $trx['quantity_ton'];
            } elseif ($trx['type'] === 'SELL') {
                $sell += $trx['quantity_ton'];
            }
        }

        return [
            'total_received_ton' => $receive,
            'total_sold_ton' => $sell,
        ];
    }
}
