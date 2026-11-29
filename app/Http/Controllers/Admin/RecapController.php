<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HasRecap;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecapController extends Controller
{
    use HasRecap;

    public function index(Request $request)
    {
        return view('admin.recap.index', $this->recapData($request));
    }

    public function export(Request $request)
    {
        return $this->exportRecap($request);
    }
}
