@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class='row d-flex justify-content-center w-background' id='locationsNServices-container'>
            <h1 class='d-flex justify-content-center p-4 col-12'>
                Locações
            </h1>

            @if (sizeof($locationOrServices) === 0)
                <div class='col-12 d-flex justify-content-center'>Nenhuma locação disponível no momento.</div>
            @endif

            @foreach ($locationOrServices as $locationOrService)
                @include('layouts/servicesNLocationsCard')
            @endforeach
        </div>
    </div>
@endsection
