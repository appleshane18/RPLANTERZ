@extends('layouts.owner')
@section('title', 'Credentials')
@section('heading', 'Employee Credentials')
@section('subheading', 'Share once — employee must change password on first login.')
@section('content')
<main class="mx-auto max-w-xl space-y-5 p-4 sm:p-6 lg:p-8">
    <section class="soft-card space-y-3 p-5 text-sm">
        <p><strong>Name:</strong> {{ $credentials['name'] }}</p>
        <p><strong>Email:</strong> {{ $credentials['email'] }}</p>
        <p><strong>Role:</strong> {{ $credentials['role'] }}</p>
        <p><strong>Branch:</strong> {{ $credentials['branch'] }}</p>
        <p class="rounded-lg bg-agri-50 px-4 py-3 font-mono text-agri-800"><strong>Temp password:</strong> {{ $credentials['temp_password'] }}</p>
    </section>
    <a href="{{ route('owner.employees.index') }}" class="inline-flex text-sm font-bold text-agri-700">Back to employee list</a>
</main>
@endsection