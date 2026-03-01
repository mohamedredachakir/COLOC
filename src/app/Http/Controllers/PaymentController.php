<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\ColocationUser;
use App\Models\User;
use App\Models\Colocation;


class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::all();
        return view('payment.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $payments = Payment::all();
        return view('payment.create', compact('payments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'amount' => 'required',
            
        ]);
        Payment::create([
            'name' => $request->name,
            'colocation_id' => $request->colocation_id,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'payment_date' => now(),
        ]);

        $amount = ColocationUser::where('user_id', auth()->user()->id)->where('colocation_id', $colocation->id)->amount();
        ColocationUser::where('user_id', auth()->user()->id)->where('colocation_id', $colocation->id)->update([
            'amount' => $amount + $request->amount,
        ]);
        return redirect()->route('payment.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payment = Payment::findOrFail($id);
        return view('payment.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $payment = Payment::findOrFail($id);
        return view('payment.edit', compact('payment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'amount' => 'required',
            
        ]);
        $payment = Payment::findOrFail($id);
        $payment->update([
            'name' => $request->name,
            'colocation_id' => $request->colocation_id,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'payment_date' => now(),
        ]);

        $amount = ColocationUser::where('user_id', auth()->user()->id)->where('colocation_id', $colocation->id)->amount();
        ColocationUser::where('user_id', auth()->user()->id)->where('colocation_id', $colocation->id)->update([
            'amount' => $amount + $request->amount,
        ]);
        return redirect()->route('payment.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return redirect()->route('payment.index');
    }
}
