<?php
if (!isset($activeNav)) {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($uri, '/patients') !== false) {
        $activeNav = 'patients';
    } elseif (strpos($uri, '/appointments') !== false) {
        $activeNav = 'appointments';
    } elseif (strpos($uri, '/vaccinations') !== false) {
        $activeNav = 'vaccinations';
    } else {
        $activeNav = 'dashboard';
    }
}

$navClass = function ($key) use ($activeNav) {
    $base = 'flex items-center space-x-3 p-3 rounded-lg';
    return $activeNav === $key
        ? $base . ' text-blue-600 bg-blue-50'
        : $base . ' text-gray-700 hover:bg-gray-100';
};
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
                <a href="<?php echo BASE_URL; ?>appointments" class="<?php echo $navClass('appointments'); ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>admin/patients" class="<?php echo $navClass('patients'); ?>">
                    <i class="fas fa-users"></i>
                    <span>Patients</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>vaccinations" class="<?php echo $navClass('vaccinations'); ?>">
                    <i class="fas fa-syringe"></i>
                    <span>Vaccinations</span>
                </a>
            </li>
        </ul>
        <div class="pt-4 border-t border-gray-200">
            <a href="<?php echo BASE_URL; ?>auth/logout" class="flex items-center space-x-3 text-red-600 hover:bg-red-50 p-3 rounded-lg">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>
