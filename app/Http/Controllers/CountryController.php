<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryController extends Controller
{
    public function show($country) {
		$selectCountry = DB::table('countries')
			->where('name', $country)
			->firstOrFail();
		$borderCountry = DB::table('borders')
			->leftJoin(
				'countries',
				'borders.neighbour_id',
				'=',
				'countries.id'
			)
			->where('borders.country_id', $selectCountry->id)
			->select(
				'countries.name',
				'borders.border_length'
			)
			->get();
		return view('country.show', [
			'title' => 'borders',
			'country' => $selectCountry,
			'borders' => $borderCountry
			]);
	}
}
