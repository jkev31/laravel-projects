<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::orderBy('id')->paginate(10);
        return view('transaksi.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('transaksi.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'       => 'required|date',
            'keterangan'    => 'nullable|string|max:200',
            'items'         => 'required|array|min:1',
            'items.*.id'    => 'required|exists:products,id',
            'items.*.qty'   => 'required|integer|min:1',
        ]);

        // Grand total dihitung di server
        $grandTotal = 0;
        foreach ($request->items as $item) {
            $product = Product::find($item['id']);
            if ($product->stock < $item['qty']) {
                return back()->withInput()
                    ->with('error', 'Stok ' . $product->name . ' tidak cukup. Sisa stok: ' . $product->stock);
            }

            $grandTotal += $item['qty'] * $product->price;
        }

        try {
            DB::beginTransaction();

            

            // Header transaksi
            $transaction = Transaction::create([
                'invoice_number'   => 'TRX-' . date('YmdHis'),
                'transaction_date' => $request->tanggal,
                'description'      => $request->keterangan,
                'total_amount'     => $grandTotal,
            ]);

            // Detail transaksi + kurangi stok
            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'quantity'       => $item['qty'],
                    'price'          => $product->price,
                    'subtotal'       => $item['qty'] * $product->price,
                ]);

                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $details = $transaction->details()->with('product')->get();
        return view('transaksi.show', compact('transaction', 'details'));
    }

    public function rekapDetail()
    {
        $details = TransactionDetail::with(['transaction', 'product'])->get();
        return view('transaksi.rekapdetail', compact('details'));
    }


}
