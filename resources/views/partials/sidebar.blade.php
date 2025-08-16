<!--**********************************
    Sidebar start
***********************************-->
<div class="quixnav">
    <div class="quixnav-scroll">
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            <li>
                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-gauge"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-label">Slider</li>
            <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                        class="fa-regular fa-images"></i><span class="nav-text">Banner</span></a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('banners.index')}}">Slider</a></li>
                    <li><a href="">Banner</a></li>
                </ul>
            </li>
            <li class="nav-label">SHOP</li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-bookmark"></i>
                    <span class="nav-text">Brand</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-box-open"></i>
                    <span class="nav-text">Product</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-layer-group"></i>
                    <span class="nav-text">Category</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="nav-text">Orders</span>
                </a>
            </li>

            <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                        class="fa-regular fa-chart-area"></i><span class="nav-text">Report</span></a>
                <ul aria-expanded="false">
                    <li><a href="#">Users</a></li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">System</a>
                        <ul aria-expanded="false">
                            <li><a href="./email-compose.html">Compose</a></li>
                            <li><a href="./email-inbox.html">Inbox</a></li>
                            <li><a href="./email-read.html">Read</a></li>
                        </ul>
                    </li>
                    <li><a href="./app-calender.html">Calendar</a></li>
                </ul>
            </li>
            <li><a class="has-arrow" href="javascript:void()" aria-expanded="false"><i
                        class="fa-regular fa-sliders"></i><span class="nav-text">Setting</span></a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('users.index')}}">Users</a></li>
                    <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">System</a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('roles.index')}}">Manage Roles and Permissions</a></li>
                            <li><a href="./email-inbox.html">Inbox</a></li>
                            <li><a href="./email-read.html">Read</a></li>
                        </ul>
                    </li>
                    <li><a href="./app-calender.html">Calendar</a></li>
                </ul>
            </li>
            <!-- Other menu items -->
        </ul>
    </div>
</div>

<!--**********************************
    Sidebar end
***********************************-->
