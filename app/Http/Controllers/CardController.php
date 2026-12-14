<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    function index(Request $request){
        if($request->filled('to')){
            return redirect()->route('card.show',array_filter([
                'to' => $request->to,
                'from' => $request->from,
                'wish' => $request->wish
            ]));
        }
        return view('card.index');
    }

    function show(Request $request, string $to, string $from , string $wish){

    return view('card.show', compact('to','from','wish'));
    }
    
}
