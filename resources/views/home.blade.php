<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gym managment system</title>
<link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/aboutus.css') }}">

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

<section class="home-hero">
    <img
        src="{{ asset('images/gym-banner.png') }}"
        alt="Two athletes training with dumbbells"
    >
</section>

<section class="home-introduction">
    <h1>Build a Stronger You</h1>

    <p>
        Every single time you step into the gym, you take another step
        toward your goals. Keep pushing, stay consistent, and believe
        in your progress. Your effort today builds your strength tomorrow.
    </p>
</section>

<section class="home-gallery" aria-label="Fitness illustrations">
    <img
        src="{{ asset('images/workout.png') }}"
        alt="Person exercising on a bench"
    >

    <img
        src="{{ asset('images/weights.png') }}"
        alt="Dumbbells and kettlebell"
    >

    <img
        src="{{ asset('images/fitness.png') }}"
        alt="Person lifting a dumbbell"
    >
</section>
</body>
</html>