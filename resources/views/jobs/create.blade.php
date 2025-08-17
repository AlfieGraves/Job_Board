<x-app-layout>
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Post a Job</h1>
  <form method="POST" action="{{ route('employer.jobs.store') }}" class="space-y-3">
    @csrf
    <input class="w-full border p-2 rounded" name="title" placeholder="Title" value="{{ old('title') }}">
    <input class="w-full border p-2 rounded" name="company_name" placeholder="Company" value="{{ old('company_name') }}">
    <input class="w-full border p-2 rounded" name="location" placeholder="Location" value="{{ old('location') }}">
    <select class="w-full border p-2 rounded" name="type">
      @foreach(['full-time','part-time','contract'] as $t)
        <option value="{{ $t }}">{{ ucwords($t) }}</option>
      @endforeach
    </select>
    <input class="w-full border p-2 rounded" name="salary_range" placeholder="Salary range (optional)" value="{{ old('salary_range') }}">
    <input class="w-full border p-2 rounded" name="tags" placeholder="Tags, comma separated" value="{{ old('tags') }}">
    <input class="w-full border p-2 rounded" type="date" name="expires_at" value="{{ old('expires_at') }}">
    <textarea class="w-full border p-2 rounded" name="description" rows="8" placeholder="Description">{{ old('description') }}</textarea>
    <button class="bg-indigo-600 text-white rounded px-4 py-2">Create</button>
  </form>
</div>
</x-app-layout>
