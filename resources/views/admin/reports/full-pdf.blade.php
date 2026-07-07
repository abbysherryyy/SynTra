<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>System Overview Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            padding: 30px;
            color: #333;
            font-size: 11px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #5B8DEF;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
            color: #5B8DEF;
        }
        .header .subtitle {
            color: #777;
            margin: 5px 0 0;
            font-size: 12px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #1E293B;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 6px;
        }
        .summary-cards {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .summary-card {
            flex: 1;
            min-width: 70px;
            background: #F8FAFC;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #E2E8F0;
        }
        .summary-card .number {
            font-size: 20px;
            font-weight: 700;
            color: #1E293B;
        }
        .summary-card .label {
            font-size: 10px;
            color: #777;
            margin-top: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 15px;
            font-size: 10px;
        }
        th {
            background: #5B8DEF;
            color: white;
            padding: 6px 8px;
            text-align: left;
            font-size: 10px;
        }
        td {
            padding: 5px 8px;
            border-bottom: 1px solid #E2E8F0;
        }
        tr:nth-child(even) {
            background: #F8FAFC;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #E2E8F0;
            padding-top: 15px;
            margin-top: 20px;
            color: #999;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
        }
        .footer .page {
            color: #999;
        }
        .footer .date {
            color: #999;
        }

        /* Star styles */
        .star-filled {
            color: #FFD166;
            font-size: 12px;
        }
        .star-half {
            color: #FFD166;
            font-size: 12px;
            position: relative;
        }
        .star-empty {
            color: #D1D5DB;
            font-size: 12px;
        }
        .rating-text {
            font-size: 10px;
            font-weight: 600;
            margin-left: 2px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>SynTra</h1>
        <p class="subtitle">System Overview Report</p>
        <p style="font-size: 10px; color: #999;">Generated: {{ $generated_at }}</p>
        @if($from_date && $to_date)
            <p style="font-size: 10px; color: #999; margin-top: 2px;">
                Period: {{ date('M d, Y', strtotime($from_date)) }} - {{ date('M d, Y', strtotime($to_date)) }}
            </p>
        @else
            <p style="font-size: 10px; color: #999; margin-top: 2px;">Period: All time</p>
        @endif
    </div>

    <!-- Executive Summary -->
    <div class="section-title">Executive Summary</div>
    <div class="summary-cards">
        <div class="summary-card">
            <div class="number">{{ $totalTeachers }}</div>
            <div class="label">Teachers</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $totalStudents }}</div>
            <div class="label">Students</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $totalParents }}</div>
            <div class="label">Parents</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $totalSessions }}</div>
            <div class="label">Sessions</div>
        </div>
        <div class="summary-card">
            <div class="number">{{ $avgRating }}</div>
            <div class="label">Avg Rating</div>
        </div>
    </div>

    <!-- Teacher Performance -->
    <div class="section-title">Teacher Performance</div>
    <table>
        <thead>
            <tr>
                <th>Teacher</th>
                <th>Students</th>
                <th>Sessions</th>
                <th>Avg Rating</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teacherPerformance as $teacher)
            <tr>
                <td>{{ $teacher['name'] }}</td>
                <td>{{ $teacher['students'] }}</td>
                <td>{{ $teacher['sessions'] }}</td>
                <td>
                    @if($teacher['avg_rating'] != '—')
                        @php
                            $rating = (float) $teacher['avg_rating'];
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
                        <span class="rating-text">({{ $teacher['avg_rating'] }})</span>
                    @else
                        —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Student Overview -->
    <div class="section-title">Student Overview</div>
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Teacher</th>
                <th>Sessions</th>
                <th>Avg Rating</th>
                <th>Last Session</th>
            </tr>
        </thead>
        <tbody>
            @foreach($studentOverview as $student)
            <tr>
                <td>{{ $student['code'] }}</td>
                <td>{{ $student['teacher'] }}</td>
                <td>{{ $student['sessions'] }}</td>
                <td>
                    @if($student['avg_rating'] != '—')
                        @php
                            $rating = (float) $student['avg_rating'];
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
                        <span class="rating-text">({{ $student['avg_rating'] }})</span>
                    @else
                        —
                    @endif
                </td>
                <td>{{ $student['last_session'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Parent Summary -->
    <div class="section-title">Parent Summary</div>
    <table>
        <thead>
            <tr>
                <th>Parent</th>
                <th>Email</th>
                <th>Child</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parentSummary as $parent)
            <tr>
                <td>{{ $parent['name'] }}</td>
                <td>{{ $parent['email'] }}</td>
                <td>{{ $parent['child'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Session History -->
    <div class="section-title">Session History (Last 50)</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Student</th>
                <th>Teacher</th>
                <th>Target Skill</th>
                <th>Rating</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sessionHistory as $session)
            <tr>
                <td>{{ $session['date'] }}</td>
                <td>{{ $session['student'] }}</td>
                <td>{{ $session['teacher'] }}</td>
                <td>{{ $session['target_skill'] }}</td>
                <td>
                    @php
                        $rating = (float) $session['rating'];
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
                    <span class="rating-text">({{ $session['rating'] }}/5)</span>
                </td>
                <td>{{ $session['notes'] }}</td>
            </tr>
            @endforeach
            @if(count($sessionHistory) == 0)
            <tr>
                <td colspan="6" style="text-align:center; color:#999;">No sessions recorded yet.</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <span class="date">Generated on {{ $generated_at }}</span>
    </div>

</body>
</html>
