<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function form(Request $request) {
		$name = '';
		$countries = DB::table('countries')->select('id', 'name')->get();
		if ($request->input('action') === 'add_country') {
			$countryName = $request->input('country');
			DB::table('countries')->insert([
				'name' => $countryName,
				'created_at' => now(),
                'updated_at' => now(),
			]);
			$name = 'Успешно добавлено: ' . $countryName;
			return redirect('/admin');
		}
		elseif ($request->input('action') === 'add_border') {
			$neighbourFirst = $request->input('neighbour.first');
			$neighbourSecond = $request->input('neighbour.second');
			$border = $request->input('border');
			$result = DB::table('borders')->insert([
				[
					'country_id' => $neighbourFirst,
					'neighbour_id' => $neighbourSecond,
					'border_length' => $border,
					'created_at' => now(),
					'updated_at' => now(),
				], [
					'country_id' => $neighbourSecond,
					'neighbour_id' => $neighbourFirst,
					'border_length' => $border,
					'created_at' => now(),
					'updated_at' => now(),
				]
			]);
			return redirect('/admin');
		}
		return view('admin.show', [
				'title' => 'admin',
				'countries' => $countries,
				'name' => $name
				]);
	}
}