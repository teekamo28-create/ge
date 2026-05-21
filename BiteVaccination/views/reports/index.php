<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-2">Reports & Analytics</h1>
        <p class="text-gray-600 mb-6">Generate summarized data for patients, appointments, and vaccinations.</p>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg"><?php echo Security::e($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <form method="POST" action="<?php echo BASE_URL; ?>reports/generate" class="space-y-6" data-validate="true">
                <?php require __DIR__ . '/../partials/csrf_field.php'; ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Report Type *</label>
                        <select name="report_type" required class="w-full border rounded-lg px-3 py-2">
                            <option value="vaccination">Vaccination Report</option>
                            <option value="patient">Patient Report</option>
                            <option value="appointment">Appointment Report</option>
                            <option value="monthly">Monthly Summary</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Format</label>
                        <select name="format" class="w-full border rounded-lg px-3 py-2">
                            <option value="web">Web View</option>
                            <option value="csv">CSV Export</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">From Date *</label>
                        <input type="date" name="date_from" id="date_from" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">To Date *</label>
                        <input type="date" name="date_to" id="date_to" required class="w-full border rounded-lg px-3 py-2">
                    </div>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    <i class="fas fa-file-export mr-2"></i>Generate Report
                </button>
            </form>
        </div>
        <a href="<?php echo BASE_URL; ?>dashboard" class="text-blue-600">← Back to Dashboard</a>
    </div>
    <script>
        const today = new Date().toISOString().split('T')[0];
        const monthStart = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
        document.getElementById('date_from').value = monthStart;
        document.getElementById('date_to').value = today;
    </script>
    <script src="<?php echo BASE_URL; ?>js/script.js"></script>
</body>
</html>
