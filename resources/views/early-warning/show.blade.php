@extends('layouts.'.(auth()->user()->isSuperAdmin() ? 'admin' : str_replace('_','-',auth()->user()->role)))
@section('title', 'Intervention Case')
@section('page-title', 'Early-warning case')
@section('content')
@php($routePrefix = str(request()->route()->getName())->before('.early-warning'))
<div class="page-actions"><div><span class="eyebrow">{{ $intervention->section->component->code }} · {{ $intervention->section->name }}</span><h2>{{ $intervention->student->name }}</h2><p>{{ $intervention->student->email }} · Opened {{ $intervention->created_at->format('M j, Y g:i A') }}</p></div><a class="secondary-outline-button" href="{{ route($routePrefix.'.early-warning.index') }}">← All cases</a></div>
<section class="progress-overview-grid"><article class="card"><small>Latest risk score</small><strong>{{ $snapshots->first()?->risk_score ?? 0 }}/100</strong></article><article class="card"><small>Status</small><strong>{{ App\Models\StudentIntervention::STATUSES[$intervention->status] }}</strong></article><article class="card"><small>Assigned adviser</small><strong>{{ $intervention->assignee?->name ?? 'Unassigned' }}</strong></article></section>
<section class="card user-table-card">
    <div class="section-heading">
        <div><span class="eyebrow">Submission check</span><h3>Missing submissions</h3><p>These overdue requirements have no recorded submission and should guide the intervention.</p></div>
        <span class="status-badge {{ $missingSubmissions->isEmpty() ? 'active' : 'pending' }}">{{ $missingSubmissions->count() }} overdue</span>
    </div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Requirement</th><th>Type</th><th>Due date</th><th>Delay</th><th>Status</th></tr></thead><tbody>
    @forelse($missingSubmissions as $assessment)
        <tr><td><strong>{{ $assessment->title }}</strong></td><td>{{ App\Models\Assessment::TYPES[$assessment->type] ?? str($assessment->type)->headline() }}</td><td>{{ $assessment->due_at->format('M j, Y g:i A') }}</td><td>{{ $assessment->due_at->diffForHumans(now(), ['syntax' => Carbon\CarbonInterface::DIFF_ABSOLUTE]) }} overdue</td><td><span class="status-badge pending">Not submitted</span></td></tr>
    @empty
        <tr><td colspan="5"><div class="empty-state"><strong>No overdue missing submissions</strong><span>All requirements that are already due have a recorded submission.</span></div></td></tr>
    @endforelse
    </tbody></table></div>
    @if($awaitingGrading->isNotEmpty())
        <p><strong>{{ $awaitingGrading->count() }} submitted requirement(s) awaiting grading:</strong> {{ $awaitingGrading->pluck('title')->join(', ') }}.</p>
    @endif
</section>
@if($canManage)<section class="card"><div class="section-heading"><div><span class="eyebrow">Intervention response</span><h3>Action plan and follow-up</h3></div></div><form method="POST" action="{{ route($routePrefix.'.early-warning.update',$intervention) }}" class="form-grid">@csrf @method('PUT')
<label class="field-group"><span>Responsible adviser/staff</span><select name="assigned_to"><option value="">Unassigned</option>@foreach($assignees as $staff)<option value="{{ $staff->id }}" @selected($intervention->assigned_to===$staff->id)>{{ $staff->name }} · {{ $staff->roleLabel() }}</option>@endforeach</select></label>
<label class="field-group"><span>Referral type</span><select name="referral_type">@foreach(App\Models\StudentIntervention::REFERRAL_TYPES as $key=>$label)<option value="{{ $key }}" @selected($intervention->referral_type===$key)>{{ $label }}</option>@endforeach</select></label>
<label class="field-group"><span>Severity</span><select name="severity">@foreach(['low','medium','high','critical'] as $severity)<option value="{{ $severity }}" @selected($intervention->severity===$severity)>{{ str($severity)->headline() }}</option>@endforeach</select></label>
<label class="field-group"><span>Status</span><select name="status">@foreach(App\Models\StudentIntervention::STATUSES as $key=>$label)<option value="{{ $key }}" @selected($intervention->status===$key)>{{ $label }}</option>@endforeach</select></label>
<label class="field-group"><span>Follow-up date</span><input type="date" name="follow_up_date" value="{{ $intervention->follow_up_date?->format('Y-m-d') }}"></label>
<label class="field-group full"><span>Case notes</span><textarea name="notes" rows="4">{{ $intervention->notes }}</textarea></label><label class="field-group full"><span>Action plan</span><textarea name="action_plan" rows="4">{{ $intervention->action_plan }}</textarea></label><label class="field-group full"><span>Resolution (required when resolved)</span><textarea name="resolution" rows="4">{{ $intervention->resolution }}</textarea></label><button class="primary-button">Save intervention update</button></form></section>@endif
<section class="card user-table-card"><div class="section-heading"><div><span class="eyebrow">Measured history</span><h3>Risk score history</h3></div></div><div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Score</th><th>Attendance</th><th>Standing</th><th>Missing</th><th>Reasons</th></tr></thead><tbody>@forelse($snapshots as $snapshot)<tr><td>{{ $snapshot->calculated_at->format('M j, Y g:i A') }}</td><td><strong>{{ $snapshot->risk_score }}</strong></td><td>{{ $snapshot->attendance_percentage===null?'—':number_format($snapshot->attendance_percentage,1).'%' }}</td><td>{{ $snapshot->grade_percentage===null?'—':number_format($snapshot->grade_percentage,1).'%' }}</td><td>{{ $snapshot->missing_requirements }}</td><td>{{ implode('; ',$snapshot->reasons??[]) ?: 'No active threshold breach' }}</td></tr>@empty<tr><td colspan="6">No risk snapshots yet.</td></tr>@endforelse</tbody></table></div></section>
<section class="card user-table-card"><div class="section-heading"><div><span class="eyebrow">Accountability trail</span><h3>Intervention history</h3></div></div><div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Action</th><th>By</th><th>Details</th></tr></thead><tbody>@forelse($intervention->activities as $activity)<tr><td>{{ $activity->created_at->format('M j, Y g:i A') }}</td><td>{{ str($activity->action)->replace('_',' ')->headline() }}</td><td>{{ $activity->actor?->name ?? 'System' }}</td><td>{{ $activity->details }}</td></tr>@empty<tr><td colspan="4">No activity recorded.</td></tr>@endforelse</tbody></table></div></section>
@endsection
