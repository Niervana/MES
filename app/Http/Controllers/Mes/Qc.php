<?php

namespace App\Http\Controllers\Mes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Qc extends Controller
{
  public function index()
  {
    // TODO: Add role-based access control here later
    return view('content.mes.qc');
  }
}
