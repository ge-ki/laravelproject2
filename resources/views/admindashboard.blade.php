<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

<main class="admin-dashboard">
    <header class="dashboard-topbar">
        <span>Admin</span>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="dashboard-logout">
                <i class="fa-solid fa-right-from-bracket"
                   aria-hidden="true"></i>
                Logout
            </button>
        </form>
    </header>

    <section class="dashboard-content">
        <div class="dashboard-welcome">
            <div class="dashboard-avatar">
                <i class="fa-solid fa-dumbbell" aria-hidden="true"></i>
            </div>

            <div>
                <h1>Hello Gymnast</h1>
                <p>Welcome to your admin dashboard</p>
            </div>
        </div>

        <div class="dashboard-stat-grid">
            <article class="dashboard-stat">
                <i class="fa-solid fa-user members-icon"
                   aria-hidden="true"></i>

                <div>
                    <span>Number of Members</span>
                    <strong id="total-members">
                        {{ $dashboard['totals']['members'] }}
                    </strong>
                </div>
            </article>

            <article class="dashboard-stat">
                <i class="fa-solid fa-user-tie trainers-icon"
                   aria-hidden="true"></i>

                <div>
                    <span>Number of Trainers</span>
                    <strong id="total-trainers">
                        {{ $dashboard['totals']['trainers'] }}
                    </strong>
                </div>
            </article>

            <article class="dashboard-stat">
                <i class="fa-solid fa-gear equipment-icon"
                   aria-hidden="true"></i>

                <div>
                    <span>Number of Equipment</span>
                    <strong id="total-equipment">
                        {{ $dashboard['totals']['equipment'] }}
                    </strong>
                </div>
            </article>

            <article class="dashboard-stat">
                <i class="fa-solid fa-briefcase packages-icon"
                   aria-hidden="true"></i>

                <div>
                    <span>Number of Packages</span>
                    <strong id="total-packages">
                        {{ $dashboard['totals']['packages'] }}
                    </strong>
                </div>
            </article>
        </div>

        <p id="dashboard-update-status" role="status">
            Updates automatically every 30 seconds.
        </p>

        <div class="dashboard-chart-grid">
            <section class="dashboard-chart-card">
                <div class="dashboard-chart-heading">
                    <div>
                        <h2>Attendance Reports</h2>
                        <p>Last seven days</p>
                    </div>

                    <span class="attendance-badge">
                        <i class="fa-regular fa-calendar-days"
                           aria-hidden="true"></i>
                    </span>
                </div>

                <div class="dashboard-chart-container">
                    <canvas
                        id="attendance-chart"
                        role="img"
                        aria-label="Daily attendance for the last seven days"
                    ></canvas>
                </div>
            </section>

            <section class="dashboard-chart-card">
                <div class="dashboard-chart-heading">
                    <div>
                        <h2>Total Reports</h2>
                        <p>Current database record counts</p>
                    </div>

                    <span class="totals-badge">
                        <i class="fa-solid fa-chart-pie"
                           aria-hidden="true"></i>
                    </span>
                </div>

                <div class="dashboard-chart-container">
                    <canvas
                        id="totals-chart"
                        role="img"
                        aria-label="Member, trainer, equipment and package totals"
                    ></canvas>

                    <p id="totals-empty" hidden>No records yet.</p>
                </div>
            </section>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const initial = {{ Illuminate\Support\Js::from($dashboard) }};
    const statsUrl = {{ Illuminate\Support\Js::from(route('admin.dashboard.stats')) }};
    const status = document.getElementById('dashboard-update-status');
    const totalKeys = ['members', 'trainers', 'equipment', 'packages'];

    if (typeof Chart === 'undefined') {
        status.textContent = 'Charts could not load. Refresh to retry.';
        return;
    }

    const attendanceChart = new Chart(
        document.getElementById('attendance-chart'),
        {
            type: 'bar',
            data: {
                labels: initial.attendance.labels,
                datasets: [{
                    label: 'Members present',
                    data: initial.attendance.values,
                    backgroundColor: '#ffad00',
                    borderRadius: 3,
                    maxBarThickness: 35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        }
    );

    const totalsChart = new Chart(
        document.getElementById('totals-chart'),
        {
            type: 'pie',
            data: {
                labels: ['Members', 'Trainers', 'Equipment', 'Packages'],
                datasets: [{
                    data: totalKeys.map(key => initial.totals[key]),
                    backgroundColor: [
                        '#ff352b',
                        '#3020dc',
                        '#ffad00',
                        '#94169c'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        }
    );

    function updateDashboard(data) {
        totalKeys.forEach(key => {
            document.getElementById(`total-${key}`).textContent =
                data.totals[key];
        });

        attendanceChart.data.labels = data.attendance.labels;
        attendanceChart.data.datasets[0].data = data.attendance.values;
        attendanceChart.update();

        const totals = totalKeys.map(key => data.totals[key]);

        totalsChart.data.datasets[0].data = totals;
        totalsChart.update();

        document.getElementById('totals-empty').hidden =
            totals.some(value => value > 0);
    }

    updateDashboard(initial);

    async function refreshDashboard() {
        let sessionExpired = false;

        try {
            const response = await fetch(statsUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (response.status === 401 || response.status === 403) {
                sessionExpired = true;
                status.textContent =
                    'Your session ended. Log in again to receive updates.';
                return;
            }

            if (!response.ok) {
                throw new Error('Dashboard request failed');
            }

            updateDashboard(await response.json());

            status.textContent = 'Last updated: ' +
                new Date().toLocaleTimeString();
        } catch (error) {
            status.textContent =
                'Update failed. Showing previous data; retrying in 30 seconds.';
        } finally {
            if (!sessionExpired) {
                window.setTimeout(refreshDashboard, 30000);
            }
        }
    }

    window.setTimeout(refreshDashboard, 30000);
});
</script>

</body>
</html>