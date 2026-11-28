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

            <section class="table-card">
    <h1>Edit Trainer</h1>

    @if ($errors->any())
        <ul role="alert" style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        action="{{ route('admin.trainers.update', $trainer->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="field">
            <label for="firstname">First Name</label>
            <input
                type="text"
                id="firstname"
                name="firstname"
                value="{{ old('firstname', $trainer->firstname) }}"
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
                value="{{ old('lastname', $trainer->lastname) }}"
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
                value="{{ old('mobile', $trainer->mobile) }}"
                required
            >
        </div>

        <div class="field">
            <label for="age">Age</label>
            <input
                type="number"
                id="age"
                name="age"
                value="{{ old('age', $trainer->age) }}"
                min="18"
                max="100"
                required
            >
        </div>

        <div class="field">
            <label for="experience">Experience (years)</label>
            <input
                type="number"
                id="experience"
                name="experience"
                value="{{ old('experience', $trainer->experience) }}"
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
                value="{{ old('salary', $trainer->salary) }}"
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

                @foreach (['morning', 'afternoon', 'evening'] as $shift)
                    <option
                        value="{{ $shift }}"
                        @selected(old('shift', $trainer->shift) === $shift)
                    >
                        {{ ucfirst($shift) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username', $trainer->username) }}"
                minlength="3"
                maxlength="50"
                required
            >
        </div>

        <div class="field">
            <label for="password">New Password — optional</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                minlength="12"
                maxlength="72"
            >
            <small>Leave blank to keep the current password.</small>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                minlength="12"
                maxlength="72"
            >
        </div>

        <button type="submit" class="save-button">Save Changes</button>

        <a href="{{ route('viewtrainer') }}">Cancel</a>
    </form>
</section>
        </section>
    </main>
</body>
</html>