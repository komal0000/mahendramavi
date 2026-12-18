{{-- School attendance shortcuts — shown on the admin dashboard only when env school=true. --}}
@if (config('app.school', false))
    <style>
        .school-attendance-icons .stats-card .card-title { font-size: 1.05rem; line-height: 1.3; }
        .school-attendance-icons .stats-card .stats-text { font-size: .85rem; }
        .school-attendance-icons .stats-icon { flex: 0 0 auto; }
        .school-attendance-icons a:hover .stats-card { box-shadow: 0 4px 14px rgba(0,0,0,.12); }
    </style>
    @php
        $today = now()->format('Y-m-d');
        $teachersPresentToday = DB::table('teacher_attendances')->where('date', $today)->where('present', 1)->count();
        $studentsPresentToday = DB::table('attendances')->where('date', $today)->where('present', 1)->count();
        $teachersCount = DB::table('users')->where('role', 3)->count();
        try { $todayBs = \App\Services\NepaliCalendar::formatBs($today); } catch (\Throwable $e) { $todayBs = null; }
        $todayHoliday = DB::table('holidays')->where('date', $today)->value('name');
        $schoolCards = array_filter([
            ['route' => 'admin.student.attendance.index', 'icon' => 'groups', 'title' => 'Student Attendance', 'sub' => $studentsPresentToday . ' present today'],
            ['route' => 'admin.teacherattendance.index', 'icon' => 'supervisor_account', 'title' => 'Teacher Attendance', 'sub' => $teachersPresentToday . ' of ' . $teachersCount . ' present today'],
            ['route' => 'admin.teacher.index', 'icon' => 'people', 'title' => 'Teachers & Classes', 'sub' => $teachersCount . ' teachers'],
            ['route' => 'admin.holiday.index', 'icon' => 'event', 'title' => 'Holidays', 'sub' => $todayHoliday ? 'Today: ' . $todayHoliday : $today],
            ['route' => 'admin.attendance-report.index', 'icon' => 'assessment', 'title' => 'Attendance Report', 'sub' => 'Students & teachers'],
        ], fn ($card) => config('app.attendance', true) || !str_contains($card['route'], 'attendance') && $card['route'] !== 'admin.holiday.index');
    @endphp
    <div class="row stats-row school-attendance-icons mb-3">
        @foreach ($schoolCards as $card)
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <a href="{{ route($card['route']) }}" class="text-decoration-none" style="display:block">
                    <div class="card card-transparent stats-card h-100" style="min-height:96px">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="card-title mb-1">{{ $card['title'] }}</h5>
                                <p class="stats-text mb-0">{{ $card['sub'] }}</p>
                                @if ($loop->first && $todayBs)<p class="stats-text mb-0 text-muted">{{ $todayBs }}</p>@endif
                            </div>
                            <div class="stats-icon change-success"><i class="material-icons">{{ $card['icon'] }}</i></div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endif
