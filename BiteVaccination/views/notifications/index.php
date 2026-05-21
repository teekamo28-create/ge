<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Notifications</h1>
        <div class="bg-white rounded-xl shadow divide-y">
            <?php if (empty($notifications)): ?>
                <p class="p-6 text-gray-500">No notifications.</p>
            <?php else: ?>
                <?php foreach ($notifications as $n): ?>
                <div class="p-4 <?php echo empty($n['is_read']) ? 'bg-blue-50' : ''; ?>">
                    <p class="font-medium"><?php echo Security::e($n['title'] ?? 'Notification'); ?></p>
                    <p class="text-sm text-gray-600"><?php echo Security::e($n['message'] ?? ''); ?></p>
                    <p class="text-xs text-gray-400 mt-1"><?php echo Format::datetime($n['created_at'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <a href="<?php echo BASE_URL; ?>dashboard" class="inline-block mt-4 text-blue-600">← Dashboard</a>
    </div>
</body>
</html>
