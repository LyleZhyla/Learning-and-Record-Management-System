@extends($layout)

@section('title', $module ? $module['label'].' Notifications' : 'Notification Settings')
@section('page-title', $module ? $module['label'].' Notifications' : 'Notification Settings')

@section('content')
<section class="notification-config-hero">
    <div><span class="eyebrow">Easy notification setup</span><h2>{{ $module ? 'Choose how '.$module['label'].' updates are sent' : 'Choose how people are notified' }}</h2><p>For each notification, turn it on or off, choose where people will see it, and decide whether it appears now or later. Message wording is optional and can be changed under “Customize the message.”</p>@if($module)<a class="text-link" href="{{ route($module['route']) }}">← Back to {{ $module['label'] }}</a>@endif</div>
    <div><strong>{{ $rules->where('is_enabled', true)->count() }}</strong><span>of {{ $rules->count() }} notifications turned on</span></div>
</section>

<div class="notification-rule-grid">
@foreach($rules as $rule)
    @php($definition = config('notification_rules.'.$rule->event_key))
    <form method="POST" action="{{ route($routePrefix.'.notification-rules.update', $rule) }}" class="card notification-rule-card">
        @csrf
        @method('PUT')
        <header>
            <div><span class="notification-event-key">Notification type</span><input name="name" value="{{ $rule->name }}" maxlength="120" aria-label="Notification name" required></div>
            <label class="notification-enabled"><input type="hidden" name="is_enabled" value="0"><input type="checkbox" name="is_enabled" value="1" @checked($rule->is_enabled)><span>Send this notification</span></label>
        </header>

        <div class="settings-impact-note">
            <strong>When is this sent?</strong><p>{{ $definition['trigger'] ?? $rule->description }}</p>
            <strong>Who receives it?</strong><p>{{ $definition['recipients'] ?? 'People affected by this update.' }}</p>
        </div>

        <fieldset class="notification-channel-picker">
            <legend>Where should people see it?</legend>
            @foreach($channels as $value => $label)
                <label><input type="checkbox" name="channels[]" value="{{ $value }}" @checked(in_array($value, $rule->channels ?? [], true))><span><strong>{{ $value === 'bell' ? 'Notification panel' : 'Menu reminder' }}</strong><small>{{ $value === 'bell' ? 'Show the message when the user opens the notification bell.' : 'Show an unread number beside the related menu item.' }}</small></span></label>
            @endforeach
        </fieldset>

        <div class="notification-schedule-row">
            <label class="field-group"><span>When should it appear?</span><select name="schedule_mode"><option value="immediate" @selected($rule->schedule_mode === 'immediate')>As soon as the event happens</option><option value="delayed" @selected($rule->schedule_mode === 'delayed')>After a waiting period</option></select></label>
            <label class="field-group"><span>Waiting period in minutes</span><input type="number" name="delay_minutes" min="1" max="43200" value="{{ $rule->delay_minutes ?: 15 }}"><small class="form-help">Used only when “After a waiting period” is selected.</small></label>
        </div>

        <details class="notification-template-fields">
            <summary>Customize the message (optional)</summary>
            <label class="field-group"><span>Short heading shown to users</span><input name="title_template" value="{{ $rule->title_template }}" maxlength="180" required></label>
            <label class="field-group"><span>Message shown to users</span><textarea name="body_template" rows="3" maxlength="2000" required>{{ $rule->body_template }}</textarea></label>
            <label class="field-group"><span>Internal explanation for administrators</span><textarea name="description" rows="2" maxlength="1000">{{ $rule->description }}</textarea></label>
            <p><strong>Automatic details you can insert</strong>@foreach($definition['placeholders'] as $placeholder)<code>{{ '{'.$placeholder.'}' }}</code>@endforeach</p>
            <small class="form-help">Text inside braces is filled in automatically. For example, {student_name} becomes the student’s actual name.</small>
        </details>

        <footer>
            <small>Last updated {{ $rule->updated_at?->diffForHumans() ?? 'from system defaults' }} by {{ $rule->updater?->name ?? 'System' }}</small>
            <button class="primary-button compact" type="submit">Save changes</button>
        </footer>
    </form>
@endforeach
</div>
@endsection
