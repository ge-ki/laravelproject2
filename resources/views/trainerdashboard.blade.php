<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard</title>
     <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
                  <link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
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


    <main class="main-content">
    <header class="topbar">
        <span>Admin</span>

        <a href="login.html" class="logout-link">
            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
            Logout
        </a>
    </header>

    <section class="trainer-content">
        <div class="welcome">
            <div class="admin-avatar">
                <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
            </div>

            <div>
                <h1>Hello admin</h1>
                <p>Manage Trainers For Your Gym</p>
            </div>
        </div>

        <nav class="trainer-cards" aria-label="Trainer management">
<a href="{{ route('addtrainer') }}" class="trainer-card">
                <i class="fa-solid fa-plus icon-add" aria-hidden="true"></i>
                <span>Add Trainer</span>
            </a>

                <a href="{{ route('viewtrainer') }}" class="trainer-card">

                <i class="fa-regular fa-eye icon-view" aria-hidden="true"></i>
                <span>View Trainer</span>
            </a>

<a href="{{ route('admin.trainers.pending') }}" class="trainer-card">
                <i class="fa-solid fa-check icon-approve" aria-hidden="true"></i>
                <span>Approve Trainer</span>
            </a>

          <a href="{{ route('trainershift') }}" class="trainer-card">
    <i class="fa-regular fa-clock icon-shift" aria-hidden="true"></i>
    <span>Trainer Shift</span>
</a>
        </nav>
    </section>
</main>
</body>
</html>