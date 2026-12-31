@extends('admin.layouts.app')
@section('content')

@include('admin.layouts.partials.topbar')

<div class="card mb-3">
    <div class="card-body">
        <div class="row flex-between-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Contact Form Submissions</h5>
                <p class="text-muted mb-0">Submissions from the "Start a Project" / contact form across the website</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">

        @if($submissions->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead class="bg-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Country</th>
                        <th>Budget</th>
                        <th>Interested In</th>
                        <th>Message</th>
                        <th>Submitted From</th>
                        <th>Date</th>
                        <th width="80">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $submission)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ trim($submission->first_name . ' ' . $submission->last_name) }}</td>
                        <td><a href="mailto:{{ $submission->email }}">{{ $submission->email }}</a></td>
                        <td>{{ $submission->country ?? '—' }}</td>
                        <td>{{ $submission->budget ? '$' . number_format($submission->budget, 2) : '—' }}</td>
                        <td>
                            @foreach(($submission->interested_in ?? []) as $interest)
                                <span class="badge bg-info mb-1">{{ $interest }}</span>
                            @endforeach
                        </td>
                        <td>{{ Str::limit($submission->message, 60) }}</td>
                        <td>
                            @if($submission->source_url)
                                <a href="{{ $submission->source_url }}" target="_blank" class="small">{{ Str::limit(parse_url($submission->source_url, PHP_URL_PATH) ?: '/', 30) }}</a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $submission->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <form action="{{ route('admin.contact-submissions.destroy', $submission->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this submission?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $submissions->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h4>No Submissions Yet</h4>
            <p class="text-muted">No one has submitted the contact form yet.</p>
        </div>
        @endif
    </div>
</div>

@endsection
