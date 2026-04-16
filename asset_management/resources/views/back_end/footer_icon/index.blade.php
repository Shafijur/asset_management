<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashStyle.css">
</head>
<body>

    <!-- Dashboard -->
    <div id="dashboard" class="dashboard">
        <!-- Header -->
        <div class="header">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="logo lgo">
                    <a href="{{ url('home') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Admin Dashboard</span>
                    </a>
                </div>
            </div>
            <div class="user-actions">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="lo_but">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure to logout?')"><i class="fas fa-sign-out-alt"></i> Logout</button>
                            </form>
            </div>
        </div>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">

            <div class="menu-item active">
                <a href="{{ url('home') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('users.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('footer_icon.index') }}">
                    <i class="fa-solid fa-capsules"></i>
                    <span>All Assets</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('about_skill.index') }}">
                    <i class="fa-solid fa-list"></i>
                    <span>Categories</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('first_anim.index') }}">
                    <i class="fa-regular fa-building"></i>
                    <span>Departments</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('about_icon.index') }}">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Location</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('supplier.index') }}">
                    <i class="fa-brands fa-supple"></i>
                    <span>Supplier</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('banner_icon.index') }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('cv.index') }}">
                    <i class="fa-solid fa-feather-pointed"></i>
                    <span>CV</span>
                </a>
            </div>
            <div class="menu-item">
                <a href="{{ route('logo.index') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Logo</span>
                </a>
            </div>




        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">


            <div class="table-container">
                <div class="table-header">
                    <h3>All Assets</h3>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search users...">
                    </div>
                </div>
                @if (session('success'))
                    <div id="success-message" class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="table-responsive">
                    <a href="{{ route('footer_icon.create') }}" class="btn btn-success mb-3">+Add Assets</a>

                    <table id="userTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Asset ID</th>
                                <th>Asset Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Department</th>
                                <th>Supplier</th>
                                <th>Status</th>
                                <th>Warranty</th>
                                <th>Price</th>
                                <th>History</th>
                                <th>Download asset detels</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($banner_icons as $banner_iconss)

                            <tr>
                                <td>{{ $banner_iconss->id }}</td>
                                <td>{{ $banner_iconss->a_id }}</td>
                                <td>{{ $banner_iconss->a_name }}</td>
                                <td>{{ $banner_iconss->a_catagori }}</td>
                                <td>{{ $banner_iconss->locatio }}</td>
                                <td>{{ $banner_iconss->dep }}</td>
                                <td>{{ $banner_iconss->suplay }}</td>
                                {{-- <td>{{ $banner_iconss->statas }}</td> --}}

                                <td>
                                    @if ($banner_iconss->auto_status == 'Under Warranty')
                                        <span class="badge bg-success">
                                            Under Warranty <br>
                                            <small>Until {{ \Carbon\Carbon::parse($banner_iconss->warenti)->format('m/Y') }}</small>
                                        </span>

                                    @elseif ($banner_iconss->auto_status == 'Expires Today')
                                        <span class="badge bg-warning text-dark">
                                            Expires Today
                                        </span>

                                    @elseif ($banner_iconss->auto_status == 'Expired')
                                        <span class="badge bg-danger">
                                            Expired <br>
                                            <small>{{ \Carbon\Carbon::parse($banner_iconss->warenti)->format('m/Y') }}</small>
                                        </span>

                                    @else
                                        <span class="badge bg-secondary">
                                            No Warranty
                                        </span>
                                    @endif
                                </td>



                                <td>
                                    {{ \Carbon\Carbon::parse($banner_iconss->warenti)->format('d M Y') }}
                                </td>

                                <td><i class="fa-solid fa-bangladeshi-taka-sign"></i> {{ $banner_iconss->price }}</td>

                                <td>
                                    <a href="{{ route('asset.history', $banner_iconss->id) }}"
                                    class="btn btn-info btn-sm mb-1">
                                        <i class="fas fa-history"></i> History
                                    </a>


                                </td>
                                <td>
                                    <a href="{{ route('asset.download', $banner_iconss->id) }}"
                                    class="btn btn-success btn-sm">
                                        <i class="fas fa-download"></i> Details
                                    </a>
                                </td>

                                <td class="d-flex">

                                    <!-- Edit -->
                                    <form action="{{ route('footer_icon.edit') }}" class="me-1" method="POST" style="display:inline;">

                                        @csrf
                                        <input type="hidden" name="id" value="{{ $banner_iconss->id }}">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></button>
                                    </form>
                                    <!-- Edit -->
                                    <form action="{{ route('footer_icon.destroy') }}" method="POST" style="display:inline;">

                                        @csrf
                                        <input type="hidden" name="id" value="{{ $banner_iconss->id }}">
                                        <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>

                                </td>
                            </tr>

                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

   <script>
    // DOM Elements
    const dashboard = document.getElementById('dashboard');
    const logoutBtn = document.getElementById('logoutBtn');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.getElementById('mainContent');
    const searchInput = document.getElementById('searchInput');

    // Logout Functionality
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            // আপনার logout logic here
            alert('Logging out...');
        });
    }

    // Mobile Menu Toggle
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('mobile-open');
            sidebarOverlay.classList.toggle('active');
        });
    }

    // Close sidebar when overlay is clicked
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        });
    }

    // Search Functionality - Fixed
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            const userTable = document.getElementById('userTable');

            if (userTable && userTable.getElementsByTagName('tbody')[0]) {
                const tableRows = userTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

                for (let i = 0; i < tableRows.length; i++) {
                    const row = tableRows[i];
                    const cells = row.getElementsByTagName('td');
                    let found = false;

                    for (let j = 0; j < cells.length - 1; j++) {
                        const cellText = cells[j].textContent.toLowerCase();
                        if (cellText.includes(searchText)) {
                            found = true;
                            break;
                        }
                    }

                    row.style.display = found ? '' : 'none';
                }
            }
        });
    }

    // Menu Item Active State
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            menuItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');

            // Close sidebar on mobile after selection
            if (window.innerWidth < 768) {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
            }
        });
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        }
    });
</script>

<script>
    // page load হলে run হবে
    window.addEventListener('DOMContentLoaded', (event) => {
        const msg = document.getElementById('success-message');
        if(msg){
            setTimeout(() => {
                // fade out effect
                msg.style.transition = "opacity 0.5s ease";
                msg.style.opacity = '0';
                // 0.5s পরে completely remove
                setTimeout(() => { msg.remove(); }, 500);
            }, 3000); // 3000ms = 3 seconds
        }
    });
</script>
</body>
</html>
