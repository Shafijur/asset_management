<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" type="image/x-icon" href=".img/logo/{{ $logo->img }}">
  <title>Asset Management</title>
  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Asset Management</title>
  <!-- Custom CSS -->



    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashStyle.css">
</head>
<body>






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
                <span class="me-2 d-none d-md-inline">Welcome, <strong id="userDisplayName">Admin</strong></span>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="lo_but">
                                @csrf
                                <button type="submit" onclick="return confirm('Are you sure to logout?')"><i class="fas fa-sign-out-alt"></i> Logout</button>
                            </form>
            </div>
        </div>





<!-- Footer Section -->
<footer class="pt-5 pb-3 mt-5">
  <div class="container eret">
    <h1>Please wait while your email is under review. If all provided information is correct, your account will be approved shortly. <br> <br>
        If any false or fraudulent information is found, approval will be denied. Thank you. </h1>

        {{-- <a href="{{ url('home') }}">
        <button class="btn mt-3">Back to Dashboard</button>
        </a> --}}
        {{-- <div class="text-center mt-3">
    <a href="{{ url('home') }}">
        <button class="btn">Back to Dashboard</button>
    </a>
</div>
<form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          class="d-inline-block">
        @csrf
        <button type="submit"
                class="btn"
                onclick="return confirm('Are you sure to logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form> --}}
    <div style="display:flex; flex-direction:column; align-items:center; margin-top:20px;">

    <a href="{{ url('home') }}" style="margin-bottom:10px;">
        <button class="btn btn-outline-success">
            Back to Dashboard
        </button>
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
                class="btn btn-outline-danger"
                onclick="return confirm('Are you sure to logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>

</div>



  </div>




</body>
</html>


