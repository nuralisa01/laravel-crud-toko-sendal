<?php

namespace App\Http\Controllers;

use App\Models\Sendal;
use Illuminate\Http\Request;

class SendalController extends Controller
{
    public function index() {
        $sendal = Sendal::all();
        return view('sendal.index', compact('sendal'));
    }

    public function create() {
        return view('sendal.create');
    }

    public function store(Request $request) {
        Sendal::create($request->all());
        return redirect('/sendal');
    }

    public function edit($id) {
        $sendal = Sendal::findOrFail($id);
        return view('sendal.edit', compact('sendal'));
    }

    public function update(Request $request, $id) {
        $sendal = Sendal::findOrFail($id);
        $sendal->update($request->all());
        return redirect('/sendal');
    }

    public function destroy($id) {
        Sendal::findOrFail($id)->delete();
        return redirect('/sendal');
    }
}