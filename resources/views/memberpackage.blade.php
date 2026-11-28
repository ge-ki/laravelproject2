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


    <main class="main-content">
    

 <main class="main-content">
        <header class="topbar">
            <span>Admin</span>

            <a href="login.html" class="logout-link">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </a>
        </header>

        <section class="trainer-content">
            <div class="welcome">
                <i class="fa-solid fa-dumbbell welcome-icon"
                   aria-hidden="true"></i>

                <div>
                    <h1>Hello admin</h1>
                    <p>Manage Your Gym Trainers</p>
                </div>
            </div>

           <section class="table-card" aria-labelledby="member-heading">
    <div class="table-heading">
        <h2 id="member-heading">Member List</h2>

        <span class="heading-icon">
            <i class="fa-solid fa-user" aria-hidden="true"></i>
        </span>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th scope="col">Member Name</th>
                    <th scope="col">Member Pic</th>
                    <th scope="col">Member Mobile</th>
                    <th scope="col">Package Taken</th>
                    <th scope="col">Package Amount</th>
                 <th scope="col">Trainer Name</th>

                    <th scope="col">Edit</th>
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
                        alt="{{ $member->memberfirstname }} {{ $member->memberlastname }}"
                        class="profile-picture"
                    >
                @else
                    No photo
                @endif
            </td>

            <td>{{ $member->membermobile }}</td>

            <td>
                @if ($member->package)
                    {{ $member->package->packagename }}
                    ({{ $member->package->packageduration }} months)
                @else
                    No package assigned
                @endif
            </td>

            <td>
                @if ($member->package)
                    {{ number_format((float) $member->package->packageamount, 2) }}
                @else
                    —
                @endif
            </td>

            <td>{{ $member->membertrainer }}</td>

            <td>
                <button
                    type="button"
                    class="edit-link"
                    aria-label="Edit member package"
                    title="Edit is not connected yet"
                    disabled
                >
                    <i class="fa-solid fa-pen-to-square"
                       aria-hidden="true"></i>
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">No members found.</td>
        </tr>
    @endforelse
</tbody>

        </table>
    </div>
</section>
    </main>
</body>
</html>