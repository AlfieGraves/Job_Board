<x-app-layout>
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">My Jobs</h1>
  <a href="{{ route('employer.jobs.create') }}"
   class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded">
  Post Job
  </a>
  @if(session('status')) <div class="p-2 bg-green-100 rounded mb-3">{{ session('status') }}</div> @endif
  @forelse($jobs as $job)
    <div class="border rounded p-4 mb-3">
      <div class="font-semibold">{{ $job->title }}</div>
      <div class="text-sm text-gray-600">{{ $job->company_name }} — {{ $job->location }}</div>
      <div class="text-xs text-gray-500">Expires: {{ $job->expires_at->toFormattedDateString() }}</div>
      <div class="mt-2 text-sm">Applications: {{ $job->applications_count }}</div>
      <div class="mt-3 flex gap-2">
        <a class="px-3 py-1 bg-gray-100 rounded" href="{{ route('employer.jobs.edit', $job) }}">Edit</a>
        <a class="px-3 py-1 bg-gray-100 rounded" href="{{ route('employer.jobs.applications', $job) }}">View Applicants</a>
        <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}" onsubmit="return confirm('Delete?')">
          @csrf @method('DELETE')
          <button class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
        </form>
      </div>
    </div>
  @empty
    <p>No jobs yet.</p>
  @endforelse
  {{ $jobs->links() }}
</div>
</x-app-layout>
