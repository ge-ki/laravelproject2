<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View trainer</title>
     <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/admindashboard.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/viewmember.css') }}">
<link rel="stylesheet" href="{{ asset('CSS/viewattendance.css') }}">





</head>
<body>
    
     <aside class="sidebar">
        <h2>Gym Management System</h2>

        <nav aria-label="Main navigation">
            <a href="{{ route('admin.dashboard') }}" class="active" aria-current="page">
                <i class="fa-solid fa-house" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>


          <a href="{{ route('trainerdashboard') }}">
    <i class="fa-solid fa-user-tie" aria-hidden="true"></i>
    <span>Trainer</span>
</a>

        <a href="{{ route('packagedashboard') }}">
                <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                <span>Package</span>
            </a>

             <a href="{{ route('memberdashboard') }}">
                <i class="fa-solid fa-user" aria-hidden="true"></i>
                <span>Member</span>
            </a>

             <a href="{{route('attendancedashboard')}}">
                <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
                <span>Attendance</span>
            </a>

            <a href="{{ route('equipment') }}">
                <i class="fa-solid fa-wrench" aria-hidden="true"></i>
                <span>Equipment</span>
            </a>
        </nav>
    </aside>


     <main class="view-attendance-page">
        <header class="attendance-topbar">
            <span>Admin</span>
            <a href="{{ route('viewattendance') }}">Back to members</a>
        </header>

        <section class="attendance-content">
            <section class="attendance-card">
                <div class="attendance-heading">
                    <h1>
                        {{ $member->memberfirstname }}
                        {{ $member->memberlastname }} — Attendance
                    </h1>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr>
                                    <td>
                                        {{ $attendance->attendance_date->format('F j, Y') }}
                                    </td>
                                    <td class="present-label">Present</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2">
                                        No attendance recorded.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <nav class="attendance-pagination"
                     aria-label="Attendance pages">
                    @if ($attendances->previousPageUrl())
                        <a href="{{ $attendances->previousPageUrl() }}">
                            Previous
                        </a>
                    @endif

                    <span>Page {{ $attendances->currentPage() }}</span>

                    @if ($attendances->nextPageUrl())
                        <a href="{{ $attendances->nextPageUrl() }}">
                            Next
                        </a>
                    @endif
                </nav>
            </section>
        </section>
    </main>
</body>
</html>