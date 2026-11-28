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

            <section class="package-table-card"
                     aria-labelledby="package-heading">

                <div class="table-heading">
                    <h2 id="package-heading">Equipment List</h2>

                    <span class="heading-icon">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="table-scroll">
                    @if (session('success'))
    <p role="status">{{ session('success') }}</p>
@endif
                    <table>
<thead>
    <tr>
        <th scope="col">Name</th>
        <th scope="col">Description</th>
        <th scope="col">Price</th>
        <th scope="col">Unit</th>
        <th scope="col">Picture</th>
        <th scope="col">Edit</th>
        <th scope="col">Delete</th>
    </tr>
</thead>

<tbody>
    @forelse ($equipments as $equipment)
        <tr>
            <td>{{ $equipment->equipmentname }}</td>
            <td>{{ $equipment->equipmentdescription }}</td>
            <td>
                {{ number_format((float) $equipment->equipmentprice, 2) }}
            </td>
            <td>{{ $equipment->equipmentunit }}</td>

            <td>
                @if ($equipment->equipmentpicture)
                    <img
                        src="{{ asset('storage/' . $equipment->equipmentpicture) }}"
                        alt="{{ $equipment->equipmentname }}"
                        class="equipment-picture"
                    >
                @else
                    No picture
                @endif
            </td>

           <td>
    <a
        href="{{ route('admin.equipment.edit', $equipment->id) }}"
        class="edit-link"
        aria-label="Edit {{ $equipment->equipmentname }}"
    >
        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
    </a>
</td>

<td>
    <form
        action="{{ route('admin.equipment.destroy', $equipment->id) }}"
        method="POST"
        onsubmit="return confirm('Delete this equipment permanently?');"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="delete-button"
            aria-label="Delete {{ $equipment->equipmentname }}"
        >
            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
        </button>
    </form>
</td>
        </tr>
    @empty
        <tr>
            <td colspan="7">No equipment found.</td>
        </tr>
    @endforelse
</tbody>
             </table>
                </div>
            </section>
        </section>
    </main>
</body>
</html>