<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','MyShop') - Product Management</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    * { transition: all 0.25s ease-in-out; }

    .sidebar {
      width: 16rem;
      transition: width 0.3s;
    }
    .sidebar.collapsed {
      width: 4.5rem;
    }
    .sidebar.collapsed .link-text {
      display: none;
    }
    .sidebar-link.active {
      background-color: #4f46e5;
      color: #ffffff !important;
      font-weight: 600;
    }
    .sidebar-link.active i {
      color: #ffffff !important;
    }
    .sidebar-link:hover {
      background-color: #eef2ff;
      color: #312e81;
    }
  </style>
</head>

<body class="bg-gray-100 font-sans antialiased text-gray-800">
  <div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar bg-white text-gray-800 border-r border-gray-200 p-4 flex flex-col justify-between shadow-md">
      <div>
        <!-- Logo -->
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-3">
            <!-- ✅ Logo stays visible -->
            <img src="https://cdn-icons-png.flaticon.com/512/857/857681.png"
                 alt="logo"
                 class="w-8 h-8 rounded-full bg-indigo-100 p-1">
            <span class="link-text text-lg font-bold text-indigo-700">MyShop</span>
          </div>

          <!-- Collapse Button -->
          <button id="collapseBtn" class="hidden md:inline-flex p-2 rounded hover:bg-gray-100">
            <i id="collapseIcon" class="bi bi-chevron-left text-gray-600"></i>
          </button>
        </div>

        <!-- Navigation -->
        <nav class="space-y-2">
          <!-- Dashboard -->
          <a href="{{ route('dashboard') }}"
             class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-md hover:bg-indigo-50 transition duration-150
                    {{ request()->routeIs('dashboard') ? 'active' : '' }}">
             <i class="bi bi-bar-chart text-lg"></i>
             <span class="link-text">Dashboard</span>
          </a>

          <!-- Add Product -->
          <a href="{{ route('products.create') }}"
             class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-md hover:bg-indigo-50 transition duration-150
                    {{ request()->routeIs('products.create') ? 'active' : '' }}">
             <i class="bi bi-plus-circle text-lg"></i>
             <span class="link-text">Add Product</span>
          </a>

          <!-- View Products -->
          <a href="{{ route('products.index') }}"
             class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-md hover:bg-indigo-50 transition duration-150
                    {{ request()->routeIs('products.index') || request()->routeIs('products.show') || request()->routeIs('products.edit') ? 'active' : '' }}">
             <i class="bi bi-box-seam text-lg"></i>
             <span class="link-text">View Products</span>
          </a>
        </nav>
      </div>

      <!-- Footer -->
      <div class="pt-4 border-t border-gray-200 text-center text-sm text-gray-500">
        © 2025 MyShop
      </div>
    </aside>

    <!-- Main Section -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- Header -->
      <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 border-b border-gray-200">
        <h1 class="text-xl font-semibold text-gray-800">@yield('title','Dashboard')</h1>
        <div class="text-gray-600">Welcome, <strong>Manager</strong></div>
      </header>

      <!-- Content -->
      <main class="flex-1 overflow-y-auto p-6">
        @if(session('success'))
          <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <p class="font-semibold text-green-800">Success</p>
            <p class="text-sm">{{ session('success') }}</p>
          </div>
        @endif
        @yield('content')
      </main>
    </div>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const collapseBtn = document.getElementById('collapseBtn');
    const collapseIcon = document.getElementById('collapseIcon');

    const savedCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (savedCollapsed) {
      sidebar.classList.add('collapsed');
      collapseIcon.classList.replace('bi-chevron-left', 'bi-chevron-right');
    }

    collapseBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      const collapsed = sidebar.classList.contains('collapsed');
      collapseIcon.classList.toggle('bi-chevron-right', collapsed);
      collapseIcon.classList.toggle('bi-chevron-left', !collapsed);
      localStorage.setItem('sidebarCollapsed', collapsed);
    });
  </script>
</body>
</html>