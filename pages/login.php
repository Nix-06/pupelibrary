
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | PUP E-Library</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Global Styles -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Account Page Styles -->
    <link rel="stylesheet" href="../assets/css/account.css">
</head>

<body>

    <div class="container-fluid login-container">
        <div class="row min-vh-100">

            <!-- LEFT SIDE: LIBRARY -->
            <div class="col-lg-6 brand-panel">

                <div class="brand-content text-center">

                    <!-- Logo -->
                    <div class="logo-placeholder"></div>

                    <h1 class="brand-title">PUP E-Library</h1>

                    <div class="campus-name">
                        <span></span>
                        <h2>PUP-Biñan Campus</h2>
                        <span></span>
                    </div>

                    <p class="brand-description">
                        An E-Journal and Academic<br>
                        Research Repository
                    </p>

                </div>

                <img src="../assets/images/pup-campus.png"
                     alt="PUP Biñan Campus"
                     class="campus-image">

            </div>


            <!-- RIGHT SIDE -->
            <div class="col-lg-6 login-panel">

                <div class="login-card">

                    <h2 class="login-title">Log in your Account</h2>

                    <p class="login-subtitle">
                        Access academic research, e-journals,
                        and university publications.
                    </p>

                    <form id="loginForm">

                        <!-- Username -->
                        <div class="input-group login-input-group">
                            <span class="input-group-text">
                                <i class="bi bi-at"></i>
                            </span>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Username"
                                   name="username"
                                   required>
                        </div>


                        <!-- Password -->
                        <div class="input-group login-input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   class="form-control"
                                   placeholder="Password"
                                   id="password"
                                   name="password"
                                   required>

                            <button class="input-group-text password-toggle"
                                    type="button"
                                    id="togglePassword"
                                    aria-label="Show password">

                                <i class="bi bi-eye-slash" id="passwordIcon"></i>

                            </button>
                        </div>


                        <!-- Forgot Password -->
                        <div class="forgot-password">
                            <a href="forgot-password.php">
                                Forgot Password?
                            </a>
                        </div>


                        <!-- Login Button -->
                        <button type="submit" class="btn login-button">
                            Log in
                        </button>

                        <div id="loginMessage" class="login-message" role="status"></div>


                        <!-- Divider -->
                        <div class="login-divider">
                            <span>or</span>
                        </div>


                        <!-- Sign Up Button -->
                        <a href="signup.php" class="btn signup-button">
                            Sign Up
                        </a>

                    </form>

                </div>

            </div>

        </div>
    </div>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script src="../assets/js/account.js"></script>

</body>
</html>