<x-app-layout>
<div class="max-w-4xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Applicants — {{ $job->title }}</h1>
  @forelse($applications as $app)
    <div class="border rounded p-4 mb-3">
      <div class="font-semibold">{{ $app->user->name }} ({{ $app->user->email }})</div>
      <p class="mt-2 whitespace-pre-line">{{ $app->cover_letter }}</p>
      @if($app->cv_file_path)
        <a class="text-indigo-600 underline mt-2 inline-block" href="{{ asset('storage/'.$app->cv_file_path) }}" target="_blank">View CV (PDF)</a>
      @endif
      <div class="text-xs text-gray-500 mt-2">Submitted: {{ $app->created_at->diffForHumans() }}</div>
    </div>
  @empty
    <p>No applications yet.</p>
  @endforelse
  {{ $applications->links() }}
</div>
</x-app-layout>
