<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Members</title>

    <link rel="stylesheet" href="{{ asset('CSS/sidebar.css') }}">
</head>
<body>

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

           <section class="table-card" aria-labelledby="member-heading">
    <div class="table-heading">
        <h2 id="member-heading">Member List</h2>

        <span class="heading-icon">
            <i class="fa-solid fa-user" aria-hidden="true"></i>
        </span>
    </div>

  <div class="table-scroll">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Profile Picture</th>
                <th>Mobile</th>
                <th>Age</th>
                <th>Joined</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>
                        {{ $member->memberfirstname }}
                        {{ $member->memberlastname }}
                    </td>

                    <td>
                        @if ($member->profilepicture)
                            <img
                                src="{{ asset('storage/' . $member->profilepicture) }}"
                                alt="{{ $member->memberfirstname }}"
                                width="45"
                                height="50"
                                style="object-fit: cover;"
                            >
                        @else
                            No photo
                        @endif
                    </td>

                    <td>{{ $member->membermobile }}</td>
                    <td>{{ $member->memberage }}</td>

                    <td>
                        {{ $member->created_at?->format('F j, Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No members found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</section>
    </main>
</body>
</html>