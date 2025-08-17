<x-app-layout>
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Job Listings</h1>

  <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-6">
    <input class="border p-2 rounded" name="q" value="{{ request('q') }}" placeholder="Keyword">
    <input class="border p-2 rounded" name="location" value="{{ request('location') }}" placeholder="Location">
    <select class="border p-2 rounded" name="type">
      <option value="">Any type</option>
      @foreach(['full-time','part-time','contract'] as $t)
        <option value="{{ $t }}" @selected(request('type')===$t)>{{ ucwords($t) }}</option>
      @endforeach
    </select>
    <input class="border p-2 rounded" name="tags" value="{{ request('tags') }}" placeholder="Tags">
    <button class="col-span-1 md:col-span-4 bg-indigo-600 text-white rounded p-2">Search</button>
  </form>

  @forelse($jobs as $job)
    <a href="{{ route('jobs.show', $job) }}" class="block border rounded p-4 mb-3 hover:bg-gray-50">
      <div class="font-semibold text-lg">{{ $job->title }}</div>
      <div class="text-sm text-gray-600">{{ $job->company_name }} — {{ $job->location }} — {{ ucwords($job->type) }}</div>
      @if($job->tags)<div class="text-xs mt-1">Tags: {{ $job->tags }}</div>@endif
      <div class="text-xs text-gray-500 mt-1">Expires: {{ $job->expires_at->toFormattedDateString() }}</div>
    </a>
  @empty
    <p>No jobs yet.</p>
  @endforelse

  {{ $jobs->links() }}
</div>
</x-app-layout>
