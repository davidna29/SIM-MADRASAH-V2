<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class KehidupanController extends Controller
{
    public function index(): View
    {
        return view('pages.publik.kehidupan');
    }
}
