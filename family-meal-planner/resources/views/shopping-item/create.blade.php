@extends('layouts.app')

@section('title', 'Add Shopping Item')

@section('content')
    <h1 class="h3 mb-4">Add Shopping Item</h1>

    @include('shopping-item._form', [
        'shoppingItem' => null,
        'mealPlans' => $mealPlans,
        'action' => route('shopping-item.store'),
    ])
@endsection
