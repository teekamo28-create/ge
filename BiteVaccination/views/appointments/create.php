<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Appointment - BiteCare Patient Portal</title>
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

    <?php $isPatient = isset($userRole) && $userRole === ROLE_PATIENT; ?>
    <div class="flex">
        <aside class="w-64 bg-white shadow-lg h-screen sticky top-0 flex flex-col">
            <nav class="p-4 flex flex-col flex-1 min-h-0">
                <ul class="space-y-2 flex-1">
                    <?php if ($isPatient): ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>dashboard" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <?php if (!empty($userPatient['id'])): ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>patients/view?id=<?php echo (int)$userPatient['id']; ?>" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                                <i class="fas fa-user"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>my-appointments" class="flex items-center space-x-3 text-blue-600 bg-blue-50 p-3 rounded-lg">
                                <i class="fas fa-calendar-check"></i>
                                <span>My Appointments</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>vaccinations/myVaccinations" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                                <i class="fas fa-syringe"></i>
                                <span>Vaccination Records</span>
                            </a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>dashboard" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>patients" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                                <i class="fas fa-users"></i>
                                <span>Patients</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>appointments" class="flex items-center space-x-3 text-blue-600 bg-blue-50 p-3 rounded-lg">
                                <i class="fas fa-calendar-check"></i>
                                <span>Appointments</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>vaccinations" class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 p-3 rounded-lg">
                                <i class="fas fa-syringe"></i>
                                <span>Vaccinations</span>
                            </a>
                        </li>
                    <?php endif; ?>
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
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Schedule Appointment</h1>
                        <p class="text-gray-600">Create a new appointment</p>
                    </div>
                </div>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <form id="appointmentForm" method="POST" action="<?php echo BASE_URL; ?>appointments/create">
                    <input type="hidden" name="patient_id" id="patient_id" value="<?php echo isset($patientId) ? (int)$patientId : (isset($_POST['patient_id']) ? (int)$_POST['patient_id'] : ''); ?>">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if ($isPatient): ?>
                            <div class="md:col-span-2">
                                <label class="block mb-2 font-medium">Patient</label>
                                <div class="p-4 bg-gray-100 rounded-lg border border-gray-200">
                                    <div class="font-semibold text-gray-900"><?php echo htmlspecialchars($userPatient['first_name'] . ' ' . $userPatient['last_name']); ?></div>
                                    <div class="text-sm text-gray-600">Patient ID: <?php echo htmlspecialchars($userPatient['patient_id']); ?></div>
                                    <div class="text-sm text-gray-600">Phone: <?php echo htmlspecialchars($userPatient['phone']); ?></div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div>
                                <label class="block mb-2 font-medium">Patient</label>
                                <input id="patient_search" type="text" placeholder="Search patient by name or ID..." class="w-full p-2 border rounded">
                                <div id="patient_results" class="hidden bg-white border mt-1 rounded shadow max-h-48 overflow-auto"></div>
                                <div id="selected_patient_info" class="hidden mt-3"></div>
                            </div>
                        <?php endif; ?>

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
                            <label class="block mb-2 font-medium">Time</label>
                            <select name="appointment_time" id="appointment_time" class="w-full p-2 border rounded" disabled>
                                <option value="">Select a date first</option>
                            </select>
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

                    <div class="mt-6">
                        <button id="submitButton" type="submit" disabled class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-plus mr-2"></i> Schedule Appointment
                        </button>
                        <a href="<?php echo BASE_URL; ?>appointments" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">
                            <i class="fas fa-times mr-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    // Patient search
    let selectedPatient = null;
    document.addEventListener('click', function(e){
        if (!e.target.closest('#patient_search') && !e.target.closest('#patient_results')) {
            const resultsDiv = document.getElementById('patient_results'); if(resultsDiv) resultsDiv.classList.add('hidden');
        }
        // Close pop-up when clicking outside
        if (!e.target.closest('#slot_popup') && !e.target.closest('#appointment_date')) {
            closeSlotPopup();
        }
    });

    const patientSearchInput = document.getElementById('patient_search');
    if (patientSearchInput) {
        patientSearchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            const resultsDiv = document.getElementById('patient_results');
            if (query.length < 2) {
                resultsDiv.classList.add('hidden');
                return;
            }
            fetch('<?php echo BASE_URL; ?>api/patients/search?q=' + encodeURIComponent(query))
                .then(r=>r.json()).then(data=>{
                    resultsDiv.innerHTML = '';
                    if (data.length === 0) {
                        resultsDiv.innerHTML = '<div class="p-3 text-gray-500">No patients found</div>';
                    } else {
                        data.forEach(patient=>{
                            const div=document.createElement('div');
                            div.className='p-3 hover:bg-gray-100 cursor-pointer border-b';
                            div.textContent = patient.first_name + ' ' + patient.last_name + ' ('+patient.patient_id+')';
                            div.onclick = ()=>{
                                selectedPatient = patient;
                                document.getElementById('patient_id').value = patient.id;
                                document.getElementById('patient_search').value = patient.first_name + ' ' + patient.last_name + ' ('+patient.patient_id+')';
                                document.getElementById('patient_results').classList.add('hidden');
                                const infoDiv=document.getElementById('selected_patient_info');
                                infoDiv.innerHTML = '<div class="font-medium">'+patient.first_name+' '+patient.last_name+'</div><div class="text-sm text-gray-600">'+patient.patient_id+' • '+patient.phone+'</div>';
                                infoDiv.classList.remove('hidden');
                            };
                            resultsDiv.appendChild(div);
                        });
                    }
                    resultsDiv.classList.remove('hidden');
                }).catch(err=>{
                    console.error(err);
                    resultsDiv.innerHTML = '<div class="p-3 text-red-500">Error searching patients</div>';
                    resultsDiv.classList.remove('hidden');
                });
        });
    }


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

    // Load time slots
    document.getElementById('appointment_date').addEventListener('change', function(){
        const date = this.value;
        const slotInfo = document.getElementById('slot_info');
        const slotAlert = document.getElementById('slot_alert');
        const slotPopup = document.getElementById('slot_popup');

        const timeSelect = document.getElementById('appointment_time');
        const submitButton = document.getElementById('submitButton');

        if (!date) {
            slotInfo.textContent = 'Select a date to see how many slots are available.';
            slotAlert.classList.add('hidden');
            closeSlotPopup();
            if (timeSelect) {
                timeSelect.innerHTML = '<option value="">Select a date first</option>';
                timeSelect.disabled = true;
            }
            if (submitButton) {
                submitButton.disabled = true;
            }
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
                    if (timeSelect) {
                        timeSelect.innerHTML = '';
                    }

                    if (data.slots.length) {
                        const message = `${data.available_count} slot${data.available_count !== 1 ? 's' : ''} available on ${date}.`;
                        slotInfo.textContent = message;
                        slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-green-50 text-green-800 border border-green-200';
                        slotAlert.textContent = message;

                        if (timeSelect) {
                            data.slots.forEach(slot => {
                                const option = document.createElement('option');
                                option.value = slot;
                                option.textContent = slot;
                                timeSelect.appendChild(option);
                            });
                            timeSelect.disabled = false;
                        }

                        if (submitButton) {
                            submitButton.disabled = false;
                        }

                        // Show pop-up indicator
                        showSlotPopup(date, data.available_count, 'available');
                    } else {
                        const message = `No available slots on ${date}. Please choose another date.`;
                        slotInfo.textContent = message;
                        slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-yellow-50 text-yellow-800 border border-yellow-200';
                        slotAlert.textContent = message;

                        if (timeSelect) {
                            const option = document.createElement('option');
                            option.value = '';
                            option.textContent = 'No slots available';
                            timeSelect.appendChild(option);
                            timeSelect.disabled = true;
                        }

                        if (submitButton) {
                            submitButton.disabled = true;
                        }

                        // Show pop-up indicator
                        showSlotPopup(date, 0, 'unavailable');
                    }
                } else {
                    const message = data.message || 'Unable to load slot availability.';
                    slotInfo.textContent = message;
                    slotAlert.className = 'mt-3 p-3 rounded-lg text-sm font-medium bg-red-50 text-red-800 border border-red-200';
                    slotAlert.textContent = message;

                    if (timeSelect) {
                        timeSelect.innerHTML = '<option value="">Unavailable</option>';
                        timeSelect.disabled = true;
                    }
                    if (submitButton) {
                        submitButton.disabled = true;
                    }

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

                if (timeSelect) {
                    timeSelect.innerHTML = '<option value="">Unable to load slots</option>';
                    timeSelect.disabled = true;
                }
                if (submitButton) {
                    submitButton.disabled = true;
                }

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
    </script>

</body>
</html>
