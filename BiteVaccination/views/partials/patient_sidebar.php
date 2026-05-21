<?php
$patientId = $patientId ?? ($patient['id'] ?? ($patientInfo['id'] ?? 0));

if (!isset($activeNav)) {
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $parts = array_filter(explode('/', $path));
    $currentRoute = end($parts) ?: 'dashboard';

    $routeMap = [
        'dashboard' => 'dashboard',
        'edit' => 'profile',
        'view' => 'profile',
        'my-appointments' => 'appointments',
        'myVaccinations' => 'vaccinations',
        'patientSchedule' => 'schedule',
        'create' => 'appointments',
    ];
    $activeNav = $routeMap[$currentRoute] ?? '';
}

$navClass = function ($key) use ($activeNav) {
    $base = 'flex items-center space-x-3 p-3 rounded-lg';
    return $activeNav === $key
        ? $base . ' text-blue-600 bg-blue-50'
        : $base . ' text-gray-700 hover:bg-gray-100';
};

$profileUrl = $patientId
    ? BASE_URL . 'patients/view?id=' . (int)$patientId
    : BASE_URL . 'dashboard';
?>
<aside class="w-64 bg-white shadow-lg h-screen sticky top-0 flex flex-col">
    <nav class="p-4 flex flex-col flex-1 min-h-0">
        <ul class="space-y-2 flex-1">
            <li>
                <a href="<?php echo BASE_URL; ?>dashboard" class="<?php echo $navClass('dashboard'); ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo $profileUrl; ?>" class="<?php echo $navClass('profile'); ?>">
                    <i class="fas fa-user"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>my-appointments" class="<?php echo $navClass('appointments'); ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>My Appointments</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>vaccinations/myVaccinations" class="<?php echo $navClass('vaccinations'); ?>">
                    <i class="fas fa-syringe"></i>
                    <span>Vaccination Records</span>
                </a>
            </li>
            <?php if (!empty($showVaccinationScheduleNav)): ?>
            <li>
                <a href="<?php echo BASE_URL; ?>vaccinations/patientSchedule" class="<?php echo $navClass('schedule'); ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Vaccination Schedule</span>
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
