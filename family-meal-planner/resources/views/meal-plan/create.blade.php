@extends('layouts.app')

@section('title', 'Create Meal Plan')

@section('content')
    <h1 class="h3 mb-4">Create Meal Plan</h1>

    <div class="card border-primary mb-4">
        <div class="card-body">
            <h2 class="h5">Recipe lookup</h2>
            <p class="text-muted small">Enter one of the English food names from the seed catalog, then fill the form with a matching recipe.</p>
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" id="suggestName" class="form-control" value="Nasi Lemak">
                </div>
                <div class="col-md-3">
                    <button type="button" id="suggestBtn" class="btn btn-outline-primary w-100">Search Recipe by Seed Name</button>
                </div>
                <div class="col-md-3">
                    <img id="suggestImage" alt="Recipe preview" class="img-fluid rounded d-none" style="max-height: 70px;">
                </div>
            </div>
        </div>
    </div>

    @include('meal-plan._form', [
        'mealPlan' => null,
        'action' => route('meal-plan.store'),
        'mealTypes' => $mealTypes,
        'cuisines' => $cuisines,
    ])
@endsection

@push('scripts')
    <script>
        document.getElementById('suggestBtn').addEventListener('click', async () => {
            const name = document.getElementById('suggestName').value;
            const res = await fetch("{{ route('meal-plan.suggest') }}?name=" + encodeURIComponent(name));
            const data = await res.json();

            document.querySelector('[name="title"]').value = data.title;
            document.querySelector('[name="notes"]').value = data.notes;

            const img = document.getElementById('suggestImage');
            if (data.image) {
                img.src = data.image;
                img.classList.remove('d-none');
            } else {
                img.classList.add('d-none');
            }
        });
    </script>
@endpush
