@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3">
        <h1 class="display-6 fw-bold">Plan better meals, shop smarter.</h1>
        <p class="lead mb-4">Create a weekly lunch and dinner plan for your family and keep every shopping item in one place.</p>
        @auth
            <a href="{{ route('meal-plan.create') }}" class="btn btn-primary btn-lg">Create a Meal Plan</a>
            <a href="{{ route('shopping-item.index') }}" class="btn btn-outline-secondary btn-lg">View Shopping List</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get Started</a>
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Login</a>
        @endauth
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h4 mb-0">Upcoming Meal Plans</h2>
        @auth
            <a href="{{ route('meal-plan.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
        @endauth
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
        @forelse ($plans as $plan)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ strtoupper($plan->meal_type) }}</span>
                        <h5 class="card-title">{{ $plan->title }}</h5>
                        <p class="card-text text-muted small mb-2">{{ $plan->cuisine }}</p>
                        <p class="card-text small mb-2">
                            <strong>{{ $plan->planned_date->format('M d, Y') }}</strong><br>
                            Budget: ${{ number_format($plan->budget, 2) }}<br>
                            Servings: {{ $plan->servings }}<br>
                            Shopping items: {{ $plan->shoppingItems->count() }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No meal plans have been created yet.</div>
            </div>
        @endforelse
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <h3 class="h5">Why this app</h3>
            <p>It replaces scattered notes and messages with one clear family menu. Every plan has a date, budget, serving count, and shopping list.</p>
        </div>
        <div class="col-md-6">
            <h3 class="h5">Third-party feature</h3>
            <p>When creating a plan, members can search a food name and fill the form with recipe data from Spoonacular.</p>
        </div>
    </div>
@endsection
