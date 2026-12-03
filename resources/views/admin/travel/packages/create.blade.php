@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create New Package</h1>
    </div>

    @include('admin.travel.packages._form', ['package' => null])
@endsection
