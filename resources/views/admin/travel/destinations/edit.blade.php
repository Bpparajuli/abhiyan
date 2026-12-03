@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Destination: {{ $destination->name }}</h1>
    </div>

    @include('admin.travel.destinations._form')
@endsection
