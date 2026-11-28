<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
                  <link rel="stylesheet" href="{{ asset('CSS/home.css') }}">
                  <link rel="stylesheet" href="{{ asset('CSS/sidebar.css') }}">

        <link rel="stylesheet" href="{{ asset('CSS/admindashboard.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/trainerdashboard.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/addtrainer.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/viewtrainer.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/approvetrainer.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/approvepage.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/shifttrainer.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/packagedashboard.css') }}">

        <link rel="stylesheet" href="{{ asset('CSS/packagedashboard.css') }}">
        <link rel="stylesheet" href="{{ asset('CSS/memberhome.css') }}">
</head>
<body>


    <form action="{{ route('member.logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    <!DOCTYPE html>
<html lang="en">
<head>
   

</head>
<body>
   
   @include('partials.member-sidebar')

      <main class="member-dashboard">
        <header class="member-dashboard-topbar">
            <span>Member</span>

            <form action="{{ route('member.logout') }}" method="POST">
                @csrf

                <button type="submit" class="member-dashboard-logout">
                    <i class="fa-solid fa-right-from-bracket"
                       aria-hidden="true"></i>
                    Logout
                </button>
            </form>
        </header>

        <section class="member-dashboard-content">
            <div class="member-dashboard-welcome">
                <i class="fa-solid fa-dumbbell" aria-hidden="true"></i>

                <div>
                    <h1>Hello {{ $dashboard['personal']['name'] }}</h1>
                    <p>Welcome to your dashboard</p>
                </div>
            </div>

            <div class="member-stat-grid">
                <article class="member-stat">
                    <i class="fa-solid fa-user-tie trainer-icon"
                       aria-hidden="true"></i>

                    <div>
                        <span>Number of Trainers</span>
                        <strong id="total-trainers">
                            {{ $dashboard['totals']['trainers'] }}
                        </strong>
                    </div>
                </article>

                <article class="member-stat">
                    <i class="fa-solid fa-gear equipment-icon"
                       aria-hidden="true"></i>

                    <div>
                        <span>Number of Equipment</span>
                        <strong id="total-equipment">
                            {{ $dashboard['totals']['equipment'] }}
                        </strong>
                    </div>
                </article>

                <article class="member-stat">
                    <i class="fa-solid fa-briefcase package-icon"
                       aria-hidden="true"></i>

                    <div>
                        <span>Number of Packages</span>
                        <strong id="total-packages">
                            {{ $dashboard['totals']['packages'] }}
                        </strong>
                    </div>
                </article>
            </div>

            <p id="member-update-status" role="status">
                Updates automatically every 30 seconds.
            </p>

            <div class="member-report-grid">
                <section class="member-report-card">
                    <div class="member-report-heading">
                        <div>
                            <h2>Total Reports</h2>
                            <p>Gym Report</p>
                        </div>

                        <span class="report-badge">
                            <i class="fa-solid fa-chart-pie"
                               aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="member-chart-container">
                        <canvas
                            id="member-totals-chart"
                            role="img"
                            aria-label="Trainer, equipment and package counts"
                        ></canvas>
                    </div>

                    <p id="member-chart-empty" hidden>No records yet.</p>
                </section>

                <section class="member-report-card">
                    <div class="member-report-heading">
                        <div>
                            <h2>Stats Reports</h2>
                            <p>My Personal Report</p>
                        </div>

                        <span class="personal-badge">
                            <i class="fa-solid fa-wallet"
                               aria-hidden="true"></i>
                        </span>
                    </div>

                    <div class="personal-stat-grid">
                        <article class="personal-stat fee-stat">
                            <h3>My Fee</h3>

                            <p id="member-fee">
                                @if ($dashboard['personal']['fee'] !== null)
                                    {{ number_format($dashboard['personal']['fee'], 2) }}
                                @else
                                    Not assigned
                                @endif
                            </p>
                        </article>

                        <article class="personal-stat assigned-stat">
                            <h3>Trainer Assigned</h3>
                            <p id="member-trainer">
                                {{ $dashboard['personal']['trainer'] }}
                            </p>
                        </article>

                        <article class="personal-stat shift-stat">
                            <h3>Trainer Shift</h3>
                            <p id="member-shift">
                                {{ $dashboard['personal']['shift'] }}
                            </p>
                        </article>
                    </div>

                    <p class="member-fee-note">
                        My Fee shows your package's current price.
                    </p>
                </section>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const initial = {{ Illuminate\Support\Js::from($dashboard) }};
        const statsUrl = {{ Illuminate\Support\Js::from(route('member.dashboard.stats')) }};
        const keys = ['trainers', 'equipment', 'packages'];
        const status = document.getElementById('member-update-status');

        const numberFormat = new Intl.NumberFormat(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        let chart = null;

        if (typeof Chart !== 'undefined') {
            chart = new Chart(
                document.getElementById('member-totals-chart'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Trainers', 'Equipment', 'Packages'],
                        datasets: [{
                            data: keys.map(key => initial.totals[key]),
                            backgroundColor: [
                                '#2410df',
                                '#ffad00',
                                '#008c20'
                            ],
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '50%',
                        plugins: {
                            legend: {
                                position: 'top'
                            }
                        }
                    }
                }
            );
        }

        function updateDashboard(data) {
            const totals = keys.map(key => data.totals[key]);

            keys.forEach(key => {
                document.getElementById(`total-${key}`).textContent =
                    data.totals[key];
            });

            document.getElementById('member-fee').textContent =
                data.personal.fee === null
                    ? 'Not assigned'
                    : numberFormat.format(data.personal.fee);

            document.getElementById('member-trainer').textContent =
                data.personal.trainer;

            document.getElementById('member-shift').textContent =
                data.personal.shift;

            document.getElementById('member-chart-empty').hidden =
                totals.some(value => value > 0);

            if (chart) {
                chart.data.datasets[0].data = totals;
                chart.update();
            }
        }

        updateDashboard(initial);

        if (!chart) {
            status.textContent =
                'Chart could not load. Counts will still update.';
        }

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
                    throw new Error('Dashboard update failed');
                }

                updateDashboard(await response.json());

                status.textContent =
                    'Last updated: ' + new Date().toLocaleTimeString()
                    + (chart ? '' : ' — chart unavailable.');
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
</body>
</html>