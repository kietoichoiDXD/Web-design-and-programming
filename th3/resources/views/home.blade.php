@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
	<h1>Chào mừng đến với Nhom1 Roastery Coffee</h1>
	<h2>Món nước nổi bật</h2>
	@foreach ($featuredDrinks as $drink)
		<div>
			<img src="{{ $drink['image'] }}" alt="{{ $drink['name'] }}">
			<p>{{ $drink['name'] }} - {{ $drink['price'] }} VND</p>
			<p>{{ $drink['description'] }}</p>
		</div>
	@endforeach
@endsection