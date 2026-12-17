<?php

namespace App\Http\Controllers;

use App\Models\Local;

class LocalController extends Controller
{
    public function index() {
        return view('locals', ['locais' => Local::all()]);
    }

    public function show(int $id_local) {
        return view('local', ['record' => Local::findOrFail($id_local)]);
    }
}
