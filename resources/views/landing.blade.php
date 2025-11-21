@extends('layouts.app')

    @section('title','Landing')

    @section('content')
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <div>
        <h1 class="text-4xl font-bold mb-4">Welcome to Our Product</h1>
        <p class="mb-6 text-gray-700">This is the landing page converted from the Figma design. Replace content and styles to match exact Figma.</p>
      </div>

      <div class="bg-white p-6 rounded shadow">
        <form method="POST" action="{{ route('landing.store') }}">
          @csrf
          <div class="mb-4">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" />
            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium">Email</label>
            <input name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" />
            @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium">Mobile</label>
            <input name="mobile" value="{{ old('mobile') }}" class="w-full border rounded px-3 py-2" />
            @error('mobile') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium">Message</label>
            <textarea name="message" class="w-full border rounded px-3 py-2">{{ old('message') }}</textarea>
          </div>

          <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">Submit</button>
        </form>
      </div>
    </div>
    @endsection
