<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Progress Report - {{ $student->student_code }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            padding: 40px;
            color: #333;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #5B8DEF;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .header h1 {
            font-size: 28px;
            margin: 0;
            color: #5B8DEF;
            font-weight: 700;
        }
        .header .subtitle {
            color: #777;
            margin: 5px 0 0;
            font-size: 14px;
        }
        .header .badge {
            display: inline-block;
            background: #7FD6C2;
            color: white;
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .student-info {
            background: #F8FAFC;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #E2E8F0;
        }
        .student-info table {
            width: 100%;
        }
        .student-info td {
            padding: 5px 10px;
            font-size: 13px;
        }
        .student-info .label {
            font-weight: 600;
            color: #555;
            width: 120px;
        }
        .student-info .value {
            color: #1E293B;
        }
        .summary {
            display: flex;
            gap: 15px;
            margin: 20px 0 25px;
        }
        .summary-box {
            flex: 1;
            background: #F8FAFC;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #E2E8F0;
        }
        .summary-box .number {
            font-size: 28px;
            font-weight: 700;
            color: #1E293B;
        }
        .summary-box .label {
            font-size: 11px;
            color: #777;
            margin-top: 4px;
        }
        .summary-box .sub-label {
            font-size: 11px;
            color: #5B8DEF;
            margin-top: 2px;
            font-weight: 600;
        }
        .summary-box.rating .number { color: #5B8DEF; }
        .summary-box.sessions .number { color: #7FD6C2; }
        .summary-box.perfect .number { color: #FFD166; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px;
            font-size: 12px;
        }
        th {
            background: #5B8DEF;
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
        }
        td {
            padding: 8px 12px;
            border-bottom: 1px solid #E2E8F0;
            vertical-align: middle;
        }
        tr:nth-child(even) {
            background: #F8FAFC;
        }
        .rating-stars {
            color: #FFD166;
            font-size: 14px;
            letter-spacing: 1px;
        }
        .rating-label {
            font-size: 11px;
            font-weight: 600;
            margin-left: 5px;
        }
        .rating-label.excellent { color: #10B981; }
        .rating-label.good { color: #3B82F6; }
        .rating-label.average { color: #F59E0B; }
        .rating-label.fair { color: #F97316; }
        .rating-label.poor { color: #EF4444; }

        .notes-cell {
            max-width: 180px;
            word-wrap: break-word;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #E2E8F0;
            padding-top: 15px;
            margin-top: 25px;
            color: #999;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
        }
        .footer .page {
            color: #999;
        }
        .footer .date {
            color: #999;
        }
        .overall-rating {
            background: #FFD16620;
            border: 1px solid #FFD166;
            border-radius: 8px;
            padding: 10px 20px;
            display: inline-block;
        }
        .text-center { text-align: center; }

        .parent-message {
            background: #7FD6C220;
            border: 1px solid #7FD6C2;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        .parent-message p {
            margin: 0;
            font-size: 13px;
            color: #065F46;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #999;
        }
        .empty-state .icon { font-size: 48px; margin-bottom: 10px; }

        /* Updated star styles */
        .star-filled {
            color: #FFD166;
            font-size: 14px;
        }
        .star-empty {
            color: #D1D5DB;
            font-size: 14px;
        }
        .star-half {
            color: #FFD166;
            font-size: 14px;
            position: relative;
        }
        .rating-number {
            font-size: 11px;
            color: #999;
            margin-left: 4px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>SynTra</h1>
        <p class="subtitle">Parent Progress Report</p>
        <span class="badge">Parent Portal</span>
        <p style="font-size: 11px; color: #999; margin-top: 4px;">
            Generated: {{ $generated_at }}
        </p>
    </div>

    <div class="parent-message">
        <p>Here is {{ $student->student_code }}'s progress report. Keep up the great support at home!</p>
    </div>

    <div class="student-info">
        <table>
            <tr>
                <td class="label">Student</td>
                <td class="value"><strong>{{ $student->student_code }}</strong></td>
                <td class="label">Teacher</td>
                <td class="value">{{ $student->teacher->name ?? 'Unassigned' }}</td>
            </tr>
            <tr>
                <td class="label">Total Sessions</td>
                <td class="value">{{ $totalSessions }}</td>
                <td class="label">Average Rating</td>
                <td class="value">
                    <span class="overall-rating">
                        {{ number_format($avgRating ?? 0, 1) }} / 5.0
                    </span>
                </td>
            </tr>
            @if($lastSession)
            <tr>
                <td class="label">Last Session</td>
                <td class="value" colspan="3">{{ date('F d, Y', strtotime($lastSession->session_date)) }}</td>
            </tr>
            @endif
        </table>
    </div>

    @if($totalSessions > 0)
    <div class="summary">
        <div class="summary-box sessions">
            <div class="number">{{ $totalSessions }}</div>
            <div class="label">Total Sessions</div>
        </div>
        <div class="summary-box rating">
            <div class="number">{{ number_format($avgRating ?? 0, 1) }}</div>
            <div class="label">Average Rating</div>
            <div class="sub-label">{{ number_format($avgRating ?? 0, 1) }} / 5.0</div>
        </div>
        <div class="summary-box perfect">
            @php
                $perfectCount = $progress->where('rating', 5)->count();
                $perfectPercentage = $totalSessions > 0 ? round(($perfectCount / $totalSessions) * 100) : 0;
            @endphp
            <div class="number">{{ $perfectPercentage }}%</div>
            <div class="label">Perfect Sessions</div>
            <div class="sub-label">{{ $perfectCount }} of {{ $totalSessions }} sessions</div>
        </div>
    </div>

    <h3 style="margin-top: 20px; margin-bottom: 10px; font-size: 16px; color: #1E293B;">
        Session History
    </h3>
    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Date</th>
                <th style="width: 30%;">Target Skill</th>
                <th style="width: 25%;">Rating</th>
                <th style="width: 30%;">Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($progress as $record)
            <tr>
                <td>{{ date('M d, Y', strtotime($record->session_date)) }}</td>
                <td>
                    @php
                        $skill = $record->target_skill ?? '—';
                        $skill = ucfirst($skill);
                    @endphp
                    {{ $skill }}
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                        <!-- Updated stars with HTML entities and half-star support -->
                        <span class="rating-stars">
                            @php
                                $rating = (float) $record->rating;
                                $full = floor($rating);
                                $half = ($rating - $full) >= 0.5 ? 1 : 0;
                                $empty = 5 - $full - $half;
                            @endphp
                            @for($i = 1; $i <= $full; $i++)
                                <span class="star-filled">&#x2605;</span>
                            @endfor
                            @if($half)
                                <span class="star-half">&#x2605;</span>
                            @endif
                            @for($i = 1; $i <= $empty; $i++)
                                <span class="star-empty">&#x2606;</span>
                            @endfor
                        </span>
                        <span class="rating-label
                            @if($record->rating >= 5) excellent
                            @elseif($record->rating >= 4) good
                            @elseif($record->rating >= 3) average
                            @elseif($record->rating >= 2) fair
                            @else poor @endif
                        ">
                            @if($record->rating >= 5) Excellent
                            @elseif($record->rating >= 4) Good
                            @elseif($record->rating >= 3) Average
                            @elseif($record->rating >= 2) Fair
                            @else Poor @endif
                        </span>
                        <span class="rating-number">({{ $record->rating }}/5)</span>
                    </div>
                </td>
                <td class="notes-cell">
                    @php
                        $notes = $record->post_notes ?? $record->notes ?? null;
                    @endphp
                    @if($notes)
                        {{ $notes }}
                    @else
                        <span style="color: #CBD5E1;">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <div class="icon">📋</div>
        <p style="font-size: 16px; font-weight: 500;">No sessions recorded</p>
        <p style="font-size: 12px; color: #CBD5E1;">Your child hasn't completed any sessions yet.</p>
    </div>
    @endif

    <div class="footer">
        <span class="date">Generated on {{ $generated_at }}</span>
    </div>

</body>
</html>
