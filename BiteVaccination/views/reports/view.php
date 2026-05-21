<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report - <?php echo Security::e(Format::title($reportType)); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold mb-2"><?php echo Security::e(Format::title($reportType)); ?> Report</h1>
        <p class="text-gray-600 mb-6"><?php echo Format::date($dateFrom); ?> — <?php echo Format::date($dateTo); ?></p>
        <?php if (!empty($reportData['summary'])): ?>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <?php foreach ($reportData['summary'] as $key => $val): ?>
            <div class="bg-white p-4 rounded-lg shadow">
                <p class="text-xs text-gray-500 uppercase"><?php echo Security::e(Format::title($key)); ?></p>
                <p class="text-xl font-bold"><?php echo Format::number($val); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php if (!empty($reportData['statistics'])): ?>
        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="font-semibold mb-4">Statistics</h2>
            <ul class="space-y-2">
                <?php foreach ($reportData['statistics'] as $k => $v): ?>
                <li class="flex justify-between border-b py-2"><span><?php echo Security::e(Format::title($k)); ?></span><strong><?php echo Format::number($v); ?></strong></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        <?php if (!empty($reportData['vaccinations'])): ?>
        <div class="bg-white rounded-lg shadow overflow-x-auto mb-8">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left">Patient</th><th class="px-4 py-2 text-left">Date</th><th class="px-4 py-2 text-left">Type</th><th class="px-4 py-2 text-left">Status</th></tr></thead>
                <tbody>
                <?php foreach ($reportData['vaccinations'] as $v): ?>
                <tr class="border-t"><td class="px-4 py-2"><?php echo Security::e(($v['first_name'] ?? '') . ' ' . ($v['last_name'] ?? '')); ?></td><td class="px-4 py-2"><?php echo Format::date($v['administration_date']); ?></td><td class="px-4 py-2"><?php echo Security::e(Format::title($v['vaccine_type'])); ?></td><td class="px-4 py-2"><?php echo Security::e($v['status']); ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <a href="<?php echo BASE_URL; ?>reports" class="text-blue-600">← Generate another report</a>
    </div>
</body>
</html>
