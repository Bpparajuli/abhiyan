@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Package: {{ $package->name }}</h1>
    </div>

    @include('admin.travel.packages._form')
@endsection
