@extends('layouts.app')
@section('title', 'New Loadout — MeldOptimizer')

@section('content')

<div class="pt-4 pb-2 anim-1">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-2">
        <div>
            <h2 class="mb-0" style="font-size:1.4rem; letter-spacing:0.08em;">New Loadout</h2>
            <p style="color:var(--t-2); font-style:italic; font-size:0.9rem; margin-top:0.2rem;">
                Configure your gear slots and materia assignments
            </p>
        </div>
        <a href="{{ route('loadouts.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
    </div>
    <hr class="ff-divider">
</div>

@if($errors->any())
    <div class="alert alert-danger anim-2">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('loadouts.store') }}" method="POST">
    @csrf

    @include('loadouts._form', [
        'loadout'    => null,
        'gearBySlot' => [],
    ])

    <div class="d-flex gap-3 mt-4 anim-5">
        <button type="submit" class="btn btn-primary btn-lg">✦ &nbsp;Save Loadout</button>
        <a href="{{ route('loadouts.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

@endsection
