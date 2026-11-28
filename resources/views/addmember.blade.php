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
                <link rel="stylesheet" href="{{ asset('CSS/memberdashboard.css') }}">

                <link rel="stylesheet" href="{{ asset('CSS/memberdashboard.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/addmember.css') }}">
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

 <main class="member-page">
 <main class="add-member-page">
    <header class="member-topbar">
        <span>Admin</span>

        <a href="/login" class="member-logout">
            <i class="fa-solid fa-right-from-bracket"
               aria-hidden="true"></i>
            Logout
        </a>
    </header>

    <section class="add-member-card" aria-labelledby="member-heading">
        <div class="member-card-heading">
            <h1 id="member-heading">ADD MEMBER</h1>

            <span class="member-heading-icon">
                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
            </span>
        </div>

<main class="add-member-page">
@if ($errors->any())
    <ul role="alert" style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
<form action="{{ route('addmember.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf            

            <div class="member-field">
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

            <div class="member-field">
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

            <div class="member-field">
                <label for="mobile">Mobile</label>
                <input
                    type="tel"
                    id="mobile"
                    name="mobile"
                    value="{{ old('mobile') }}"
                    autocomplete="tel"
                    required
                >
            </div>

            <div class="member-field">
                <label for="age">Age</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    value="{{ old('age') }}"
                    placeholder="Age"
                    min="1"
                    max="120"
                    step="1"
                    required
                >
            </div>

          <div class="member-field">
    <label for="package_id">Select Package</label>

    <select id="package_id" name="package_id" required>
        <option value="">Select package</option>

        @foreach ($packages as $package)
            <option
                value="{{ $package->id }}"
                @selected(old('package_id') == $package->id)
            >
                {{ $package->packagename }}
                — {{ $package->packageduration }} months
                — {{ number_format((float) $package->packageamount, 2) }}
            </option>
        @endforeach
    </select>
</div>

             <div class="member-field">
                <label for="trainer">Trainer</label>
                <input
                    type="text"
                    id="trainer"
                    name="trainer"
                    value="{{ old('trainer') }}"
                    placeholder="Trainer"
                    required
                >
            </div>

            <div class="member-field">
                <label for="username">User Name</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="User Name"
                    required
                >
            </div>
 <div class="member-field">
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

<div class="member-field">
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

<div class="member-field">
    <label for="picture">Profile Picture</label>
    <input
        type="file"
        id="picture"
        name="picture"
        accept="image/jpeg,image/png,image/webp"
        required
    >
</div>

            <button type="submit" class="member-save-button">
                Add Member
            </button>
                 
                
            


          
        </form>
    </section>
</main>
</body>
</html>