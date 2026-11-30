@extends('layouts.office')
@php
    $title = $candidate->full_name;
   
    $tel = Office::international($candidate->phone);
    $wa = $candidate->whatsapp !== '' ? Office::international($candidate->whatsapp) : null;
    $age = Office::age($candidate->dob?->toDateString());
@endphp
@section('content')
<p class="back"><a href="{{ route('candidates.index') }}">All candidates</a></p>
<div class="page-head">
    <h1>{{ $candidate->full_name }}</h1>
    <a class="btn btn-primary" href="{{ route('candidates.edit', $candidate) }}">Edit</a>
</div>
<div class="panel">
    <dl class="facts">
        <dt>Father</dt><dd>{{ $candidate->father_name }}</dd>
        <dt>Phone</dt><dd>@if ($tel)<a href="tel:+{{ $tel }}">{{ Office::phone($candidate->phone) }}</a>@else {{ Office::phone($candidate->phone) }} @endif</dd>
        <dt>WhatsApp</dt><dd>@if ($wa)<a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">{{ Office::phone($candidate->whatsapp) }}</a>@else — @endif</dd>
        <dt>Date of birth</dt><dd>{{ Office::date($candidate->dob?->toDateString()) }}{{ $age !== null ? ' ('.$age.')' : '' }}</dd>
        <dt>Address</dt><dd>{{ trim($candidate->address.', '.$candidate->district.', '.$candidate->state, ', ') }}</dd>
        <dt>Trade</dt><dd>{{ $candidate->trade }} · {{ Office::years($candidate->experience_years) }}</dd>
        <dt>Driving licence</dt><dd>{{ $candidate->licence_type !== '' ? $candidate->licence_type : '—' }}</dd>
        <dt>Languages</dt><dd>{{ $candidate->languages !== '' ? $candidate->languages : '—' }}</dd>
        <dt>Passport</dt><dd>{{ $candidate->passport_no !== '' ? $candidate->passport_no : '—' }}@if ($candidate->passport_type !== '') · {{ $candidate->passport_type }}@endif</dd>
        <dt>Passport expiry</dt><dd class="{{ Office::dateClass($candidate->passport_expiry?->toDateString()) }}">{{ Office::date($candidate->passport_expiry?->toDateString()) }}</dd>
        <dt>Registered</dt><dd>{{ Office::when($candidate->created_at?->format('Y-m-d H:i:s')) }}</dd>
        @if ($candidate->notes)
            <dt>Notes</dt><dd>{!! nl2br(e($candidate->notes)) !!}</dd>
        @endif
    </dl>
</div>
@if ($checks !== [])
    <div class="checks">
        <h2>Checks</h2>
        <ul>
            @foreach ($checks as $check)
                <li>{{ $check }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="block">
    <h2>Placement</h2>
    @if ($active)
        <div class="panel">
            <p>
                <a href="{{ route('demands.show', $active->demand) }}">{{ $active->demand->employer->company_name }}</a>
                · {{ $active->demand->trade }} · {{ $active->demand->country }}
                · {{ Office::money($active->demand->salary_amount, $active->demand->salary_currency) }} / month
            </p>
            <p><span class="badge text-bg-secondary">{{ Office::stageLabel($active->stage) }}</span></p>
            @include('partials.stage-form', ['placement' => $active])
            @if ($active->events->isNotEmpty())
                <div class="table-card" style="margin-top:12px">
                    <table class="table table-sm crm-table">
                        <thead><tr><th>When</th><th>Stage</th><th>Note</th><th>By</th></tr></thead>
                        <tbody>
                        @foreach ($active->events->sortByDesc('id') as $event)
                            <tr>
                                <td class="nowrap">{{ Office::when($event->created_at?->format('Y-m-d H:i:s')) }}</td>
                                <td>{{ Office::stageLabel($event->stage) }}</td>
                                <td>{{ $event->note }}</td>
                                <td>{{ $event->user->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @elseif ($openDemands->isNotEmpty())
        <form method="post" action="{{ route('candidates.assign', $candidate) }}" class="panel form-grid">
            @csrf
            <label class="wide">Open demand
                <select class="form-select" name="demand_id" required>
                    <option value="">Select a demand</option>
                    @foreach ($openDemands as $demand)
                        <option value="{{ $demand->id }}">{{ $demand->employer->company_name }} · {{ $demand->trade }} · {{ $demand->country }} · {{ (int) $demand->seats - $demand->seatsTaken() }} seats left</option>
                    @endforeach
                </select>
            </label>
            <label>Note <input class="form-control" name="note" maxlength="500"></label>
            <button class="btn btn-primary" type="submit">Assign</button>
        </form>
    @else
        <p class="muted">No open demand has a free seat.</p>
    @endif
</div>
<div class="block">
    <h2 id="documents">Documents</h2>
    <div class="doc-grid">
        @foreach (Office::documentTypes() as $type => $label)
            @php $doc = $docs[$type] ?? null; $hasFile = $doc && $doc->file_path; @endphp
            <article class="doc-card">
                <h3>{{ $label }}</h3>
                @if ($type === 'passport')
                    <p class="muted">The expiry used on the dashboard is the passport expiry on the candidate form.</p>
                @endif
                @if ($hasFile)
                    @php $ext = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION)); $fileUrl = route('documents.show', $doc); @endphp
                    <div class="doc-saved">
                        @if (in_array($ext, ['jpg', 'png'], true))
                            <a href="{{ $fileUrl }}" target="_blank" rel="noopener"><img class="doc-thumb" src="{{ $fileUrl }}" alt="{{ $label }}"></a>
                        @endif
                        <p class="doc-filename">Saved file: <strong>{{ $doc->original_name ?: $label.'.'.$ext }}</strong></p>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ $fileUrl }}" target="_blank" rel="noopener">Open file</a>
                    </div>
                @else
                    <p class="muted">No file saved yet. Choose a PDF, JPG, or PNG, then press Save.</p>
                @endif
                <form method="post" action="{{ route('candidates.document', $candidate) }}" enctype="multipart/form-data" class="form-grid">
                    @csrf
                    <input type="hidden" name="doc_type" value="{{ $type }}">
                    <label>Status
                        <select class="form-select" name="status">
                            @foreach (Office::documentStatuses() as $value => $statusLabel)
                                <option value="{{ $value }}" @selected(($doc->status ?? 'missing') === $value)>{{ $statusLabel }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Expiry <input class="form-control" type="date" name="expiry_date" value="{{ $doc?->expiry_date?->toDateString() }}"></label>
                    <label>{{ $hasFile ? 'Replace file' : 'Upload file' }}
                        <input class="form-control" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" @unless($hasFile) required @endunless>
                    </label>
                    <label>Note <input class="form-control" name="doc_notes" maxlength="255" value="{{ $doc->notes ?? '' }}"></label>
                    <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Save {{ $label }}</button> <span class="muted">PDF, JPG, or PNG. 5 MB.</span></div>
                </form>
            </article>
        @endforeach
    </div>
</div>
<div class="block">
    <h2>Follow-ups</h2>
    <form method="post" action="{{ route('candidates.followup', $candidate) }}" class="panel form-grid">
        @csrf
        <label class="wide">Title <input class="form-control" name="title" required maxlength="180" placeholder="Call about the GAMCA medical"></label>
        <label>Due <input class="form-control" type="date" name="due_at" required value="{{ today()->toDateString() }}"></label>
        <label>Demand
            <select class="form-select" name="demand_id">
                <option value="">No demand</option>
                @foreach ($demands as $demand)
                    <option value="{{ $demand->id }}">{{ $demand->employer->company_name }} · {{ $demand->trade }} · {{ $demand->country }}</option>
                @endforeach
            </select>
        </label>
        <label class="wide">Notes <input class="form-control" name="followup_notes" maxlength="500"></label>
        <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Add follow-up</button></div>
    </form>
    @foreach ($followups as $item)
        <p>{{ Office::date($item->due_at?->toDateString()) }} · {{ $item->title }} @if ($item->done_at)<span class="muted">done</span>@else
            <form method="post" action="{{ route('followups.done', $item) }}" style="display:inline">@csrf<button class="btn btn-outline-secondary btn-sm" type="submit">Done</button></form>
        @endif</p>
    @endforeach
</div>
@endsection
