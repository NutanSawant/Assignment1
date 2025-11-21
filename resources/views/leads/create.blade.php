@extends('layouts.app')

@section('title', 'Create Lead')

@section('content')
<h2 class="text-2xl font-bold mb-4">Create New Lead</h2>

<form action="{{ route('leads.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="border px-2 py-1 w-full">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="border px-2 py-1 w-full">
    </div>

    <div class="mb-3">
        <label>Mobile</label>
        <input type="text" name="mobile" class="border px-2 py-1 w-full">
    </div>

    <div class="mb-3">
        <label>Message</label>
        <textarea name="message" class="border px-2 py-1 w-full"></textarea>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
