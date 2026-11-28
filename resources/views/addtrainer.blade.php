<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add trainer</title>
   <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
                <link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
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
    <header class="topbar">
        <span>Admin</span>

        <a href="login.html" class="logout-link">
            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
            Logout
        </a>
    </header>

     <main class="main-content">
    

        <section class="form-container">
            <h1>Add Trainer</h1>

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

<form action="{{ route('addtrainer.store') }}" method="POST">
    @csrf

    <div class="field">
        <label for="firstname">First Name</label>
        <input
            type="text"
            id="firstname"
            name="firstname"
            value="{{ old('firstname') }}"
            placeholder="First Name"
            autocomplete="given-name"
            maxlength="100"
            required
        >
    </div>

    <div class="field">
        <label for="lastname">Last Name</label>
        <input
            type="text"
            id="lastname"
            name="lastname"
            value="{{ old('lastname') }}"
            placeholder="Last Name"
            autocomplete="family-name"
            maxlength="100"
            required
        >
    </div>

    <div class="field">
        <label for="mobile">Mobile</label>
        <input
            type="tel"
            id="mobile"
            name="mobile"
            value="{{ old('mobile') }}"
            placeholder="Mobile number"
            autocomplete="tel"
            pattern="\+?[0-9]{7,15}"
            title="Enter 7–15 digits, optionally starting with +"
            required
        >
    </div>

    <div class="field">
        <label for="age">Age</label>
        <input
            type="number"
            id="age"
            name="age"
            value="{{ old('age') }}"
            min="18"
            max="100"
            step="1"
            required
        >
    </div>

    <div class="field">
        <label for="experience">Experience (years)</label>
        <input
            type="number"
            id="experience"
            name="experience"
            value="{{ old('experience') }}"
            min="0"
            max="80"
            step="0.5"
            required
        >
    </div>

    <div class="field">
        <label for="salary">Salary</label>
        <input
            type="number"
            id="salary"
            name="salary"
            value="{{ old('salary', '0') }}"
            min="0"
            max="999999999.99"
            step="0.01"
            required
        >
    </div>

    <div class="field">
        <label for="shift">Shift</label>
        <select id="shift" name="shift" required>
            <option value="">Select shift</option>
            <option value="morning" @selected(old('shift') === 'morning')>
                Morning
            </option>
            <option value="afternoon" @selected(old('shift') === 'afternoon')>
                Afternoon
            </option>
            <option value="evening" @selected(old('shift') === 'evening')>
                Evening
            </option>
        </select>
    </div>

    <div class="field">
        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            placeholder="Username"
            autocomplete="username"
            minlength="3"
            maxlength="50"
            pattern="[A-Za-z0-9_]+"
            title="Use letters, numbers, and underscores only"
            required
        >
    </div>

    <div class="field">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
            minlength="12"
            maxlength="72"
            required
        >
    </div>

    <div class="field">
        <label for="password_confirmation">Confirm Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            autocomplete="new-password"
            minlength="12"
            maxlength="72"
            required
        >
    </div>

    <button type="submit" class="save-button">Add Trainer</button>
</form>
        </section>
    </main>

</body>
</html>