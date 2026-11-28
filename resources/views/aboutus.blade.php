<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>

    <link rel="stylesheet" href="{{ asset('CSS/aboutus.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">

</head>
<body>
  
    
    <header >
<div class="div1">
    <h5 class="h51">Gym Management System</h5>
</div>
<div class="div2">
    <ul class="ul1">
<li class="li3">
    <a href="{{ route('home') }}" class="aa">Home</a>
</li>
        <li class="li4"><a href="{{ route('memberlogin') }}" class="aa">Member</a></li>
<li class="li5">
    <a href="{{ route('trainerlogin') }}" class="aa">Trainer</a>
</li>
         <li class="li5"><a href="{{ route('adminlogin') }}" class="aa">Admin</a></li>
<li class="li7">
    <a href="{{ route('aboutus') }}" class="aa1">About Us</a>
</li>
    </ul>
</div>

</header>

    <main class="about-content">
                <h1>About Us !</h1>

        <h2>Hello Gymnast</h2>

        <p class="about-quote">
            “Exercise not only changes your body. It changes your mind,
            your attitude, and your mood.”
        </p>

        <hr>

        <p class="explore-text">Explore our Website.</p>

        <a href="{{ route('home') }}" class="home-button">HOME</a>
    </main>

    <footer class="about-footer">
        <p>Gym Management System</p>
        <p>Copyright &copy; {{ date('Y') }} Gym Management System</p>
    </footer>
</body>
</html>