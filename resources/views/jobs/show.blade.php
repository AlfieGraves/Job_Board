<x-app-layout>
<div class="max-w-3xl mx-auto p-6 space-y-6">
  <div class="border rounded p-6">
    <h1 class="text-2xl font-bold">{{ $job->title }}</h1>
    <p class="text-gray-600">{{ $job->company_name }} — {{ $job->location }} — {{ ucwords($job->type) }}</p>
    @if($job->salary_range)<p class="mt-2 font-medium">Salary: {{ $job->salary_range }}</p>@endif
    @if($job->tags)<p class="mt-2 text-sm">Tags: {{ $job->tags }}</p>@endif
    <p class="mt-4 whitespace-pre-line">{{ $job->description }}</p>
    <p class="mt-2 text-xs text-gray-500">Expires: {{ $job->expires_at->toFormattedDateString() }}</p>
  </div>

  @auth
  @if(auth()->user()->role === 'seeker' && $job->expires_at->isFuture())
  <div class="border rounded p-6">
    <h2 class="text-xl font-semibold mb-3">Apply</h2>
    @if(session('status')) <div class="p-2 bg-green-100 rounded mb-3">{{ session('status') }}</div> @endif
    <form method="POST" action="{{ route('applications.store', $job) }}" enctype="multipart/form-data" class="space-y-3">
      @csrf
      <textarea name="cover_letter" class="w-full border rounded p-2" rows="6" placeholder="Cover letter">{{ old('cover_letter') }}</textarea>
      @error('cover_letter')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
      <div>
        <label class="block mb-1 text-sm">Optional CV (PDF, max 2MB)</label>
        <input type="file" name="cv" accept="application/pdf">
        @error('cv')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
      </div>
      <button class="bg-indigo-600 text-white rounded px-4 py-2">Submit Application</button>
    </form>
  </div>
  @endif
  @endauth
</div>
</x-app-layout>
