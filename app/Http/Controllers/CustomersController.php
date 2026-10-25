<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;
use Illuminate\Contracts\View\View;

class CustomersController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.customers', ['page' => SiteContent::customersPage()]);
    }
}
