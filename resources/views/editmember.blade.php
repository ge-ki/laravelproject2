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
<link rel="stylesheet" href="{{ asset('CSS/viewmember.css') }}">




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
    <h1>Edit Member</h1>

    @if ($errors->any())
        <ul role="alert" style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        action="{{ route('admin.members.update', $member->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="member-field">
            <label for="memberfirstname">First Name</label>
            <input
                type="text"
                id="memberfirstname"
                name="memberfirstname"
                value="{{ old('memberfirstname', $member->memberfirstname) }}"
                maxlength="100"
                required
            >
        </div>

        <div class="member-field">
            <label for="memberlastname">Last Name</label>
            <input
                type="text"
                id="memberlastname"
                name="memberlastname"
                value="{{ old('memberlastname', $member->memberlastname) }}"
                maxlength="100"
                required
            >
        </div>

        <div class="member-field">
            <label for="membermobile">Mobile</label>
            <input
                type="tel"
                id="membermobile"
                name="membermobile"
                value="{{ old('membermobile', $member->membermobile) }}"
                required
            >
        </div>

        <div class="member-field">
            <label for="memberage">Age</label>
            <input
                type="number"
                id="memberage"
                name="memberage"
                value="{{ old('memberage', $member->memberage) }}"
                min="1"
                max="120"
                required
            >
        </div>

        <div class="member-field">
            <label for="package_id">Package</label>
            <select id="package_id" name="package_id" required>
                <option value="">Select package</option>

                @foreach ($packages as $package)
                    <option
                        value="{{ $package->id }}"
                        @selected(old('package_id', $member->package_id) == $package->id)
                    >
                        {{ $package->packagename }}
                        — {{ $package->packageduration }} months
                    </option>
                @endforeach
            </select>
        </div>

        <div class="member-field">
            <label for="membertrainer">Trainer Name</label>
            <input
                type="text"
                id="membertrainer"
                name="membertrainer"
                value="{{ old('membertrainer', $member->membertrainer) }}"
                maxlength="100"
                required
            >
        </div>

        <div class="member-field">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username', $member->username) }}"
                minlength="3"
                maxlength="50"
                required
            >
        </div>

        <div class="member-field">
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

        <div class="member-field">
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

        <div class="member-field">
            <label for="profilepicture">New Profile Picture — optional</label>

            @if ($member->profilepicture)
                <img
                    src="{{ asset('storage/' . $member->profilepicture) }}"
                    alt="Current profile picture"
                    width="65"
                    height="65"
                    style="object-fit: cover;"
                >
            @endif

            <input
                type="file"
                id="profilepicture"
                name="profilepicture"
                accept="image/jpeg,image/png,image/webp"
            >
        </div>

        <button type="submit" class="member-save-button">
            Save Changes
        </button>

        <a href="{{ route('viewmember') }}">Cancel</a>
    </form>
</section>
    </main>
</body>
</html>