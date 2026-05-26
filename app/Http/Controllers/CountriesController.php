<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountriesController extends Controller
{
    public function show() {
		$countries = DB::table('countries')->get();
		return view('countries.show', [
			'title' => 'page title',
			'countries'  => $countries
			]);
	}
}
