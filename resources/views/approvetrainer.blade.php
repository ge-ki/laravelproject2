<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>approve trainer</title>
     <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
              <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/admindashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/approvetrainer.css') }}">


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

            <a href="attendance.html">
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
    

      <main class="pending-page">
        <header class="pending-topbar">
            <span>Admin</span>

            <a href="login.html" class="logout-link">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </a>
        </header>

        <section class="pending-content">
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

            <section class="pending-card" aria-labelledby="pending-heading">
                <div class="card-heading">
                    <h2 id="pending-heading">Pending Trainer List</h2>

                    <span class="heading-icon">
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="table-scroll">
                   @if (session('success'))
    <p role="status">{{ session('success') }}</p>
@endif

@if ($errors->any())
    <ul role="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Mobile</th>
            <th>Age</th>
            <th>Experience</th>
            <th>Requested Date</th>
            <th>Approve</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($trainers as $trainer)
            <tr>
                <td>{{ $trainer->firstname }} {{ $trainer->lastname }}</td>
                <td>{{ $trainer->mobile }}</td>
                <td>{{ $trainer->age }}</td>
                <td>{{ $trainer->experience }} years</td>
                <td>{{ $trainer->created_at->format('F j, Y') }}</td>

                <td>
                    <form
                        action="{{ route('admin.trainers.approve', $trainer->id) }}"
                        method="POST"
                    >
                        @csrf

                        <label for="salary-{{ $trainer->id }}">Salary</label>
                        <input
                            type="number"
                            id="salary-{{ $trainer->id }}"
                            name="salary"
                            min="0"
                            max="999999999.99"
                            step="0.01"
                            required
                        >

                        <label for="shift-{{ $trainer->id }}">Shift</label>
                        <select
                            id="shift-{{ $trainer->id }}"
                            name="shift"
                            required
                        >
                            <option value="">Select shift</option>
                            <option value="morning">Morning</option>
                            <option value="afternoon">Afternoon</option>
                            <option value="evening">Evening</option>
                        </select>

                        <button type="submit">✓ Accept</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No pending trainers.</td>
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