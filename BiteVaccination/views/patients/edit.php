<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient - Animal Bite Center Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<?php
    $isPatientProfile = !empty($isPatientProfile);?>
<body class="bg-gray-50">
<?php
    $cancelUrl = $isPatientProfile
        ? BASE_URL . 'patients/view?id=' . (int)$patient['id']
        : BASE_URL . 'patients';
?>
    <?php if ($isPatientProfile): ?>
        <?php require_once __DIR__ . '/../partials/patient_header.php'; ?>
        <div class="flex">
        <?php $activeNav = 'profile'; $patientId = (int)$patient['id']; require_once __DIR__ . '/../partials/patient_sidebar.php'; ?>
    <?php else: ?>
        <?php require_once __DIR__ . '/../partials/admin_header.php'; ?>
        <div class="flex">
        <?php $activeNav = 'patients'; require_once __DIR__ . '/../partials/admin_sidebar.php'; ?>
    <?php endif; ?>
    <main class="flex-1 p-6">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900"><?php echo $isPatientProfile ? 'Edit Profile' : 'Edit Patient'; ?></h1>
                <p class="text-gray-600"><?php echo $isPatientProfile ? 'Update your personal information' : 'Update patient information in the system'; ?></p>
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

            <form method="POST" id="patientForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 border-b pb-2">
                            <i class="fas fa-user mr-2 text-blue-600"></i>Personal Information
                        </h3>
                    </div>

                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                            First Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="first_name" name="first_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter first name"
                               value="<?php echo htmlspecialchars($patient['first_name'] ?? ''); ?>">
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Last Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="last_name" name="last_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter last name"
                               value="<?php echo htmlspecialchars($patient['last_name'] ?? ''); ?>">
                    </div>

                    <div>
                        <label for="middle_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Middle Name
                        </label>
                        <input type="text" id="middle_name" name="middle_name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter middle name"
                               value="<?php echo htmlspecialchars($patient['middle_name'] ?? ''); ?>">
                    </div>

                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Birth Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="birth_date" name="birth_date" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="<?php echo htmlspecialchars($patient['birth_date'] ?? ''); ?>">
                    </div>

                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">
                            Gender <span class="text-red-500">*</span>
                        </label>
                        <select id="gender" name="gender" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo (isset($patient['gender']) && $patient['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($patient['gender']) && $patient['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (isset($patient['gender']) && $patient['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div>
                        <label for="contact_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Contact Number <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="contact_number" name="contact_number" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter contact number"
                               value="<?php echo htmlspecialchars($patient['contact_number'] ?? ''); ?>">
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Address <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address" name="address" rows="3" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Enter complete address"><?php echo htmlspecialchars($patient['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="md:col-span-2 mt-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 border-b pb-2">
                            <i class="fas fa-phone-alt mr-2 text-blue-600"></i>Emergency Contact
                        </h3>
                    </div>

                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Emergency Contact Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter emergency contact name"
                               value="<?php echo htmlspecialchars($patient['emergency_contact_name'] ?? ''); ?>">
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Emergency Contact Number <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter emergency contact number"
                               value="<?php echo htmlspecialchars($patient['emergency_contact_phone'] ?? ''); ?>">
                    </div>
                </div>

                <div class="mt-8 flex justify-end space-x-4">
                    <a href="<?php echo $cancelUrl; ?>" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-save mr-2"></i><?php echo $isPatientProfile ? 'Save Changes' : 'Update Patient'; ?>
                    </button>
                </div>
            </form>
        </div>
    </main>
    </div>

    <script>
        const patientForm = document.getElementById('patientForm');
        if (patientForm) {
            patientForm.addEventListener('submit', function(e) {
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('border-red-500');
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                }
            });
        }
    </script>
    <script src="<?php echo BASE_URL; ?>script.js.php"></script>
</body>
</html>
