<nav class="navbar navbar-expand-sm bg-light">

    <div class="container-fluid">
        <!-- Links -->
        <ul class="navbar-nav">
            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link" href="/users">Users</a>
                </li>
            @endif
            <li class="nav-item">
                <a class="nav-link" href="/requests">Requests</a>
            </li>
            @if(auth()->user()->role !== 'user' )
            <li class="nav-item">
                <a class="nav-link" href="/approvals">Approvals</a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="/orders">Orders</a>
            </li>
            @endif
            <li class="nav-item">
                <form method="POST" action="/logoutuser">
                    @csrf
                    <button>Logout</button>
                </form>
            </li>
        </ul>
    </div>

</nav>
