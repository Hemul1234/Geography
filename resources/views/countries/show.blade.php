<x-layout>
    <x-slot:title>
		{{ $title }}
	</x-slot>
	@foreach ($countries as $country)
		<p><a href="/{{ $country->name }}">{{ $country->name }}</a></p>
	@endforeach
</x-layout>