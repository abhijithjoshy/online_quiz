<div class="topbar">
    <div class="container d-flex justify-between align-center">
        <a href="{{ route('dashboard') }}" class="logo text-white font-bold text-xl" style="color: white"><h3>Online Quiz</h3></a>
        <div class="d-flex align-center gap-3">
            @auth
                <span class="text-white" style="margin:5px;color:white">Hi, {{ auth()->user()->name }}</span>
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light" style="margin:5px">Profile</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline" style="margin:5px">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-light">Register</a>
            @endauth
        </div>
    </div>
</div>