<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shift trainer</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/shifttrainer.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/approvetrainer.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/approvepage.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/admindashboard.css') }}">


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

    <main class="shift-page">
        <header class="shift-topbar">
            <span>Admin</span>

            <a href="login.html" class="logout-link">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </a>
        </header>

        <section class="shift-content">
            <div class="welcome">
                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"
                       aria-hidden="true"></i>
                </div>

                <div>
                    <h1>Hello admin</h1>
                    <p>Welcome to your admin dashboard</p>
                </div>
            </div>

            <section class="shift-card" aria-labelledby="shift-heading">
                <div class="card-heading">
                    <h2 id="shift-heading">Trainer Shift</h2>

                    <span class="heading-icon">
                        <i class="fa-regular fa-calendar-days"
                           aria-hidden="true"></i>
                    </span>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Profile Pic</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Experience</th>
                                <th scope="col">Shift</th>
                                <th scope="col">Edit Shift</th>
                            </tr>
                        </thead>

                      <tbody>
    @forelse ($trainers as $trainer)
        <tr>
            <td>{{ $trainer->firstname }} {{ $trainer->lastname }}</td>

            <td>No photo</td>

            <td>{{ $trainer->mobile }}</td>
            <td>{{ $trainer->experience }} years</td>
            <td>{{ $trainer->shift }}</td>

            <td>
                <button
                    type="button"
                    class="edit-link"
                    aria-label="Edit trainer shift"
                    title="Edit shift is not connected yet"
                    disabled
                >
                    <i class="fa-solid fa-pen-to-square"
                       aria-hidden="true"></i>
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">No trainer shifts found.</td>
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