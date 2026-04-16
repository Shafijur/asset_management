<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashStyle.css') }}">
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
                    <h4>Asset Details</h4>
                    <ul>
                        <li><strong>Asset ID:</strong> {{ $asset->a_id }}</li>
                        <li><strong>Name:</strong> {{ $asset->a_name }}</li>
                        <li><strong>Department:</strong> {{ $asset->dep }}</li>
                        <li><strong>Location:</strong> {{ $asset->locatio }}</li>
                    </ul>

                </div>


                <form action="{{ route('asset.history.store') }}" method="POST">
                @csrf
                <input type="hidden" name="asset_id" value="{{ $asset->id }}">

                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label>Service Date</label>
                        <input type="date" name="service_date" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Service By</label>
                        <input type="text" name="service_by" class="form-control">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label>Cost</label>
                        <input type="number" name="cost" class="form-control">
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Problem</label>
                        <textarea name="problem" class="form-control" required></textarea>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Action Taken</label>
                        <textarea name="action_taken" class="form-control" required></textarea>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Next Service Date</label>
                        <input type="date" name="next_service_date" class="form-control">
                    </div>

                    <div class="col-md-6 mb-2">
                        <label>Notes</label>
                        <textarea name="notes" class="form-control"></textarea>
                    </div>
                </div>

                <button class="btn btn-success mt-2">+ Add Service Log</button>
                </form>

            </div>
            <table class="table table-bordered mt-4">
            <thead>
            <tr>
                <th>Date</th>
                <th>Service By</th>
                <th>Problem</th>
                <th>Action</th>
                <th>Cost</th>
                <th>Next Service</th>
                <th>Notes</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($histories as $history)
            <tr>
                <td>{{ $history->service_date }}</td>
                <td>{{ $history->service_by }}</td>
                <td>{{ $history->problem }}</td>
                <td>{{ $history->action_taken }}</td>
                <td>৳ {{ $history->cost }}</td>
                <td>{{ $history->next_service_date ?? '-' }}</td>
                <td>{{ $history->notes }}</td>
                <td>
                    <form action="{{ route('asset.history.delete') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id" value="{{ $history->id }}">
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
            </table>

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
