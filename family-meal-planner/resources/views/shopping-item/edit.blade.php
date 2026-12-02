@extends('layouts.app')

@section('title', 'Edit Shopping Item')

@section('content')
    <h1 class="h3 mb-4">Edit Shopping Item</h1>

    @include('shopping-item._form', [
        'shoppingItem' => $shoppingItem,
        'action' => route('shopping-item.update', $shoppingItem),
        'method' => 'PUT',
    ])
@endsection
