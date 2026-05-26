<x-layout>
    <x-slot:title>
		{{ $title }}
	</x-slot>
	<h3>{{ $country->name }}</h3>
	<p>Граничит с: </p>
	@foreach ($borders as $border)
		<div class="neighbour">
				<a href="/{{ $border->name }}">{{ $border->name }}</a>
			Протяженность границы:
			{{ $border->border_length }}
		</div>
	@endforeach
</x-layout>