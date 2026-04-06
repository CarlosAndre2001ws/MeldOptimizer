@extends('layouts.app')

@section('content')

    <div class="container py-5">
        <div class="row mb-4 align-items-center">
            <div class="col-md-8">
                <h2 class="mb-0">Materias</h2>
            </div>

            <!-- -->

            @if(@empty($materiaList))
                <div class="alert alert-warning text-center mt-5">
                    {{ config('materia.message.error.no-data') }}
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @foreach($materiaList as $materia)

                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 text-center">
                                <div class="card-body">
                                    @if($materia['icon'])
                                        <img src="{{ $materia['icon'] }}" alt="{{ $materia['name'] }}"
                                             class="mb-3" style="width: 48px; height: 48px; object-fit: contain;">
                                    @endif

                                    <h5 class="card-title fw-bold">{{ substr($materia['name'], 0, -1) }}</h5>

                                    <a href="{{ route('materia.prices', ['server' => 'North-America','id' => $materia['id']]) }}" class="hidden stretched-link"></a>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endunless
        </div>
    </div>

@endsection
