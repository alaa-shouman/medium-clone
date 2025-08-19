<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <div class="navbar-brand col-md-4 col-lg-3 me-0 px-3">
        <a href="#" class="text-decoration-none text-white">
            <i class="fas fa-user-tie"></i>
        </a>
        <a class="text-decoration-none text-white mx-3" onclick="document.getElementById('logout-form').submit();" 
            href="#">
            <i class="fas fa-sign-out"></i> 
            Sign out
        </a>
        <form action="{{ route('admin.logout') }}" method="POST" id="logout-form">
            @csrf
        </form>
    </div>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>        
</header>