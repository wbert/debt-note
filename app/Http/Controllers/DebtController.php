<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CreateDebtNoteRequest;
use App\Http\Requests\EditDebtNoteRequest;
use App\Models\Debt;

class DebtController extends Controller
{
    //

    public function index()
    {
        $debts = Debt::all();
        return view('welcome', ["debts" => $debts]);
    }

    public function create()
    {
        return view('create');
    }

    public function store(CreateDebtNoteRequest $request)
    {
        Debt::create($request->all());

        return redirect()->route('welcome');
    }

    public function edit($id)
    {
        $debt = Debt::find($id);

        return view('edit', ["debt" => $debt]);
    }


    public function update(EditDebtNoteRequest $request, $id)
    {
        $debt = Debt::find($id);

        $debt->update($request->all());

        $debt->save();

        return redirect()->route('welcome');

    }

    public function delete($id)
    {
        $debt = Debt::find($id);
        $debt->delete();

        return redirect()->route('welcome');
    }
}
