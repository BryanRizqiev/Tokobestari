<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class OrderController extends Controller
{

    public function index() {
        $orders = DB::table("orders")->get(['order_number', 'sku', 'qty', 'price']);

        return view('order', compact('orders'));
    }

    public function importFromCSV(Request $req) {
        $req->validate([
            'input_csv' => 'required|mimes:csv'
        ]);
        $filePath = $req->file('input_csv')->getRealPath();

        $records = LazyCollection::make(function () use ($filePath) {
            $file = fopen($filePath, 'r');
            $header = fgetcsv($file);
            while ($row = fgetcsv($file)) {
                yield array_combine($header, $row);
            }

            fclose($file);
        });

        $result = $this->checkData($records);
        if ($req->input('check_first', false)) {
            return redirect()->back()->with('result', $result);
        }
        
        try {
            $validRecords = $result['valid_rows'];
            $validRecordCount = count($validRecords);
            if ($validRecordCount < 1) {
                throw new Exception("Data yang valid kosong");
            }
            DB::transaction(function () use ($validRecords) {
                Orders::insert($validRecords);
            });
            return back()->with('success', 'Data berhasil di import sebanyak ' . $validRecordCount);
        } catch (\Throwable $th) {
            return back()->withErrors(['insert' => $th->getMessage()]);
        }
        
    }

    private function checkData(LazyCollection $records) {
        $orderIds = DB::table("orders")->pluck('order_number')->toArray();
        $messages = [];
        $validRows = [];
        $i = 0;
        foreach ($records as $rec) {
            $i++;
            if (in_array($rec['order_number'], $orderIds)){
                $messages[] = "Baris ". $i . " memiliki duplikasi order_id : " . $rec['order_number'];
                continue;
            } else if (!$rec['order_number']){
                $messages[] = "Baris ". $i . " memiliki order_id yang kosong";
                continue;
            } else if (!$rec['sku']){
                $messages[] = "Baris ". $i . " memiliki sku yang kosong";
                continue;
            } else if (!is_numeric($rec['qty'])){
                $messages[] = "Baris ". $i . " memiliki qty yang bukan angka";
                continue;
            }else if (!is_numeric($rec['price'])){
                $messages[] = "Baris ". $i . " memiliki price yang bukan angka";
                continue;
            } else if ($rec['qty'] <= 0){
                $messages[] = "Baris ". $i . " memiliki qty yang kurang dari satu";
                continue;
            } else if ($rec['price'] < 0){
                $messages[] = "Baris ". $i . " memiliki price yang kurang dari nol";
                continue;
            }
            $orderIds[] = $rec['order_number'];
            $validRows[] = $rec;
        }
        return ['messages' => $messages, 'valid_rows' => $validRows];
    }
}