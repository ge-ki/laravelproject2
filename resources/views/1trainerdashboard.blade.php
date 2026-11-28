<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard</title>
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
                <link rel="stylesheet" href="{{ asset('CSS/trainerhome.css') }}">




</head>
<body>
   
   @include('partials.trainer-sidebar')
    <main class="trainer-dashboard">
        <header class="trainer-dashboard-topbar">
            <span>Trainer</span>

            <form action="{{ route('trainer.logout') }}" method="POST">
                @csrf

                <button type="submit" class="trainer-dashboard-logout">
                    <i class="fa-solid fa-right-from-bracket"
                       aria-hidden="true"></i>
                    Logout
                </button>
            </form>
        </header>

        <section class="trainer-dashboard-content">
            <div class="trainer-dashboard-welcome">
                <i class="fa-solid fa-dumbbell welcome-symbol"
                   aria-hidden="true"></i>

                <div>
                    <h1>
                        Hello {{ auth('trainer')->user()->firstname }}
                    </h1>
                    <p>Welcome to your trainer dashboard</p>
                </div>
            </div>

            <div class="trainer-stat-grid">
                <article class="trainer-stat">
                    <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <div>
                        <span>Total Members</span>
                        <strong id="total-members">
                            {{ $dashboard['totals']['members'] }}
                        </strong>
                    </div>
                </article>

                <article class="trainer-stat">
                    <i class="fa-regular fa-circle-user"
                       aria-hidden="true"></i>
                    <div>
                        <span>My Members</span>
                        <strong id="total-my_members">
                            {{ $dashboard['totals']['my_members'] }}
                        </strong>
                    </div>
                </article>

                <article class="trainer-stat">
                    <i class="fa-solid fa-gear" aria-hidden="true"></i>
                    <div>
                        <span>Total Equipment</span>
                        <strong id="total-equipment">
                            {{ $dashboard['totals']['equipment'] }}
                        </strong>
                    </div>
                </article>

                <article class="trainer-stat">
                    <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                    <div>
                        <span>Number of Packages</span>
                        <strong id="total-packages">
                            {{ $dashboard['totals']['packages'] }}
                        </strong>
                    </div>
                </article>
            </div>

            <p id="trainer-update-status" role="status">
                Updates automatically every 30 seconds.
            </p>

            <div class="trainer-chart-grid">
                <section class="trainer-chart-card">
                    <div class="trainer-chart-heading">
                        <div>
                            <h2>Attendance Reports</h2>
                            <p>All members — last seven days</p>
                        </div>

                        <span class="calendar-badge">
                            <i class="fa-regular fa-calendar-days"
                               aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="trainer-chart-container">
                        <canvas
                            id="trainer-attendance-chart"
                            role="img"
                            aria-label="Attendance over the last seven days"
                        ></canvas>
                    </div>
                </section>

                <section class="trainer-chart-card">
                    <div class="trainer-chart-heading">
                        <div>
                            <h2>Total Reports</h2>
                            <p>Current counts</p>
                        </div>

                        <span class="report-badge">
                            <i class="fa-solid fa-chart-column"
                               aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="trainer-chart-container">
                        <canvas
                            id="trainer-totals-chart"
                            role="img"
                            aria-label="Member, assigned member, equipment and package counts"
                        ></canvas>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const initial = {{ Illuminate\Support\Js::from($dashboard) }};
        const statsUrl = {{ Illuminate\Support\Js::from(route('trainer.dashboard.stats')) }};

        const keys = ['members', 'my_members', 'equipment', 'packages'];
        const colors = ['#ff352b', '#3020dc', '#ffad00', '#94169c'];
        const status = document.getElementById('trainer-update-status');

        if (typeof Chart === 'undefined') {
            status.textContent = 'Charts could not load. Refresh to retry.';
            return;
        }

        const attendanceChart = new Chart(
            document.getElementById('trainer-attendance-chart'),
            {
                type: 'bar',
                data: {
                    labels: initial.attendance.labels,
                    datasets: [{
                        label: 'Members present',
                        data: initial.attendance.values,
                        backgroundColor: '#ffad00',
                        maxBarThickness: 35,
                        borderRadius: 3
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

        // Bars compare counts without treating "My Members"
        // as a separate portion of the total member population.
        const totalsChart = new Chart(
            document.getElementById('trainer-totals-chart'),
            {
                type: 'bar',
                data: {
                    labels: [
                        'All Members',
                        'My Members',
                        'Equipment',
                        'Packages'
                    ],
                    datasets: [{
                        label: 'Count',
                        data: keys.map(key => initial.totals[key]),
                        backgroundColor: colors,
                        borderRadius: 3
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
                        }
                    }
                }
            }
        );

        async function refreshDashboard() {
            let stopUpdates = false;

            try {
                const response = await fetch(statsUrl, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });

                if (response.status === 401 || response.status === 403) {
                    stopUpdates = true;
                    status.textContent = 'Please log in again to receive updates.';
                    return;
                }

                if (!response.ok) {
                    throw new Error('Update failed');
                }

                const data = await response.json();

                keys.forEach(key => {
                    document.getElementById(`total-${key}`).textContent =
                        data.totals[key];
                });

                attendanceChart.data.labels = data.attendance.labels;
                attendanceChart.data.datasets[0].data = data.attendance.values;
                attendanceChart.update();

                totalsChart.data.datasets[0].data =
                    keys.map(key => data.totals[key]);
                totalsChart.update();

                status.textContent =
                    'Last updated: ' + new Date().toLocaleTimeString();
            } catch (error) {
                status.textContent =
                    'Update failed. Showing previous data; retrying in 30 seconds.';
            } finally {
                if (!stopUpdates) {
                    window.setTimeout(refreshDashboard, 30000);
                }
            }
        }

        window.setTimeout(refreshDashboard, 30000);
    });
    </script>

</body>
</html>