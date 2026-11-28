<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>package dashboard</title>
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



</head>
<body>
   
    <aside class="sidebar">
        <h2>Gym Management System</h2>

        <nav aria-label="Main navigation">
            <a href="{{ route('1trainerdashboard') }}" class="active" aria-current="page">
                <i class="fa-solid fa-house" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
 <a href="{{ route('trainer.members') }}">
    <i class="fa-solid fa-users" aria-hidden="true"></i>
    <span>All Members</span>
</a>


<a href="{{ route('trainer.my-members') }}">
    <i class="fa-solid fa-user" aria-hidden="true"></i>
    <span>My Members</span>
</a>

           <a href="{{ route('trainer.attendance') }}">
    <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
    <span>Take Attendance</span>
</a>

            <a href="{{ route('trainer.viewattendance') }}">
    <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
    <span>View Attendance</span>
</a>
         

          <a href="{{ route('trainer.packages') }}">
    <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
    <span>Package</span>
</a>

     <a href="{{ route('trainer.equipment') }}">
    <i class="fa-solid fa-wrench" aria-hidden="true"></i>
    <span>Equipment</span>
</a>
        </nav>
    </aside>


    
</body>
</html>