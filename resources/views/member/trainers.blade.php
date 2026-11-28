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
         <link rel="stylesheet" href="{{ asset('CSS/sidebar.css') }}">




</head>
<body>
        @include('partials.member-sidebar')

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