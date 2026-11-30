@extends('layouts.office')
@php $title = 'Dashboard'; @endphp
@section('content')
<div class="page-head"><h1>Today</h1></div>
<div class="stats">
    <a class="stat" href="{{ route('demands.index', ['status' => 'open']) }}"><b>{{ $openDemands }}</b><span>Open demands</span></a>
    <a class="stat" href="{{ route('placements.index') }}"><b>{{ $activePlacements }}</b><span>Active placements</span></a>
    <a class="stat" href="{{ route('placements.index', ['stage' => 'deployed']) }}"><b>{{ $deployedMonth }}</b><span>Deployed this month</span></a>
    <a class="stat" href="{{ route('followups.index') }}"><b>{{ $dueToday }}</b><span>Follow-ups due today</span></a>
</div>
<div class="stage-strip">
    @foreach (array_merge(Office::pipeline(), ['returned', 'rejected', 'cancelled']) as $stage)
        <a href="{{ route('placements.index', ['stage' => $stage]) }}">
            <strong>{{ (int) ($stageCounts[$stage] ?? 0) }}</strong>
            <span>{{ Office::stageLabel($stage) }}</span>
        </a>
    @endforeach
</div>
<div class="block">
    <h2>Passport, medical, and visa dates</h2>
    @if ($expiring === [])
        <p class="empty">Nothing is expired or due within 90 days.</p>
    @else
        <div class="table-card">
            <table class="table table-sm crm-table">
                <thead><tr><th>Candidate</th><th>Document</th><th>Date</th></tr></thead>
                <tbody>
                @foreach ($expiring as $item)
                    <tr>
                        <td><a href="{{ route('candidates.show', $item['candidate_id']) }}">{{ $item['full_name'] }}</a></td>
                        <td>{{ $item['kind'] }}</td>
                        <td class="nowrap {{ Office::dateClass($item['expiry']) }}">{{ Office::date($item['expiry']) }}{{ $item['expiry'] < today()->toDateString() ? ' expired' : '' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="block">
    <h2>Due today and overdue</h2>
    @if ($followups->isEmpty())
        <p class="empty">No follow-ups are due.</p>
    @else
        <div class="table-card">
            <table class="table table-sm crm-table">
                <thead><tr><th>Due</th><th>Follow-up</th><th></th></tr></thead>
                <tbody>
                @foreach ($followups as $item)
                    <tr>
                        <td class="nowrap {{ Office::dateClass($item->due_at?->toDateString()) }}">{{ Office::date($item->due_at?->toDateString()) }}</td>
                        <td>
                            @if ($item->candidate)
                                <a href="{{ route('candidates.show', $item->candidate) }}">{{ $item->candidate->full_name }}</a> ·
                            @endif
                            {{ $item->title }}
                        </td>
                        <td>
                            <form method="post" action="{{ route('followups.done', $item) }}">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Done</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <p><a href="{{ route('followups.index') }}">All follow-ups</a></p>
</div>
<div class="block">
    <h2>Latest updates</h2>
    @if ($recent->isEmpty())
        <p class="empty">No placement updates yet.</p>
    @else
        <div class="table-card">
            <table class="table table-sm crm-table">
                <thead><tr><th>When</th><th>Candidate</th><th>Stage</th><th>Note</th></tr></thead>
                <tbody>
                @foreach ($recent as $event)
                    <tr>
                        <td class="nowrap">{{ Office::when($event->created_at?->format('Y-m-d H:i:s')) }}</td>
                        <td><a href="{{ route('candidates.show', $event->placement->candidate) }}">{{ $event->placement->candidate->full_name }}</a></td>
                        <td>{{ Office::stageLabel($event->stage) }}</td>
                        <td>{{ $event->note }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
