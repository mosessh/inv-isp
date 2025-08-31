@extends('layouts.app')

@section('title', 'SMS Templates')

@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-bold">Templates</h2>
    <a href="{{ route('sms-templates.create') }}" 
       class="bg-royalblue text-white px-4 py-2 rounded-lg">Add Template</a>
</div>

<table class="w-full bg-white rounded-lg shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="px-4 py-2">Title</th>
            <th class="px-4 py-2">Body</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($smsTemplates as $t)
        <tr class="border-b">
            <td class="px-4 py-2">{{ $t->title }}</td>
            <td class="px-4 py-2">{{ $t->body }}</td>
            <td class="px-4 py-2">
                <a href="{{ route('sms-templates.edit', $t) }}" class="text-blue-600">Edit</a> |
                <form action="{{ route('sms-templates.destroy', $t) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
