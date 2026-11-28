<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view package</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
                            <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/admindashboard.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/viewpackage.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/approvepage.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/shifttrainer.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/packagedashboard.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/addpackage.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/viewpackage.css') }}">

    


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

 <main class="package-list-page">
        <header class="package-topbar">
            <span>Admin</span>

            <a href="login.html" class="logout-link">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </a>
        </header>

        <section class="package-content">
            <div class="package-welcome">
                <i class="fa-solid fa-dumbbell welcome-icon"
                   aria-hidden="true"></i>

                <div>
                    <h1>Hello admin</h1>
                    <p>Manage Package</p>
                </div>
            </div>

           <section class="edit-card">
    <h1>EDIT PACKAGE</h1>

    @if ($errors->any())
        <ul role="alert" style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        action="{{ route('admin.packages.update', $package->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="package-field">
            <label for="packagename">Package Name</label>
            <input
                type="text"
                id="packagename"
                name="packagename"
                value="{{ old('packagename', $package->packagename) }}"
                maxlength="255"
                required
            >
        </div>

        <div class="package-field">
            <label for="packagedescription">Description</label>
            <input
                type="text"
                id="packagedescription"
                name="packagedescription"
                value="{{ old('packagedescription', $package->packagedescription) }}"
                maxlength="255"
                required
            >
        </div>

        <div class="package-field">
            <label for="packageamount">Amount</label>
            <input
                type="number"
                id="packageamount"
                name="packageamount"
                value="{{ old('packageamount', $package->packageamount) }}"
                min="0"
                max="999999999.99"
                step="0.01"
                required
            >
        </div>

        <div class="package-field">
            <label for="packageduration">Duration (months)</label>
            <input
                type="number"
                id="packageduration"
                name="packageduration"
                value="{{ old('packageduration', $package->packageduration) }}"
                min="1"
                max="120"
                step="1"
                required
            >
        </div>

        <button type="submit" class="update-button">
            UPDATE PACKAGE
        </button>

        <a href="{{ route('viewpackage') }}">Cancel</a>
    </form>
</section>
        </section>
    </main>
</body>
</html>