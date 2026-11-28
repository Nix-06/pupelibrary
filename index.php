
<?php $activeNav = $activeNav ?? 'home'; ?>
<header class="site-header">
    <div class="header-container">

        <!-- Website Branding -->
        <a href="../index.php" class="header-brand">
            <div class="header-logo-placeholder"></div>

            <div class="header-brand-text">
                <h1>PUP E-Library</h1>
                <span>PUP-Biñan Campus</span>
            </div>
        </a>

        <!-- Navigation -->
        <nav class="header-navigation">
            <a href="../index.php" class="nav-link<?= $activeNav === 'home' ? ' active' : '' ?>">Home</a>
            <a href="#" class="nav-link">Programs</a>
            <a href="#" class="nav-link">Research Guides</a>
            <a href="#" class="nav-link">About</a>
        </nav>

        <!-- Account Dropdown -->
        <div class="header-account">
            <button type="button"
                    class="account-button"
                    aria-label="Account menu"
                    aria-haspopup="true">
                <span class="account-icon">
                    <span class="account-head"></span>
                    <span class="account-body"></span>
                </span>
            </button>

            <div class="account-dropdown">
                <a href="#" class="dropdown-link">My Account</a>
                <a href="#" class="dropdown-link">Logout</a>
            </div>
        </div>

    </div>
</header>
