@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="card-title">Welcome to MeldOptimizer</h2>
                <p class="card-text">Manage your items, materia, and track market prices effectively.</p>
                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Items</h5>
                                <p class="card-text">View and manage the item database.</p>
                                <a href="{{ route('items.index') }}" class="btn btn-light btn-sm">Go to Items</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Materia</h5>
                                <p class="card-text">Configure materia types and stats.</p>
                                <a href="{{ route('materia.index') }}" class="btn btn-light btn-sm">Go to Materia</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white h-100">
                            <div class="card-body">
                                <h5 class="card-title">Market Prices</h5>
                                <p class="card-text">Analyze real-time market data.</p>
                                <a href="{{ route('market-prices.index') }}" class="btn btn-light btn-sm">View Prices</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
