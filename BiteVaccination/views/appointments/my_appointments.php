<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - BiteCare Patient Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php
        $openAppointmentModal = !empty($_SESSION['open_appointment_modal'])
            || (isset($_GET['book']) && $_GET['book'] === '1');
        $modalError = null;
        if ($openAppointmentModal) {
            unset($_SESSION['open_appointment_modal']);
            if (isset($_SESSION['error'])) {
                $modalError = $_SESSION['error'];
                unset($_SESSION['error']);
            }
        }
    ?>
    <?php require_once __DIR__ . '/../partials/patient_header.php'; ?>

<!-- Sidebar -->
    <div class="flex">
        <?php require_once __DIR__ . '/../partials/patient_sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">My Appointments</h1>
                        <p class="text-gray-600">View and manage your vaccination appointments</p>
                    </div>
                    <button onclick="openAppointmentModal()" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-calendar-plus mr-2"></i>Book New Appointment
                    </button>
                </div>
            </div>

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
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                        <i class="fas fa-user text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900"><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></h2>
                        <p class="text-gray-600">Patient ID: <?php echo htmlspecialchars($patient['patient_id']); ?></p>
                    </div>
                </div>
            </div>

            <!-- Appointments List -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold mb-4 text-gray-900">
                    <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Appointment History
                </h3>
                
                <?php if (empty($appointments)): ?>
                    <div class="text-center py-8">
                        <i class="fas fa-calendar-times text-gray-400 text-5xl mb-4"></i>
                        <p class="text-gray-600">No appointments found</p>
                        <button onclick="openAppointmentModal()" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Book Your First Appointment
                        </button>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="border-l-4 <?php echo $appointment['status'] === 'confirmed' ? 'border-green-500 bg-green-50' : ($appointment['status'] === 'scheduled' ? 'border-blue-500 bg-blue-50' : 'border-gray-300 bg-gray-50'); ?> p-4 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">
                                            <?php echo ucfirst(str_replace('_', ' ', $appointment['appointment_type'])); ?>
                                        </h4>
                                        <p class="text-gray-600 mt-1">
                                            <i class="fas fa-calendar mr-2"></i><?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?>
                                            <i class="fas fa-clock ml-4 mr-2"></i><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                        </p>
                                        <?php if (!empty($appointment['notes'])): ?>
                                            <p class="text-sm text-gray-500 mt-2">
                                                <i class="fas fa-sticky-note mr-2"></i><?php echo htmlspecialchars($appointment['notes']); ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-right">
                                        <?php if ($appointment['status'] === 'confirmed'): ?>
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-check mr-1"></i>Confirmed
                                            </span>
                                        <?php elseif ($appointment['status'] === 'scheduled'): ?>
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-clock mr-1"></i>Pending Approval
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="flex justify-center mt-6">
                            <nav class="flex space-x-2">
                                <?php if ($currentPage > 1): ?>
                                    <a href="?page=<?php echo $currentPage - 1; ?>" 
                                       class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <?php if ($i == $currentPage): ?>
                                        <span class="px-3 py-2 bg-blue-600 text-white rounded-lg">
                                            <?php echo $i; ?>
                                        </span>
                                    <?php else: ?>
                                        <a href="?page=<?php echo $i; ?>" 
                                           class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                            <?php echo $i; ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <?php if ($currentPage < $totalPages): ?>
                                    <a href="?page=<?php echo $currentPage + 1; ?>" 
                                       class="px-3 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </nav>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Appointment Modal -->
    <div id="appointmentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto m-4">
            <div class="sticky top-0 bg-white border-b px-6 py-4 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Book Appointment</h2>
                <button type="button" onclick="closeAppointmentModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <?php if (!empty($modalError)): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <?php echo $modalError; ?>
                </div>
                <?php endif; ?>
                <form id="appointmentForm" method="POST" action="<?php echo BASE_URL; ?>appointments/create">
                    <input type="hidden" name="return_url" value="my-appointments">
                    <input type="hidden" name="patient_id" id="patient_id" value="<?php echo $patient['id']; ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block mb-2 font-medium">Time</label>
                            <select name="appointment_time" id="appointment_time" class="w-full p-2 border rounded bg-gray-50 text-gray-500" disabled>
                                <option value="">Select a date first</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block mb-2 font-medium">Patient</label>
                            <div class="p-4 bg-gray-100 rounded-lg border border-gray-200">
                                <div class="font-semibold text-gray-900"><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></div>
                                <div class="text-sm text-gray-600">Patient ID: <?php echo htmlspecialchars($patient['patient_id']); ?></div>
                                <div class="text-sm text-gray-600">Phone: <?php echo htmlspecialchars($patient['phone']); ?></div>
                            </div>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Appointment Type</label>
                            <select name="appointment_type" id="appointment_type" class="w-full p-2 border rounded">
                                <option value="vaccination">Vaccination</option>
                                <option value="consultation">Consultation</option>
                            </select>
                        </div>

                        <div class="relative">
                            <label class="block mb-2 font-medium">Date</label>
                            <input type="date" name="appointment_date" id="appointment_date" min="<?php echo date('Y-m-d'); ?>" class="w-full p-2 border rounded">
                            <p id="slot_info" class="text-sm text-gray-600 mt-2">Select a date to see how many slots are available.</p>
                            <div id="slot_alert" class="hidden mt-3 p-3 rounded-lg text-sm font-medium"></div>

                            <!-- Pop-up indicator for available slots -->
                            <div id="slot_popup" class="hidden absolute z-50 left-0 mt-2 w-72 bg-white rounded-lg shadow-xl border-2 border-blue-500 p-4 transform transition-all duration-300">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center">
                                        <div id="popup_icon_container" class="w-10 h-10 rounded-full flex items-center justify-center mr-3">
                                            <i id="popup_icon" class="fas fa-clock text-white"></i>
                                        </div>
                                        <div>
                                            <h4 id="popup_title" class="font-semibold text-gray-900">Slot Availability</h4>
                                            <p id="popup_date" class="text-sm text-gray-600"></p>
                                        </div>
                                    </div>
                                    <button type="button" onclick="closeSlotPopup()" class="text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="border-t pt-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Available Slots:</span>
                                        <span id="popup_count" class="text-2xl font-bold"></span>
                                    </div>
                                    <p id="popup_message" class="text-sm mt-2"></p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Animal Status</label>
                            <select name="animal_status" id="animal_status" class="w-full p-2 border rounded">
                                <option value="">Select animal status</option>
                                <option value="stray">Stray</option>
                                <option value="owned">Owned</option>
                                <option value="unknown">Unknown</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Animal Type</label>
                            <select name="animal_type" id="animal_type" class="w-full p-2 border rounded">
                                <option value="">Select animal type</option>
                                <option value="dog">Dog</option>
                                <option value="cat">Cat</option>
                                <option value="rat">Rat</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Bite Type</label>
                            <select name="bite_type" id="bite_type" class="w-full p-2 border rounded">
                                <option value="">Select bite type</option>
                                <option value="scratch">Scratch</option>
                                <option value="lick">Lick</option>
                                <option value="bite">Bite</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Body Part</label>
                            <input type="text" name="body_part" id="body_part" class="w-full p-2 border rounded">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-2 font-medium">Animal Information</label>
                            <textarea name="animal_description" id="animal_description" rows="4" class="w-full p-2 border rounded" placeholder="Describe the animal details (color, size, behavior, location, etc.)"></textarea>
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Bite Date</label>
                            <input type="date" name="bite_date" id="bite_date" max="<?php echo date('Y-m-d'); ?>" class="w-full p-2 border rounded">
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Bite Time</label>
                            <input type="time" name="bite_time" id="bite_time" class="w-full p-2 border rounded">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-4">
                        <button type="button" onclick="closeAppointmentModal()" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </button>
                        <button id="appointment_submit" type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-plus mr-2"></i>Schedule Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    // Open appointment modal
    function openAppointmentModal() {
        const modal = document.getElementById('appointmentModal');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Close appointment modal
    function closeAppointmentModal() {
        const modal = document.getElementById('appointmentModal');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.getElementById('appointmentModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAppointmentModal();
        }
    });

    // Close slot popup
    function closeSlotPopup() {
        const popup = document.getElementById('slot_popup');
        if (popup) {
            popup.classList.add('hidden');
        }
        const slotAlert = document.getElementById('slot_alert');
        if (slotAlert) {
            slotAlert.classList.add('hidden');
        }
    }

    function formatTime(time) {
        const [hours, minutes] = time.split(':').map(Number);
        const period = hours >= 12 ? 'PM' : 'AM';
        const hour12 = hours % 12 || 12;
        return `${hour12}:${minutes.toString().padStart(2, '0')} ${period}`;
    }

    function resetTimeSelect() {
        const timeSelect = document.getElementById('appointment_time');
        if (!timeSelect) {
            return;
        }
        timeSelect.innerHTML = '<option value="">Select a date first</option>';
        timeSelect.disabled = true;
        timeSelect.classList.add('bg-gray-50', 'text-gray-500');
        timeSelect.classList.remove('bg-white');
        const submitBtn = document.getElementById('appointment_submit');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    function populateTimeSelect(slots) {
        const timeSelect = document.getElementById('appointment_time');
        if (!timeSelect) {
            return;
        }

        timeSelect.innerHTML = '';

        if (slots.length) {
            slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = formatTime(slot);
                timeSelect.appendChild(option);
            });
            timeSelect.disabled = false;
            timeSelect.classList.remove('bg-gray-50', 'text-gray-500');
            timeSelect.classList.add('bg-white');
            const submitBtn = document.getElementById('appointment_submit');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        } else {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'No available slots';
            timeSelect.appendChild(option);
            timeSelect.disabled = true;
            timeSelect.classList.add('bg-gray-50', 'text-gray-500');
            timeSelect.classList.remove('bg-white');
            const submitBtn = document.getElementById('appointment_submit');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    // Load time slots
    document.getElementById('appointment_date').addEventListener('change', function(){
        const date = this.value;
        const slotInfo = document.getElementById('slot_info');
        const slotAlert = document.getElementById('slot_alert');
        const slotPopup = document.getElementById('slot_popup');

        if (!date) {
            slotInfo.textContent = 'Select a date to see how many slots are available.';
            slotAlert.classList.add('hidden');
            resetTimeSelect();
            closeSlotPopup();
            return;
        }

        slotInfo.textContent = 'Loading available slots...';
        slotAlert.classList.remove('hidden');
        slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-blue-50 text-blue-800';
        slotAlert.textContent = 'Checking available slots...';

        fetch('<?php echo BASE_URL; ?>appointments/getAvailableSlots?date=' + encodeURIComponent(date))
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (data.slots.length) {
                        const message = `${data.available_count} slot${data.available_count !== 1 ? 's' : ''} available on ${date}.`;
                        slotInfo.textContent = message;
                        slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-green-50 text-green-800 border border-green-200';
                        slotAlert.textContent = message;
                        populateTimeSelect(data.slots);

                        // Show pop-up indicator
                        showSlotPopup(date, data.available_count, 'available');
                    } else {
                        const message = `No available slots on ${date}. Please choose another date.`;
                        slotInfo.textContent = message;
                        slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-yellow-50 text-yellow-800 border border-yellow-200';
                        slotAlert.textContent = message;
                        resetTimeSelect();

                        // Show pop-up indicator
                        showSlotPopup(date, 0, 'unavailable');
                    }
                } else {
                    const message = data.message || 'Unable to load slot availability.';
                    slotInfo.textContent = message;
                    slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-red-50 text-red-800 border border-red-200';
                    slotAlert.textContent = message;
                    resetTimeSelect();

                    // Show pop-up indicator
                    showSlotPopup(date, 0, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                const message = 'Error loading slot availability. Please try again.';
                slotInfo.textContent = message;
                slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-red-50 text-red-800 border border-red-200';
                slotAlert.textContent = message;
                resetTimeSelect();

                // Show pop-up indicator
                showSlotPopup(date, 0, 'error');
            });
    });

    // Show slot popup with styling based on availability
    function showSlotPopup(date, count, status) {
        const popup = document.getElementById('slot_popup');
        const popupDate = document.getElementById('popup_date');
        const popupCount = document.getElementById('popup_count');
        const popupMessage = document.getElementById('popup_message');
        const popupIcon = document.getElementById('popup_icon');
        const popupIconContainer = document.getElementById('popup_icon_container');
        const popupTitle = document.getElementById('popup_title');

        // Format date for display
        const formattedDate = new Date(date).toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        popupDate.textContent = formattedDate;
        popupCount.textContent = count;

        // Style based on status
        if (status === 'available') {
            popup.className = 'absolute z-50 left-0 mt-2 w-72 bg-white rounded-lg shadow-xl border-2 border-green-500 p-4 transform transition-all duration-300';
            popupIconContainer.className = 'w-10 h-10 rounded-full flex items-center justify-center mr-3 bg-green-500';
            popupIcon.className = 'fas fa-check text-white';
            popupTitle.textContent = 'Slots Available';
            popupCount.className = 'text-2xl font-bold text-green-600';
            popupMessage.textContent = count > 5 ? 'Good availability! Book now to secure your slot.' : 'Limited slots available. Book soon!';
        } else if (status === 'unavailable') {
            popup.className = 'absolute z-50 left-0 mt-2 w-72 bg-white rounded-lg shadow-xl border-2 border-yellow-500 p-4 transform transition-all duration-300';
            popupIconContainer.className = 'w-10 h-10 rounded-full flex items-center justify-center mr-3 bg-yellow-500';
            popupIcon.className = 'fas fa-exclamation-triangle text-white';
            popupTitle.textContent = 'No Slots Available';
            popupCount.className = 'text-2xl font-bold text-yellow-600';
            popupMessage.textContent = 'Please select a different date.';
        } else {
            popup.className = 'absolute z-50 left-0 mt-2 w-72 bg-white rounded-lg shadow-xl border-2 border-red-500 p-4 transform transition-all duration-300';
            popupIconContainer.className = 'w-10 h-10 rounded-full flex items-center justify-center mr-3 bg-red-500';
            popupIcon.className = 'fas fa-times text-white';
            popupTitle.textContent = 'Error';
            popupCount.className = 'text-2xl font-bold text-red-600';
            popupMessage.textContent = 'Unable to load slot information.';
        }

        popup.classList.remove('hidden');

        // Auto-hide after 5 seconds
        setTimeout(() => {
            closeSlotPopup();
        }, 5000);
    }

    // Close pop-up when clicking outside
    document.addEventListener('click', function(e){
        if (!e.target.closest('#slot_popup') && !e.target.closest('#appointment_date')) {
            closeSlotPopup();
        }
    });

    <?php if ($openAppointmentModal): ?>
    document.addEventListener('DOMContentLoaded', function() {
        openAppointmentModal();
    });
    <?php endif; ?>
    </script>
</body>
</html>
