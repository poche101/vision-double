@php
    $extraLabels = \App\Models\WeeklyTracking::WEEK_EXTRA_LABELS;
    $extraLabel = $extraLabels[$week] ?? null;
    $statusClass = $week < $firstTimer->week ? 'badge-success' : ($week == $firstTimer->week ? 'badge-blue' : 'badge-gray');
    $statusText = $week < $firstTimer->week ? 'Completed' : ($week == $firstTimer->week ? 'Current Week' : 'Upcoming');
@endphp

<div style="border:2px solid var(--border);border-radius:12px;padding:20px;margin-top:16px" id="week-block-{{ $week }}">
    <div class="flex-between mb-4">
        <h3 style="font-size:1rem;font-weight:800;color:var(--primary)">Week {{ $week }} Tracking</h3>
        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
    </div>

    <form id="week-form" onsubmit="return submitWeekForm(event, {{ $firstTimer->id }}, {{ $week }})">
        <div class="grid-2" style="margin-bottom:16px">
            {{-- Service Attendance --}}
            <div>
                <p style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Service Attendance</p>
                @foreach([
                    'sunday' => 'Sunday Service Attendance', 
                    'wednesday' => 'Wednesday Service Attendance', 
                    'cell_meeting' => 'Cell Meeting Attendance', 
                    'foundation' => 'Foundation School Attendance'
                ] as $key => $label)
                    @if($isEditable)
                        <div class="form-check">
                            <input type="checkbox" id="chk-{{ $key }}" name="{{ $key }}" value="1" {{ $tracking->$key ? 'checked' : '' }}>
                            <label for="chk-{{ $key }}">{{ $label }}</label>
                        </div>
                    @else
                        <div style="padding:6px 0;font-size:.84rem;display:flex;gap:8px;align-items:center">
                            {{ $tracking->$key === true ? '✅' : ($tracking->$key === false ? '❌' : '⬜') }} {{ $label }}
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Special Activities --}}
            <div>
                <p style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Special Activities</p>
                
                {{-- Global Communion Service --}}
                @if($isEditable)
                    <div class="form-check">
                        <input type="checkbox" id="chk-communion" name="global_communion" value="1" {{ $tracking->global_communion ? 'checked' : '' }}>
                        <label for="chk-communion">Global Communion Service</label>
                    </div>
                @else
                    <div style="padding:6px 0;font-size:.84rem;display:flex;gap:8px;align-items:center">
                        {{ $tracking->global_communion === true ? '✅' : ($tracking->global_communion === false ? '❌' : '⬜') }} Global Communion Service
                    </div>
                @endif

                {{-- Dynamic Extra Activity (Monthly Prayer & Fasting / Week-based label) --}}
                @if($extraLabel)
                    @if($isEditable)
                        <div class="form-check">
                            <input type="checkbox" id="chk-extra" name="extra_value" value="1" {{ $tracking->extra_value ? 'checked' : '' }}>
                            <label for="chk-extra">{{ $extraLabel }}</label>
                        </div>
                    @else
                        <div style="padding:6px 0;font-size:.84rem;display:flex;gap:8px;align-items:center">
                            {{ $tracking->extra_value === true ? '✅' : ($tracking->extra_value === false ? '❌' : '⬜') }} {{ $extraLabel }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Testimony / Praise Report</label>
                @if($isEditable)
                    <textarea class="form-control" name="testimony" rows="3" placeholder="Enter testimony...">{{ $tracking->testimony }}</textarea>
                @else
                    <div style="padding:10px;background:#f8fafc;border-radius:8px;font-size:.84rem">{{ $tracking->testimony ?: 'No testimony recorded' }}</div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">Concerns / Prayer Points</label>
                @if($isEditable)
                    <textarea class="form-control" name="concern" rows="3" placeholder="Enter concern...">{{ $tracking->concern }}</textarea>
                @else
                    <div style="padding:10px;background:#f8fafc;border-radius:8px;font-size:.84rem">{{ $tracking->concern ?: 'No concerns recorded' }}</div>
                @endif
            </div>
        </div>

        @if($isEditable)
            <div class="flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary">@svgicon('save') {{ $week < 6 ? "Save & Unlock Week ".($week + 1) : 'Save Week 6 (Final)' }}</button>
            </div>
        @elseif($week < $firstTimer->week)
            <div class="alert alert-success">✅ Week {{ $week }} tracking was completed.</div>
            @if($tracking->submitted_by)
                <p class="text-sm text-muted" style="margin-top:6px">Submitted by {{ optional($tracking->submitter)->name ?? 'Follow-Up Officer' }}{{ $tracking->submitted_at ? ' on '.$tracking->submitted_at->format('M j, Y') : '' }}</p>
            @endif
        @elseif($week == $firstTimer->week)
            <div class="alert alert-info">
                @if(auth()->user()->isOfficer())
                    ⏳ This is not your assigned first-timer — you cannot edit this record.
                @else
                    ⏳ Awaiting submission from the Follow-Up Officer for this week.
                @endif
            </div>
        @else
            <div class="alert alert-info">⏳ This week is not yet active. Week {{ $firstTimer->week }} must be completed first.</div>
        @endif
    </form>
</div>