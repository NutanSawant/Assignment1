@extends('layouts.app')

@section('title', 'Edit Lead')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Lead</h2>

<form action="{{ route('leads.update', $lead->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $lead->name }}" class="border px-2 py-1 w-full">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $lead->email }}" class="border px-2 py-1 w-full">
    </div>

    <div class="mb-3">
        <label>Mobile</label>
        <input type="text" name="mobile" value="{{ $lead->mobile }}" class="border px-2 py-1 w-full">
    </div>

    <div class="mb-3">
        <label>Message</label>
        <textarea name="message" class="border px-2 py-1 w-full">{{ $lead->message }}</textarea>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
