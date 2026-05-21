<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - <?php echo APP_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <h1 class="text-2xl font-bold">User Management</h1>
            <a href="<?php echo BASE_URL; ?>users/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Add Admin User</a>
        </div>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg"><?php echo Security::e($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <form method="GET" class="mb-4 flex gap-2">
            <select name="role" class="border rounded-lg px-3 py-2">
                <option value="">All roles</option>
                <option value="admin" <?php echo ($filterRole ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="patient" <?php echo ($filterRole ?? '') === 'patient' ? 'selected' : ''; ?>>Patient</option>
            </select>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg">Filter</button>
        </form>
        <div class="bg-white rounded-xl shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Username</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3"><?php echo Security::e($u['full_name']); ?></td>
                        <td class="px-4 py-3"><?php echo Security::e($u['username']); ?></td>
                        <td class="px-4 py-3"><?php echo Security::e($u['email']); ?></td>
                        <td class="px-4 py-3"><span class="px-2 py-1 bg-blue-100 rounded text-xs"><?php echo Security::e(Format::title($u['role'])); ?></span></td>
                        <td class="px-4 py-3"><?php echo Format::date($u['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="mt-4"><a href="<?php echo BASE_URL; ?>dashboard" class="text-blue-600">← Back to Dashboard</a></p>
    </div>
</body>
</html>
