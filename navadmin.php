<style>
#hamburger {
    position: fixed;
    top: 15px; 
    left: 15px; 
    width: 40px;
    height: 40px;
    cursor: pointer;
    z-index: 1100; 
    transition: transform 0.3s ease;
}

#hamburger g path {
    stroke: #fff;
}


.main-menu {
            width: 250px;
            height: 100%;
            background: #333;
            position: fixed;
            top: 0;
            left: -250px;
            transition: left 0.3s ease;
            overflow-y: auto;
            z-index: 1000;
        }

        .main-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .main-menu ul li {
            padding: 15px;
        }

        .main-menu ul li a {
            text-decoration: none;
            color: #fff;
            display: block;
        }

        .main-menu ul li a:hover {
            background: #575757;
        }

        .main-menu ul.logout {
            position: absolute;
            bottom: 0;
            width: 100%;
        }


        .content {
            margin-left: 0;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        .content.active {
            margin-left: 250px;
        }


        .main-menu.active {
            left: 0;
        }

        .header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: #333;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    z-index: 1100;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.header-title {
    font-size: 1.2rem;
    margin: 0;
    color: #fff;
}
</style>
<header class="header">
        <!-- Tombol Hamburger -->
        <svg id="hamburger" class="Header__toggle-svg" viewBox="0 0 60 40">
            <g stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                <path id="top-line" d="M10,10 L50,10 Z"></path>
                <path id="middle-line" d="M10,20 L50,20 Z"></path>
                <path id="bottom-line" d="M10,30 L50,30 Z"></path>
            </g>
        </svg>
    </header>
        <!-- Sidebar -->
        <nav class="main-menu">
        <br>
        <br>
        <ul>
            <li>
                <a href="admin_dashboard.php">
                    <i class="fa fa-home fa-lg"></i>
                    <span class="nav-text">Home</span>
                </a>
            </li>
            <li>
                <a href="control_register.php">
                    <i class="fa fa-clock-o fa-lg"></i>
                    <span class="nav-text">Control Register</span>
                </a>
            </li>
            <li>
                <a href="crud_users.php">
                    <i class="fa fa-desktop fa-lg"></i>
                    <span class="nav-text">CRUD Users</span>
                </a>
            </li>
            <li>
                <a href="post_announcement.php">
                    <i class="fa fa-plane fa-lg"></i>
                    <span class="nav-text">Manage Announcements</span>
                </a>
            </li>
            <li>
                <a href="manage_marketplace.php">
                    <i class="fa fa-shopping-cart"></i>
                    <span class="nav-text">Manage Marketplace</span>
                </a>
            </li>
        </ul>
        <ul class="logout">
            <li>
                <a href="logout.php">
                    <i class="fa fa-sign-out fa-lg"></i>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </nav>
        <!-- JavaScript -->
        <script>
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.querySelector('.main-menu');
        const content = document.querySelector('.content');

        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('active'); 
            content.classList.toggle('active'); 
        });

    </script>
    </html>