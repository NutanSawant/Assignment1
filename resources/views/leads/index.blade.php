@extends('layouts.app')

    @section('title','Leads')

    @section('content')
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-bold">Leads</h2>
      <a href="{{ route('leads.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">New Lead</a>
    </div>

    <div class="bg-white shadow rounded">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">#</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Mobile</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @foreach($leads as $lead)
          <tr>
            <td class="px-6 py-4">{{ $lead->id }}</td>
            <td class="px-6 py-4">{{ $lead->name }}</td>
            <td class="px-6 py-4">{{ $lead->email }}</td>
            <td class="px-6 py-4">{{ $lead->mobile }}</td>
            <td class="px-6 py-4">
              <a href="{{ route('leads.edit', $lead) }}" class="text-blue-600 mr-2">Edit</a>
              <form action="{{ route('leads.destroy', $lead) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="text-red-600" onclick="return confirm('Delete?')">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <div class="p-4">
        {{ $leads->links() }}
      </div>
    </div>
    @endsection
