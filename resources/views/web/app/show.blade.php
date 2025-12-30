@extends('web.layout.master')
@section('title', config("app.name"))
@section('content')

<div class="bg-primary p-4 text-white mb-3">
	<h5 class="fw-light">👋Hello from {{ $app->name }}</h5>
</div>

<div class="container">
	@livewire('simple-feedback', [
		'clientId' => array_values(request()->route()->parameters())[0],
		'query' => request()->query()
	], key('unique-key-0'))


	@livewire('feature-suggest', [
		'clientId' => array_values(request()->route()->parameters())[0],
		'query' => request()->query()
	], key('unique-key-2'))

	@livewire('feature-vote', [
		'clientId' => array_values(request()->route()->parameters())[0],
		'query' => request()->query()
	], key('unique-key-1'))
</div>
@endsection