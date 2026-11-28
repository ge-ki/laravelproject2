<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View trainer</title>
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
                

               <div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Profile Picture</th>
                <th scope="col">Mobile</th>
                <th scope="col">Age</th>
                <th scope="col">Package</th>
                <th scope="col">View Attendance</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>
                        {{ $member->memberfirstname }}
                        {{ $member->memberlastname }}
                    </td>

                    <td>
                        @if ($member->profilepicture)
                            <img
                                src="{{ asset('storage/' . $member->profilepicture) }}"
                                alt="{{ $member->memberfirstname }}"
                                class="member-photo"
                            >
                        @else
                            No photo
                        @endif
                    </td>

                    <td>{{ $member->membermobile }}</td>
                    <td>{{ $member->memberage }}</td>

                    <td>
                        @if ($member->package)
                            {{ $member->package->packagename }}
                            [{{ $member->package->packageduration }} months]
                        @else
                            No package assigned
                        @endif
                    </td>

                    <td>
                        <a
                            href="{{ route('attendance.member', $member->id) }}"
                            class="view-attendance-link"
                            aria-label="View attendance for {{ $member->memberfirstname }}"
                        >
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No members found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<nav class="attendance-pagination" aria-label="Member pages">
    @if ($members->previousPageUrl())
        <a href="{{ $members->previousPageUrl() }}">Previous</a>
    @endif

    <span>Page {{ $members->currentPage() }}</span>

    @if ($members->nextPageUrl())
        <a href="{{ $members->nextPageUrl() }}">Next</a>
    @endif
</nav>
            </section>
        </section>
    </main>

</body>
</html>