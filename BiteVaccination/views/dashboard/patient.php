<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="base-url" content="<?php echo BASE_URL; ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Animal Bite Center Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .appointment-card {
            transition: all 0.3s ease;
        }
        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .progress-step {
            transition: all 0.3s ease;
        }
        .progress-step.completed {
            background-color: #10b981;
        }
        .progress-step.upcoming {
            background-color: #3b82f6;
        }
        .progress-step.missed {
            background-color: #ef4444;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php require_once __DIR__ . '/../partials/patient_header.php'; ?>

<!-- Sidebar -->
    <div class="flex">
        <?php require_once __DIR__ . '/../partials/patient_sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Patient Dashboard</h1>
                <p class="text-gray-600">Welcome, <?php echo $patientInfo['first_name']; ?>!</p>
            </div>

            <?php if (!empty($profileMissing)): ?>
                <div class="mb-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-800 rounded-lg">
                    <strong>Notice:</strong> Your patient profile has not been completed yet. Some patient-specific details may be missing.
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>

            <!-- Patient Info Card -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-4 rounded-full mr-4">
                            <i class="fas fa-user text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold"><?php echo $patientInfo['first_name'] . ' ' . $patientInfo['last_name']; ?></h2>
                            <p class="text-gray-600">Patient ID: <?php echo $patientInfo['patient_id']; ?></p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-phone mr-1"></i> <?php echo $patientInfo['phone']; ?>
                                <span class="mx-2">•</span>
                                <i class="fas fa-envelope mr-1"></i> <?php echo $patientInfo['email']; ?>
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <a href="<?php echo BASE_URL; ?>auth/change-password" class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 flex items-center gap-2">
                            <i class="fas fa-key"></i>
                            Change Password
                        </a>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-edit mr-2"></i>Edit Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Treatment Progress -->
            <?php if (!empty($treatmentProgress)): ?>
                <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                    <h3 class="text-lg font-semibold mb-4">Treatment Progress</h3>
                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="progress-step <?php echo $treatmentProgress[0]['doses_completed'] >= 1 ? 'completed' : 'upcoming'; ?> w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    <?php echo $treatmentProgress[0]['doses_completed'] >= 1 ? '<i class="fas fa-check"></i>' : '1'; ?>
                                </div>
                                <div class="flex-1 h-1 <?php echo $treatmentProgress[0]['doses_completed'] >= 1 ? 'bg-green-500' : 'bg-gray-300'; ?> mx-2"></div>
                            </div>
                            <div class="flex items-center">
                                <div class="progress-step <?php echo $treatmentProgress[0]['doses_completed'] >= 2 ? 'completed' : 'upcoming'; ?> w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    <?php echo $treatmentProgress[0]['doses_completed'] >= 2 ? '<i class="fas fa-check"></i>' : '2'; ?>
                                </div>
                                <div class="flex-1 h-1 <?php echo $treatmentProgress[0]['doses_completed'] >= 2 ? 'bg-green-500' : 'bg-gray-300'; ?> mx-2"></div>
                            </div>
                            <div class="flex items-center">
                                <div class="progress-step <?php echo $treatmentProgress[0]['doses_completed'] >= 3 ? 'completed' : 'upcoming'; ?> w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    <?php echo $treatmentProgress[0]['doses_completed'] >= 3 ? '<i class="fas fa-check"></i>' : '3'; ?>
                                </div>
                                <div class="flex-1 h-1 <?php echo $treatmentProgress[0]['doses_completed'] >= 3 ? 'bg-green-500' : 'bg-gray-300'; ?> mx-2"></div>
                            </div>
                            <div class="flex items-center">
                                <div class="progress-step <?php echo $treatmentProgress[0]['doses_completed'] >= 4 ? 'completed' : 'upcoming'; ?> w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    <?php echo $treatmentProgress[0]['doses_completed'] >= 4 ? '<i class="fas fa-check"></i>' : '4'; ?>
                                </div>
                                <div class="flex-1 h-1 <?php echo $treatmentProgress[0]['doses_completed'] >= 4 ? 'bg-green-500' : 'bg-gray-300'; ?> mx-2"></div>
                            </div>
                            <div class="flex items-center">
                                <div class="progress-step <?php echo $treatmentProgress[0]['doses_completed'] >= 5 ? 'completed' : 'upcoming'; ?> w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                    <?php echo $treatmentProgress[0]['doses_completed'] >= 5 ? '<i class="fas fa-check"></i>' : '5'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="text-center text-sm text-gray-600">
                            <p>Progress: <?php echo $treatmentProgress[0]['doses_completed']; ?> of <?php echo $treatmentProgress[0]['total_doses_required']; ?> doses completed</p>
                            <p class="text-xs mt-1">Next appointment: <?php echo date('M d, Y', strtotime($treatmentProgress[0]['next_appointment_date'])); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php
            $antiRabiesDoses = array_values(array_filter($vaccinationStatus ?? [], function ($v) {
                return ($v['vaccine_type'] ?? '') === 'anti_rabies';
            }));
            usort($antiRabiesDoses, function ($a, $b) {
                return (int)$a['dose_number'] <=> (int)$b['dose_number'];
            });
            $completedDoseCount = count(array_filter($antiRabiesDoses, fn($v) => ($v['status'] ?? '') === 'administered'));
            $totalDoseCount = count($antiRabiesDoses);
            $vaccinationStatusLabel = function ($status) {
                switch ($status) {
                    case 'administered': return ['Completed', 'green'];
                    case 'missed': return ['Missed', 'red'];
                    case 'cancelled': return ['Cancelled', 'gray'];
                    default: return ['Scheduled', 'blue'];
                }
            };
            ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Upcoming Anti-Rabies Vaccination Doses -->
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Upcoming Anti-Rabies Vaccination Doses</h3>
                        <a href="<?php echo BASE_URL; ?>my-appointments?book=1" class="text-blue-600 hover:text-blue-800 flex items-center gap-2">
                            <i class="fas fa-calendar-plus"></i> Schedule New Appointment
                        </a>
                    </div>
                    
                    <?php if (empty($antiRabiesDoses)): ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-syringe text-4xl mb-2"></i>
                            <p>No vaccination doses scheduled yet</p>
                            <p class="text-sm mt-2">Book an appointment to start your anti-rabies series.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($antiRabiesDoses as $vaccination): ?>
                                <div class="appointment-card bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="font-medium">Anti-Rabies — Dose <?php echo (int)$vaccination['dose_number']; ?></div>
                                            <div class="text-sm text-gray-500">
                                                <i class="fas fa-calendar mr-1"></i><?php echo date('M d, Y', strtotime($vaccination['administration_date'])); ?>
                                                <?php if (!empty($vaccination['administration_time'])): ?>
                                                <i class="fas fa-clock ml-2 mr-1"></i><?php echo date('g:i A', strtotime($vaccination['administration_time'])); ?>
                                                <?php endif; ?>
                                            </div>
                                            <?php if (!empty($vaccination['vaccine_brand'])): ?>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    <i class="fas fa-prescription-bottle mr-1"></i><?php echo htmlspecialchars($vaccination['vaccine_brand']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php
                                        [$statusLabel, $statusColor] = $vaccinationStatusLabel($vaccination['status'] ?? 'scheduled');
                                        ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-<?php echo $statusColor; ?>-100 text-<?php echo $statusColor; ?>-800 text-sm font-medium">
                                            <?php echo htmlspecialchars($statusLabel); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <?php if (!empty($healthTip)): ?>
            <div class="mt-8 bg-white border border-gray-200 p-6 rounded-xl shadow-sm">
                <div class="flex items-center mb-4">
                    <i class="fas fa-hand-holding-medical text-green-600 text-xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-gray-900">Health Tip</h3>
                </div>
                <p class="text-sm text-gray-700 font-semibold mb-2"><?php echo htmlspecialchars($healthTip['title']); ?></p>
                <p class="text-sm text-gray-600 mb-4"><?php echo htmlspecialchars($healthTip['description']); ?></p>
                <?php if (!empty($healthTip['link'])): ?>
                    <a href="<?php echo htmlspecialchars($healthTip['link']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium">
                        Learn more <i class="fas fa-external-link-alt ml-1"></i>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Important Information -->
            <div class="mt-8 bg-blue-50 border border-blue-200 p-6 rounded-xl">
                <div class="flex items-center mb-4">
                    <i class="fas fa-info-circle text-blue-600 text-xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-blue-800">Important Information</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-medium text-sm mb-2">Emergency Contact</h4>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-phone mr-1"></i> <?php echo $patientInfo['emergency_contact_phone'] ?: 'Not provided'; ?>
                        </p>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-user mr-1"></i> <?php echo $patientInfo['emergency_contact_name'] ?: 'Not provided'; ?>
                        </p>
                    </div>
                    
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-medium text-sm mb-2">Medical Information</h4>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-tint mr-1"></i> Blood Type: <?php echo $patientInfo['blood_type'] ?: 'Not provided'; ?>
                        </p>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-allergies mr-1"></i> Allergies: <?php echo $patientInfo['allergies'] ?: 'None recorded'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Reminder:</strong> Please arrive 15 minutes before your scheduled appointment. 
                        Bring your vaccination card and any relevant medical documents.
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script>window.BASE_URL = "<?php echo BASE_URL; ?>";</script>
    <script src="<?php echo BASE_URL; ?>js/script.js"></script>
</body>
</html>
