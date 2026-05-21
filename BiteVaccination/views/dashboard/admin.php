<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="base-url" content="<?php echo BASE_URL; ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Animal Bite Center Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-paw text-blue-600 text-2xl mr-3"></i>
                    <span class="font-bold text-xl text-gray-800">BiteCare System</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <img src="https://picsum.photos/seed/admin/40/40.jpg" alt="Profile" class="w-8 h-8 rounded-full">
                        <span class="text-sm font-medium"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <aside class="w-64 bg-white shadow-lg h-screen sticky top-0 hidden md:flex flex-col">
            <nav class="p-4 flex flex-col flex-1 min-h-0">
                <ul class="space-y-2 flex-1">
                    <li>
                        <a href="<?php echo BASE_URL; ?>dashboard" class="flex items-center space-x-3 text-blue-600 bg-blue-50 p-3 rounded-lg">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>appointments" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                            <i class="fas fa-calendar-check"></i>
                            <span>Appointments</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>admin/patients" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                            <i class="fas fa-users"></i>
                            <span>Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>vaccinations" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                            <i class="fas fa-syringe"></i>
                            <span>Vaccinations</span>
                        </a>
                    </li>
                </ul>
        <div class="pt-4 border-t border-gray-200">
            <a href="<?php echo BASE_URL; ?>auth/logout" class="flex items-center space-x-3 text-red-600 hover:bg-red-50 p-3 rounded-lg">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
            </nav>
        </aside>

        <main class="flex-1 p-6">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
                <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Graphs (per month) -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Statistics Overview</h3>
                <p class="text-sm text-gray-500 mb-4">Last 12 months</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-gray-600 font-medium">New Patients per Month</p>
                            <span class="text-lg font-bold text-blue-600"><?php echo number_format($stats['total_patients']); ?> total</span>
                        </div>
                        <div class="h-56"><canvas id="patientsChart"></canvas></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-gray-600 font-medium">Appointments per Month</p>
                            <span class="text-lg font-bold text-green-600"><?php echo number_format($stats['total_appointments']); ?> total</span>
                        </div>
                        <div class="h-56"><canvas id="appointmentsChart"></canvas></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-purple-500">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-gray-600 font-medium">Completed Vaccinations per Month</p>
                            <span class="text-lg font-bold text-purple-600"><?php echo number_format($stats['completed_vaccinations']); ?> total</span>
                        </div>
                        <div class="h-56"><canvas id="vaccinationsChart"></canvas></div>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-orange-500">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-gray-600 font-medium">New Accounts per Month</p>
                            <span class="text-lg font-bold text-orange-600"><?php echo number_format($stats['active_users']); ?> total</span>
                        </div>
                        <div class="h-56"><canvas id="usersChart"></canvas></div>
                    </div>
                </div>
            </div>

            <!-- Tables Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-lg font-semibold mb-4">Recent Activities</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">User</th>
                                    <th class="text-left py-2">Action</th>
                                    <th class="text-left py-2">Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentActivities as $activity): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2">
                                        <span class="text-sm"><?php echo htmlspecialchars($activity['full_name']); ?></span>
                                    </td>
                                    <td class="py-2">
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                            <?php echo htmlspecialchars($activity['action']); ?>
                                        </span>
                                    </td>
                                    <td class="py-2 text-gray-500 text-xs">
                                        <?php echo date('M d, H:i', strtotime($activity['created_at'])); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="text-lg font-semibold mb-4">Upcoming Appointments</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">Patient</th>
                                    <th class="text-left py-2">Date</th>
                                    <th class="text-left py-2">Time</th>
                                    <th class="text-left py-2">Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcomingAppointments as $appointment): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2">
                                        <div class="text-sm font-medium"><?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></div>
                                        <div class="text-xs text-gray-500"><?php echo htmlspecialchars($appointment['patient_id']); ?></div>
                                    </td>
                                    <td class="py-2 text-xs"><?php echo date('M d', strtotime($appointment['appointment_date'])); ?></td>
                                    <td class="py-2 text-xs"><?php echo date('H:i', strtotime($appointment['appointment_time'])); ?></td>
                                    <td class="py-2">
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                            <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $appointment['appointment_type']))); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>window.BASE_URL = "<?php echo BASE_URL; ?>";</script>
    <script src="<?php echo BASE_URL; ?>js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartData = <?php echo json_encode($chartData); ?>;
        const lineOpts = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { ticks: { maxRotation: 45, minRotation: 45 } }
            }
        };

        function monthlyLineChart(id, values, borderColor, fillColor, label) {
            const el = document.getElementById(id);
            if (!el || typeof Chart === 'undefined') return;
            new Chart(el, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: label,
                        data: values,
                        borderColor: borderColor,
                        backgroundColor: fillColor,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4
                    }]
                },
                options: lineOpts
            });
        }

        monthlyLineChart('patientsChart', chartData.patients, 'rgb(59, 130, 246)', 'rgba(59, 130, 246, 0.15)', 'Patients');
        monthlyLineChart('appointmentsChart', chartData.appointments, 'rgb(34, 197, 94)', 'rgba(34, 197, 94, 0.15)', 'Appointments');
        monthlyLineChart('vaccinationsChart', chartData.vaccinations, 'rgb(168, 85, 247)', 'rgba(168, 85, 247, 0.15)', 'Vaccinations');
        monthlyLineChart('usersChart', chartData.users, 'rgb(249, 115, 22)', 'rgba(249, 115, 22, 0.15)', 'Accounts');
    });
    </script>
</body>
</html>
