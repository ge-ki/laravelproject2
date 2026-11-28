<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>equipment</title>
 <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
                            <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/admindashboard.css') }}">
            

        <link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/approvetrainer.css') }}">
                 <link rel="stylesheet" href="{{ asset('CSS/approvepage.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/shifttrainer.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/packagedashboard.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/editpackage.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/equipment.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/memberdashboard.css') }}">

                <link rel="stylesheet" href="{{ asset('CSS/memberdashboard.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/addmember.css') }}">
                 <link rel="stylesheet" href="{{ asset('CSS/addattendance.css') }}">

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

 <main class="member-page">
 <main class="add-member-page">
    <header class="member-topbar">
        <span>Admin</span>

        <a href="/login" class="member-logout">
            <i class="fa-solid fa-right-from-bracket"
               aria-hidden="true"></i>
            Logout
        </a>
    </header>

    <section class="add-member-card" aria-labelledby="member-heading">
      

 <main class="attendance-page">
        <header class="attendance-topbar">
            <span>Attendance: {{ $today }}</span>
        </header>

        <section class="attendance-content">
            <div class="attendance-welcome">
                <i class="fa-solid fa-dumbbell" aria-hidden="true"></i>

                <div>
                    <h1>Hello admin</h1>
                    <p>Manage Your Gym Member Attendance</p>
                </div>
            </div>

            @if (session('success'))
                <p class="attendance-message" role="status">
                    {{ session('success') }}
                </p>
            @endif

            @if ($errors->any())
                <ul class="attendance-errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <section class="attendance-card"
                     aria-labelledby="attendance-heading">
                <div class="attendance-heading">
                    <h2 id="attendance-heading">Member List</h2>

                    <span class="heading-icon">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Profile Pic</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Age</th>
                                <th scope="col">Package</th>
                                <th scope="col">Take Attendance</th>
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
                                        @if (in_array($member->id, $attendedMemberIds))
                                            <span class="present-label">
                                                Present
                                            </span>
                                        @else
                                            <form
                                                action="{{ route('addattendance.store') }}"
                                                method="POST"
                                            >
                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="member_id"
                                                    value="{{ $member->id }}"
                                                >

                                                <button
                                                    type="submit"
                                                    class="attendance-button"
                                                    aria-label="Mark {{ $member->memberfirstname }} present today"
                                                >
                                                    <i class="fa-solid fa-plus"
                                                       aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @endif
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
            </section>
        </section>
    </main>

</body>
</html>