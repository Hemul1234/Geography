<x-layout>
	<x-slot:title>
		{{ $title }}
	</x-slot>
	<p>Тут вы можете добавить новую страну:</p>
	<form action="/admin" method="POST">
		@csrf
		<input name="country">
		<input type="submit" name="action" value="add_country">
	</form>
	<p>А тут указать соседей и протяженность границ:</p>
	<form action="/admin" method="POST">
		@csrf
		<select name="neighbour[first]">
			@foreach ($countries as $country)
				<option value="{{ $country->id }}">{{ $country->name }}</option>
			@endforeach
		</select>
		<select name="neighbour[second]">
			@foreach ($countries as $country)
				<option value="{{ $country->id }}">{{ $country->name }}</option>
			@endforeach
		</select>
		<input name="border">
		<input type="submit" name="action" value="add_border">
	</form>
	{{ $countries }}
	{{ $name }}
</x-layout>