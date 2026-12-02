@extends('layouts.app')

@section('title', 'Edit Meal Plan')

@section('content')
    <h1 class="h3 mb-4">Edit Meal Plan</h1>

    @include('meal-plan._form', [
        'mealPlan' => $mealPlan,
        'action' => route('meal-plan.update', $mealPlan),
        'method' => 'PUT',
        'mealTypes' => $mealTypes,
        'cuisines' => $cuisines,
    ])
@endsection
