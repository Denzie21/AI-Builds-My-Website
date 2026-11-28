@extends('layout')
@section('content')
<a href="{{ route('projects.show',$project->id) }}">← Website studio</a>
<h1>Visitor inquiries</h1>
<p class="muted">{{ $project->name }} · {{ $inquiries->total() }} messages</p>
<p>Private owner inbox. Messages are stored in MySQL; no email notification is sent automatically.</p>
@forelse($inquiries as $item)
<article class="card"><h2>{{ $item->name }}</h2><p>{{ $item->email }} · {{ $item->created_at }} (server time)</p><p style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $item->message }}</p></article>
@empty
<section class="card"><h2>No inquiries yet</h2><p>Publish your website and submit its contact form to see a message here.</p></section>
@endforelse
<div style="display:flex;gap:12px;align-items:center">@if($inquiries->previousPageUrl())<a class="button secondary" href="{{ $inquiries->previousPageUrl() }}">Previous</a>@endif <span>Page {{ $inquiries->currentPage() }} of {{ $inquiries->lastPage() }}</span> @if($inquiries->nextPageUrl())<a class="button secondary" href="{{ $inquiries->nextPageUrl() }}">Next</a>@endif</div>
@endsection
