<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add equipment</title>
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
                <link rel="stylesheet" href="{{ asset('CSS/addequipment.css') }}">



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

    <main class="main-content">
   

      <main class="add-equipment-page">
        <header class="equipment-topbar">
            <span>Admin</span>

            <a href="login.html" class="logout-link">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </a>
        </header>

        <section class="equipment-form-card" aria-label="Add equipment">
            <!-- Replace /equipment/add with your backend upload URL. -->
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
           

<form action="{{ route('addequipment.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    <div class="field">
        <label for="equipmentname">Equipment Name</label>
        <input
            type="text"
            id="equipmentname"
            name="equipmentname"
            value="{{ old('equipmentname') }}"
            maxlength="255"
            required
        >
    </div>

    <div class="field">
        <label for="equipmentdescription">Description</label>
        <input
            type="text"
            id="equipmentdescription"
            name="equipmentdescription"
            value="{{ old('equipmentdescription') }}"
            maxlength="255"
            required
        >
    </div>

    <div class="field">
        <label for="equipmentprice">Price</label>
        <input
            type="number"
            id="equipmentprice"
            name="equipmentprice"
            value="{{ old('equipmentprice') }}"
            min="0"
            max="999999999.99"
            step="0.01"
            required
        >
    </div>

    <div class="field">
        <label for="equipmentunit">Unit</label>
        <input
            type="number"
            id="equipmentunit"
            name="equipmentunit"
            value="{{ old('equipmentunit') }}"
            min="1"
            max="1000000"
            step="1"
            required
        >
    </div>

    <div class="picture-field">
        <label for="equipmentpicture">Picture</label>
        <input
            type="file"
            id="equipmentpicture"
            name="equipmentpicture"
            accept="image/jpeg,image/png,image/webp"
            required
        >
    </div>

    <button type="submit" class="save-button">Add Equipment</button>
</form>
        </section>
    </main>
</body>
</html>