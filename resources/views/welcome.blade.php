<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริหารจัดการสินค้าคงคลัง</title>
    
    <!-- Fonts: Sarabun for Thai support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons: Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styling: Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Sarabun', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            500: '#ef4444',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f3f4f6;
        }
        
        .sidebar-link {
            transition: all 0.3s ease;
        }
        
        .sidebar-link:hover {
            transform: translateX(5px);
            background-color: rgba(255, 255, 255, 0.1);
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .submenu.open {
            max-height: 500px; /* Arbitrary large number */
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
    </style>
</head>
<body class="antialiased text-gray-800 h-screen flex overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar" class="bg-brand-900 text-white w-72 flex-shrink-0 flex flex-col transition-all duration-300 transform -translate-x-full md:translate-x-0 fixed md:relative z-30 h-full shadow-2xl">
        <!-- Brand Header -->
        <div class="h-24 flex items-center justify-center bg-gradient-to-r from-brand-900 to-brand-800 border-b border-brand-700 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20 bg-[url('https://image.qwenlm.ai/public_source/923c6d20-2db6-4771-80ac-ee89a6603ffc/199ecf46e-bf68-4980-887e-78f5ca320fb2.png')] bg-cover bg-center"></div>
            <div class="relative z-10 text-center px-4">
                <h1 class="text-xl font-bold tracking-wide text-white drop-shadow-md">Inventory system</h1>
                <p class="text-xs text-brand-100 opacity-90 mt-1">ระบบโปรแกรมบริหารจัดการสินค้าคงคลัง</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 space-y-1">
            
            <!-- Menu 1 -->
            <div class="px-3">
                <button onclick="toggleMenu('menu1', this)" class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg hover:bg-brand-800 focus:outline-none group">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-database text-brand-100 group-hover:text-white transition-colors"></i>
                        <span class="font-medium">งานข้อมูลอ้างอิง</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs opacity-70 transition-transform duration-200" id="icon-menu1"></i>
                </button>
                <div id="menu1" class="submenu ml-4 border-l-2 border-brand-700 pl-2 mt-1">
                    <a href="#" class="block px-4 py-2 text-sm text-brand-100 hover:text-white hover:bg-brand-800/50 rounded-md transition-colors">
                        <i class="fa-regular fa-circle text-[10px] mr-2"></i>1.1 บันทึก/แก้ไข ข้อมูลลูกค้า
                    </a>
                    <a href="#" class="block px-4 py-2 text-sm text-brand-100 hover:text-white hover:bg-brand-800/50 rounded-md transition-colors">
                        <i class="fa-regular fa-circle text-[10px] mr-2"></i>1.2 บันทึก/แก้ไข ข้อมูลสินค้า
                    </a>
                </div>
            </div>

            <!-- Menu 2 -->
            <div class="px-3 mt-2">
                <button onclick="toggleMenu('menu2', this)" class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg hover:bg-brand-800 focus:outline-none group">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-briefcase text-brand-100 group-hover:text-white transition-colors"></i>
                        <span class="font-medium">การทำงานประจำวัน</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs opacity-70 transition-transform duration-200" id="icon-menu2"></i>
                </button>
                <div id="menu2" class="submenu ml-4 border-l-2 border-brand-700 pl-2 mt-1">
                    <a href="#" class="block px-4 py-2 text-sm text-brand-100 hover:text-white hover:bg-brand-800/50 rounded-md transition-colors">
                        <i class="fa-regular fa-circle text-[10px] mr-2"></i>2.1 บันทึก/แก้ไข การสั่งซื้อสินค้า
                    </a>
                    <a href="#" class="block px-4 py-2 text-sm text-brand-100 hover:text-white hover:bg-brand-800/50 rounded-md transition-colors">
                        <i class="fa-regular fa-circle text-[10px] mr-2"></i>2.2 การประมวลผลข้อมูลการสั่งสินค้า
                    </a>
                </div>
            </div>

            <!-- Menu 3 -->
            <div class="px-3 mt-2">
                <button onclick="toggleMenu('menu3', this)" class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg hover:bg-brand-800 focus:outline-none group">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-chart-pie text-brand-100 group-hover:text-white transition-colors"></i>
                        <span class="font-medium">รายงาน</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs opacity-70 transition-transform duration-200" id="icon-menu3"></i>
                </button>
                <div id="menu3" class="submenu ml-4 border-l-2 border-brand-700 pl-2 mt-1">
                    <a href="#" class="block px-4 py-2 text-sm text-brand-100 hover:text-white hover:bg-brand-800/50 rounded-md transition-colors">
                        <i class="fa-regular fa-circle text-[10px] mr-2"></i>3.1 รายงานกำหนดสั่งซื้อ
                    </a>
                </div>
            </div>

            <!-- Menu 4 (Logout) -->
            <div class="px-3 mt-8">
                <button onclick="toggleMenu('menu4', this)" class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg hover:bg-red-800 focus:outline-none group bg-red-900/30 border border-red-800/50">
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-right-from-bracket text-red-200 group-hover:text-white transition-colors"></i>
                        <span class="font-medium text-red-100">ออกจากระบบ</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs opacity-70 transition-transform duration-200" id="icon-menu4"></i>
                </button>
                <div id="menu4" class="submenu ml-4 border-l-2 border-red-800 pl-2 mt-1">
                    <a href="#" class="block px-4 py-2 text-sm text-red-200 hover:text-white hover:bg-red-800/50 rounded-md transition-colors">
                        <i class="fa-solid fa-power-off text-[10px] mr-2"></i>4.1 ออกจากระบบโปรแกรม
                    </a>
                </div>
            </div>

        </nav>

        <!-- User Profile Footer -->
        <div class="p-4 bg-brand-950 border-t border-brand-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brand-700 flex items-center justify-center text-white font-bold border-2 border-brand-500">
                    AD
                </div>
                <div>
                    <p class="text-sm font-medium text-white">Admin User</p>
                    <p class="text-xs text-brand-300">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Overlay for Mobile -->
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black bg-opacity-50 z-20 hidden md:hidden glass-effect"></div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10 h-16 flex items-center justify-between px-6">
            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="md:hidden text-gray-500 hover:text-brand-700 focus:outline-none mr-4">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>
            </div>
            <div class="flex items-center space-x-4">
                <button class="relative p-2 text-gray-400 hover:text-brand-600 transition-colors">
                    <i class="fa-regular fa-bell text-xl"></i>
                    <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </button>
                <button class="p-2 text-gray-400 hover:text-brand-600 transition-colors">
                    <i class="fa-solid fa-gear text-xl"></i>
                </button>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            
            <!-- Welcome Card -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-2">ยินดีต้อนรับสู่ระบบบริหารจัดการสินค้าคงคลัง</h3>
                <p class="text-gray-500">เลือกเมนูด้านซ้ายเพื่อเริ่มจัดการข้อมูลสินค้าและคำสั่งซื้อ</p>
            </div>

            <!-- Stats Grid (Example Content) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-brand-500 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">คำสั่งซื้อใหม่</p>
                            <p class="text-2xl font-bold text-gray-800">12</p>
                        </div>
                        <div class="p-3 bg-brand-50 rounded-full text-brand-600">
                            <i class="fa-solid fa-cart-shopping text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">ลูกค้าทั้งหมด</p>
                            <p class="text-2xl font-bold text-gray-800">348</p>
                        </div>
                        <div class="p-3 bg-blue-50 rounded-full text-blue-600">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">สินค้าคงเหลือ</p>
                            <p class="text-2xl font-bold text-gray-800">1,204</p>
                        </div>
                        <div class="p-3 bg-green-50 rounded-full text-green-600">
                            <i class="fa-solid fa-boxes-stacked text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-1">รอการประมวลผล</p>
                            <p class="text-2xl font-bold text-gray-800">5</p>
                        </div>
                        <div class="p-3 bg-orange-50 rounded-full text-orange-600">
                            <i class="fa-solid fa-clock text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table Placeholder -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h4 class="font-semibold text-gray-800">รายการล่าสุด</h4>
                    <button class="text-sm text-brand-600 hover:text-brand-800 font-medium">ดูทั้งหมด</button>
                </div>
                <div class="p-6 text-center text-gray-400 py-12">
                    <i class="fa-regular fa-folder-open text-4xl mb-3 opacity-50"></i>
                    <p>ยังไม่มีข้อมูลล่าสุด</p>
                </div>
            </div>

        </main>
    </div>

    <script>
        // Toggle Sidebar on Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        // Toggle Submenus (Accordion Style)
        function toggleMenu(menuId, btn) {
            const menu = document.getElementById(menuId);
            const icon = document.getElementById('icon-' + menuId);
            const isOpen = menu.classList.contains('open');

            // Close all other menus (Optional - remove this block if you want multiple open)
            document.querySelectorAll('.submenu').forEach(el => {
                el.classList.remove('open');
            });
            document.querySelectorAll('.fa-chevron-down').forEach(el => {
                el.style.transform = 'rotate(0deg)';
            });

            if (!isOpen) {
                menu.classList.add('open');
                icon.style.transform = 'rotate(180deg)';
            }
        }
    </script>
</body>
</html>

