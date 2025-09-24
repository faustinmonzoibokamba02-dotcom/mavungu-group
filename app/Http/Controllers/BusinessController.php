<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BusinessController extends Controller
{
    //
    public function triciashopping_index(){
        
        return view('business.triciashopping.index');
    }
    public function karibu_immo_index(){
        
        return view('business.karibu-immo.index');
    }
    public function safari_agence_index(){
        
        return view('business.safari-agence.index');
    }
    public function investisseur_index(){
        return view('business.investisseur.index');
    }
}
