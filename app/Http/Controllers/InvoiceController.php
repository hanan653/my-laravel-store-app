<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices =Invoice::all();
        return view ('invoice.index' ,compact('invoices'));
    }

   public function create ()
{
    return view ('invoice.create');
}   


   public function store ($request )
{
    return view ('invoice.create');
} 
}


