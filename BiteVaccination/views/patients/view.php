<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - BiteCare System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-paw text-blue-600 text-2xl mr-3"></i>
                    <span class="font-bold text-xl text-gray-800">BiteCare System</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <img src="https://picsum.photos/seed/user/40/40.jpg" alt="Profile" class="w-8 h-8 rounded-full">
                        <span class="text-sm font-medium"><?php echo $_SESSION['full_name']; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="flex">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === ROLE_PATIENT): ?>
            <?php require_once __DIR__ . '/../partials/patient_sidebar.php'; ?>
        <?php else: ?>
            <?php $activeNav = 'patients'; require_once __DIR__ . '/../partials/admin_sidebar.php'; ?>
        <?php endif; ?>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <div class="mb-6">
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
                        <p class="text-gray-600">View your personal details, appointments, vaccination records, and treatment progress.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo BASE_URL; ?>patients/edit?id=<?php echo $patient['id']; ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-edit"></i>
                            Edit Profile
                        </a>
                        <a href="<?php echo BASE_URL; ?>auth/change-password" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-key"></i>
                            Change Password
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <h2 class="text-2xl font-semibold text-gray-900"><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></h2>
                        <p class="text-gray-600 mt-2">Patient ID: <?php echo htmlspecialchars($patient['patient_id']); ?></p>
                        <p class="text-gray-600 mt-1">Email: <?php echo htmlspecialchars($patient['email']); ?></p>
                        <p class="text-gray-600 mt-1">Phone: <?php echo htmlspecialchars($patient['phone']); ?></p>
                        <p class="text-gray-600 mt-1">Address: <?php echo htmlspecialchars($patient['address'] ?: 'N/A'); ?></p>
                    </div>
                    <div class="space-y-3 bg-gray-50 rounded-xl p-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase">Gender</h3>
                            <p class="text-gray-900"><?php echo ucfirst($patient['gender'] ?: 'N/A'); ?></p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase">Birth Date</h3>
                            <p class="text-gray-900"><?php echo !empty($patient['birth_date']) ? date('M d, Y', strtotime($patient['birth_date'])) : 'N/A'; ?></p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase">Emergency Contact</h3>
                            <p class="text-gray-900"><?php echo htmlspecialchars($patient['emergency_contact_name'] ?: 'N/A'); ?></p>
                            <p class="text-gray-600"><?php echo htmlspecialchars($patient['emergency_contact_phone'] ?: 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-4 mb-6">
                <div class="flex flex-wrap gap-2 border-b border-gray-200 pb-2" role="tablist">
                    <button type="button" data-tab="bites" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-blue-600 border-b-2 border-blue-600">Animal Bites</button>
                    <button type="button" data-tab="appointments" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-blue-600">Appointment History</button>
                    <button type="button" data-tab="vaccinations" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-blue-600">Vaccination Records</button>
                    <button type="button" data-tab="treatment" class="tab-btn px-4 py-2 rounded-t-lg font-medium text-gray-600 hover:text-blue-600">Treatment Progress</button>
                </div>
            </div>

            <div class="space-y-6">
                    <div id="bites" class="tab-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Animal Bite History</h3>
                            <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== ROLE_PATIENT): ?>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                <i class="fas fa-plus mr-2"></i>Record Bite
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (empty($animalBites)): ?>
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-bug text-4xl mb-2"></i>
                                <p>No animal bite records found</p>
                            </div>
                        <?php else: ?>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Animal</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bite Type</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Body Part</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Exposure</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <?php foreach ($animalBites as $bite): ?>
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-3 text-sm"><?php echo date('M d, Y', strtotime($bite['bite_date'])); ?></td>
                                                <td class="px-4 py-3 text-sm">
                                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                                        <?php echo ucfirst($bite['animal_type']); ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm"><?php echo ucfirst($bite['bite_type']); ?></td>
                                                <td class="px-4 py-3 text-sm"><?php echo $bite['body_part']; ?></td>
                                                <td class="px-4 py-3 text-sm">
                                                    <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">
                                                        <?php echo str_replace('_', ' ', $bite['exposure_type']); ?>
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-sm">
                                                    <button class="text-blue-600 hover:text-blue-800">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Appointments Tab -->
                    <div id="appointments" class="tab-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Appointment History</h3>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === ROLE_PATIENT): ?>
                            <a href="<?php echo BASE_URL; ?>my-appointments?book=1" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                <i class="fas fa-plus mr-2"></i>Schedule Appointment
                            </a>
                            <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>appointments/create?patient_id=<?php echo $patient['id']; ?>" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                <i class="fas fa-plus mr-2"></i>Schedule Appointment
                            </a>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (empty($appointments)): ?>
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-calendar-times text-4xl mb-2"></i>
                                <p>No appointments found</p>
                            </div>
                        <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach ($appointments as $appointment): ?>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="font-medium"><?php echo ucfirst(str_replace('_', ' ', $appointment['appointment_type'])); ?></div>
                                                <div class="text-sm text-gray-600">
                                                    <i class="fas fa-calendar mr-1"></i><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?>
                                                    <i class="fas fa-clock ml-2 mr-1"></i><?php echo date('H:i', strtotime($appointment['appointment_time'])); ?>
                                                </div>
                                                <?php if ($appointment['staff_name']): ?>
                                                    <div class="text-sm text-gray-600">
                                                        <i class="fas fa-user-md mr-1"></i> <?php echo $appointment['staff_name']; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="text-sm text-gray-600">
                                                        <i class="fas fa-calendar-check mr-1"></i> Scheduled
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-right">
                                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== ROLE_PATIENT): ?>
                                                    <!-- Admin Actions -->
                                                    <?php if ($appointment['status'] === 'scheduled'): ?>
                                                        <button onclick="approveAppointment(<?php echo $appointment['id']; ?>)" class="bg-green-600 text-white px-3 py-1 text-xs rounded hover:bg-green-700 mr-2">
                                                            <i class="fas fa-check mr-1"></i> Approve
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($appointment['status'] === 'scheduled' || $appointment['status'] === 'confirmed'): ?>
                                                        <button onclick="cancelAppointment(<?php echo $appointment['id']; ?>)" class="bg-red-600 text-white px-3 py-1 text-xs rounded hover:bg-red-700 mr-2">
                                                            <i class="fas fa-times mr-1"></i> Cancel
                                                        </button>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <!-- Patient View - No Actions -->
                                                    <span class="px-2 py-1 text-xs rounded-full bg-<?php 
                                                        echo $appointment['status'] == 'completed' ? 'green' : 
                                                             ($appointment['status'] == 'cancelled' ? 'red' : 'blue'); 
                                                    ?>-100 text-<?php 
                                                        echo $appointment['status'] == 'completed' ? 'green' : 
                                                             ($appointment['status'] == 'cancelled' ? 'red' : 'blue'); 
                                                    ?>-800">
                                                        <?php echo ucfirst($appointment['status']); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php if ($appointment['notes']): ?>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <i class="fas fa-notes-medical mr-1"></i> <?php echo $appointment['notes']; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Vaccinations Tab -->
                    <div id="vaccinations" class="tab-content">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Vaccination Records</h3>
                            <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== ROLE_PATIENT): ?>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                <i class="fas fa-plus mr-2"></i>Record Vaccination
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (empty($vaccinations)): ?>
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-syringe text-4xl mb-2"></i>
                                <p>No vaccination records found</p>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach ($vaccinations as $vaccination): ?>
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-<?php 
                                        echo $vaccination['status'] == 'administered' ? 'green' : 'blue'; 
                                    ?>-500">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="font-medium">
                                                <?php echo ucfirst($vaccination['vaccine_type']); ?> - Dose <?php echo $vaccination['dose_number']; ?>
                                            </div>
                                            <span class="text-xs bg-<?php 
                                                echo $vaccination['status'] == 'administered' ? 'green' : 'blue'; 
                                            ?>-100 text-<?php 
                                                echo $vaccination['status'] == 'administered' ? 'green' : 'blue'; 
                                            ?>-800 px-2 py-1 rounded-full">
                                                <?php echo ucfirst($vaccination['status']); ?>
                                            </span>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <?php if ($vaccination['status'] == 'administered'): ?>
                                                Administered on <?php echo date('M d, Y', strtotime($vaccination['administration_date'])); ?>
                                                by <?php echo $vaccination['administered_by_name']; ?>
                                            <?php else: ?>
                                                Scheduled for <?php echo date('M d, Y', strtotime($vaccination['administration_date'])); ?>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($vaccination['vaccine_brand']): ?>
                                            <div class="text-sm text-gray-600 mt-1">
                                                Brand: <?php echo $vaccination['vaccine_brand']; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($vaccination['adverse_reactions']): ?>
                                            <div class="text-sm text-red-600 mt-2">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> Adverse reaction reported
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Admin controls for marking vaccination as completed -->
                                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === ROLE_ADMIN): ?>
                                            <?php if ($vaccination['status'] === 'scheduled'): ?>
                                                <div class="mt-3 flex space-x-2">
                                                    <button type="button" onclick="markAsAdministered(<?php echo $vaccination['id']; ?>)" 
                                                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                                        <i class="fas fa-check mr-1"></i>Mark as Completed
                                                    </button>
                                                    <button type="button" onclick="markAsMissed(<?php echo $vaccination['id']; ?>)" 
                                                            class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                                        <i class="fas fa-times mr-1"></i>Mark as Missed
                                                    </button>
                                                </div>
                                            <?php elseif ($vaccination['status'] === 'missed'): ?>
                                                <div class="mt-3">
                                                    <button type="button" onclick="markAsAdministered(<?php echo $vaccination['id']; ?>)" 
                                                            class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                                        <i class="fas fa-check mr-1"></i>Mark as Completed
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Treatment Progress Tab -->
                    <div id="treatment" class="tab-content">
                        <h3 class="text-lg font-semibold mb-4">Treatment Progress</h3>
                        
                        <?php if (empty($treatmentProgress)): ?>
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-procedures text-4xl mb-2"></i>
                                <p>No treatment progress records found</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($treatmentProgress as $progress): ?>
                                <div class="bg-gray-50 p-6 rounded-lg mb-4">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <h4 class="font-semibold">Treatment Started: <?php echo date('M d, Y', strtotime($progress['treatment_start_date'])); ?></h4>
                                            <p class="text-sm text-gray-600">
                                                Animal: <?php echo ucfirst($progress['animal_type']); ?> • 
                                                Bite Date: <?php echo date('M d, Y', strtotime($progress['bite_date'])); ?>
                                            </p>
                                        </div>
                                        <span class="px-3 py-1 text-sm rounded-full bg-<?php 
                                            echo $progress['treatment_status'] == 'completed' ? 'green' : 
                                                 ($progress['treatment_status'] == 'ongoing' ? 'blue' : 'red'); 
                                        ?>-100 text-<?php 
                                            echo $progress['treatment_status'] == 'completed' ? 'green' : 
                                                 ($progress['treatment_status'] == 'ongoing' ? 'blue' : 'red'); 
                                        ?>-800">
                                            <?php echo ucfirst($progress['treatment_status']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <div class="flex justify-between text-sm mb-2">
                                            <span>Progress</span>
                                            <span><?php echo $progress['doses_completed']; ?> / <?php echo $progress['total_doses_required']; ?> doses</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: <?php echo ($progress['doses_completed'] / $progress['total_doses_required']) * 100; ?>%"></div>
                                        </div>
                                    </div>
                                    
                                    <?php if ($progress['next_appointment_date']): ?>
                                        <div class="text-sm text-gray-600">
                                            <i class="fas fa-calendar-alt mr-1"></i>
                                            Next appointment: <?php echo date('M d, Y', strtotime($progress['next_appointment_date'])); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($progress['notes']): ?>
                                        <div class="mt-3 p-3 bg-white rounded text-sm">
                                            <strong>Notes:</strong> <?php echo $progress['notes']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanels = document.querySelectorAll('.tab-content');

            const activateTab = (tabId) => {
                tabPanels.forEach(panel => panel.classList.toggle('hidden', panel.id !== tabId));
                tabButtons.forEach(button => {
                    const isActive = button.dataset.tab === tabId;
                    button.classList.toggle('text-blue-600', isActive);
                    button.classList.toggle('border-b-2', isActive);
                    button.classList.toggle('border-blue-600', isActive);
                    button.classList.toggle('text-gray-600', !isActive);
                });
            };

            tabButtons.forEach(button => button.addEventListener('click', () => activateTab(button.dataset.tab)));
            if (tabButtons.length) activateTab('bites');
        });
    </script>
    <script>window.BASE_URL = "<?php echo BASE_URL; ?>";</script>
    <script src="<?php echo BASE_URL; ?>js/script.js"></script>
</body>
</html>
