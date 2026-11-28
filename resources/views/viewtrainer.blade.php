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

            <section class="table-card" aria-labelledby="trainer-heading">
                <div class="table-heading">
                    <h2 id="trainer-heading">Trainer List</h2>

                    <span class="heading-icon">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="table-scroll">
                    @if (session('success'))
    <p role="status">{{ session('success') }}</p>
@endif
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Profile Pic</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Age</th>
                                <th scope="col">Experience</th>
                                <th scope="col">Salary</th>
                                <th scope="col">Joined</th>
                                <th scope="col">Edit</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>

                      <tbody>
    @forelse ($trainers as $trainer)
        <tr>
            <td>{{ $trainer->firstname }} {{ $trainer->lastname }}</td>

            <td>
                {{-- Your current table has no profile picture column. --}}
                <span>No photo</span>
            </td>

            <td>{{ $trainer->mobile }}</td>
            <td>{{ $trainer->age }}</td>
            <td>{{ $trainer->experience }} years</td>
            <td>{{ number_format((float) $trainer->salary, 2) }}</td>
            <td>{{ $trainer->created_at?->format('F j, Y') }}</td>

           <td>
    <a
        href="{{ route('admin.trainers.edit', $trainer->id) }}"
        class="edit-link"
        aria-label="Edit {{ $trainer->firstname }} {{ $trainer->lastname }}"
    >
        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
    </a>
</td>

<td>
    <form
        action="{{ route('admin.trainers.destroy', $trainer->id) }}"
        method="POST"
        onsubmit="return confirm('Delete this trainer permanently?');"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="delete-button"
            aria-label="Delete {{ $trainer->firstname }} {{ $trainer->lastname }}"
        >
            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
        </button>
    </form>
</td>
        </tr>
    @empty
        <tr>
            <td colspan="9">No trainers found.</td>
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