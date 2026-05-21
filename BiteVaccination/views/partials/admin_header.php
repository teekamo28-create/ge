<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <i class="fas fa-paw text-blue-600 text-2xl mr-3"></i>
                <span class="font-bold text-xl text-gray-800"><?php echo htmlspecialchars($headerTitle ?? 'BiteCare System'); ?></span>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <img src="https://picsum.photos/seed/admin/40/40.jpg" alt="Profile" class="w-8 h-8 rounded-full">
                    <span class="text-sm font-medium"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></span>
                </div>
            </div>
        </div>
    </div>
</nav>
