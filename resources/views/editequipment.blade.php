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
                <link rel="stylesheet" href="{{ asset('CSS/approvetrainer.css') }}">
                 <link rel="stylesheet" href="{{ asset('CSS/approvepage.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/shifttrainer.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/packagedashboard.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/addpackage.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/viewpackage.css') }}">
                <link rel="stylesheet" href="{{ asset('CSS/viewequipment.css') }}">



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
                    <p>View Package</p>
                </div>
            </div>

            <section class="equipment-form-card">
    <h1>Edit Equipment</h1>

    @if ($errors->any())
        <ul role="alert" style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        action="{{ route('admin.equipment.update', $equipment->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="equipment-field">
            <label for="equipmentname">Equipment Name</label>
            <input
                type="text"
                id="equipmentname"
                name="equipmentname"
                value="{{ old('equipmentname', $equipment->equipmentname) }}"
                maxlength="255"
                required
            >
        </div>

        <div class="equipment-field">
            <label for="equipmentdescription">Description</label>
            <input
                type="text"
                id="equipmentdescription"
                name="equipmentdescription"
                value="{{ old('equipmentdescription', $equipment->equipmentdescription) }}"
                maxlength="255"
                required
            >
        </div>

        <div class="equipment-field">
            <label for="equipmentprice">Price</label>
            <input
                type="number"
                id="equipmentprice"
                name="equipmentprice"
                value="{{ old('equipmentprice', $equipment->equipmentprice) }}"
                min="0"
                max="999999999.99"
                step="0.01"
                required
            >
        </div>

        <div class="equipment-field">
            <label for="equipmentunit">Unit</label>
            <input
                type="number"
                id="equipmentunit"
                name="equipmentunit"
                value="{{ old('equipmentunit', $equipment->equipmentunit) }}"
                min="1"
                max="1000000"
                step="1"
                required
            >
        </div>

        @if ($equipment->equipmentpicture)
            <p>Current picture:</p>

            <img
                src="{{ asset('storage/' . $equipment->equipmentpicture) }}"
                alt="{{ $equipment->equipmentname }}"
                width="90"
                height="90"
                style="object-fit: cover; margin-bottom: 15px;"
            >
        @endif

        <div class="picture-field">
            <label for="equipmentpicture">New Picture — optional</label>
            <input
                type="file"
                id="equipmentpicture"
                name="equipmentpicture"
                accept="image/jpeg,image/png,image/webp"
            >
        </div>

        <p>Leave the picture field empty to keep the current image.</p>

        <button type="submit" class="add-button">Save Changes</button>

        <a href="{{ route('viewequipment') }}">Cancel</a>
    </form>
</section>
        </section>
    </main>
</body>
</html>