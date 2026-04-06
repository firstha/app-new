<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // user mengajukan pinjaman
    public function store(Request $request)
    {
        $loan = Loan::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'tenor' => $request->tenor,
            'purpose' => $request->purpose,
        ]);

        return response()->json($loan);
    }

    // mlihat pinjaman sendiri
    public function myLoans()
    {
        return Loan::where('user_id', auth()->id())->get();
    }

    // Admin melihat semua
    public function index()
    {
        return Loan::with('user')->get();
    }

    // admin mennyetujui 
    public function approve($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => 'approved']);

        return response()->json(['message' => 'Approved']);
    }

    // admin reject
    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => 'rejected']);

        return response()->json(['message' => 'Rejected']);
    }
}
