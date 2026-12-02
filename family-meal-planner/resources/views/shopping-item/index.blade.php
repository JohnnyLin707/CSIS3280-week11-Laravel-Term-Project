@extends('layouts.app')

@section('title', 'Shopping List')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Shopping List</h1>
        <a href="{{ route('shopping-item.create') }}" class="btn btn-primary">Add Shopping Item</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>Item</th>
                    <th>Meal Plan</th>
                    <th>Quantity</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shoppingItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td><a href="{{ route('meal-plan.show', $item->mealPlan) }}">{{ $item->mealPlan->title }}</a></td>
                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                        <td>{{ ucfirst($item->category) }}</td>
                        <td>
                            @if ($item->is_bought)
                                <span class="badge bg-success">Bought</span>
                            @else
                                <span class="badge bg-warning text-dark">To buy</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('shopping-item.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('shopping-item.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No shopping items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $shoppingItems->links() }}
@endsection
