@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Form Builder</h1>
        <a href="{{ route('admin.forms.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Create New Form
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Page</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submissions</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($forms as $form)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $form->name }}</div>
                            <div class="text-sm text-gray-500">{{ Str::limit($form->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $form->page ? $form->page->title : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('admin.forms.submissions', $form) }}" class="text-blue-600 hover:underline">
                                {{ $form->submissions_count }} submissions
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded {{ $form->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $form->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('admin.forms.fields', $form) }}" class="text-blue-600 hover:underline">Fields</a>
                            <a href="{{ route('admin.forms.edit', $form) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.forms.destroy', $form) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No forms yet. <a href="{{ route('admin.forms.create') }}" class="text-blue-600 hover:underline">Create your first form</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $forms->links() }}
    </div>
</div>

    <div class="mt-6">
        <x-back-button />
    </div>
@endsection
