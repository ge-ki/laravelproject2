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

            <a href="{{ route('attendancedashboard') }}">
                <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
                <span>Attendance</span>
            </a>

            <a href="{{ route('equipment') }}">
                <i class="fa-solid fa-wrench" aria-hidden="true"></i>
                <span>Equipment</span>
            </a>
        </nav>
    </aside>

 <main class="equipment-page">
        <header class="equipment-topbar">
            <span>Admin</span>

            <a href="login.html" class="equipment-logout">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </a>
        </header>

        <section class="equipment-content">
            <div class="equipment-welcome">
                <span class="welcome-image"
                      role="img"
                      aria-label="Person lifting weights">🏋️</span>

                <div>
                    <h1>Hello admin</h1>
                    <p>Manage Equipment Of Your Gym</p>
                </div>
            </div>

            <nav class="equipment-cards" aria-label="Equipment management">

                <a href="{{ route('addequipment') }}" class="equipment-card">
                    <i class="fa-solid fa-plus add-icon"
                       aria-hidden="true"></i>
                    <span>Add Equipment</span>
                </a>

                <a href="{{ route('viewequipment') }}" class="equipment-card">
                    <i class="fa-regular fa-eye view-icon"
                       aria-hidden="true"></i>
                    <span>View Equipment</span>
                </a>
            </nav>
        </section>
    </main>

</body>
</html>