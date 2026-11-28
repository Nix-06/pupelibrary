
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up | PUP E-Library</title>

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

            <!-- LEFT SIDE: BRANDING -->
            <div class="col-lg-6 brand-panel">

                <div class="brand-content text-center">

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

                <img
                    src="../assets/images/pup-campus.png"
                    alt="PUP Biñan Campus"
                    class="campus-image"
                >

            </div>


            <!-- RIGHT SIDE: SIGN UP -->
            <div class="col-lg-6 login-panel signup-panel">

                <div class="signup-card">

                    <!-- BACK BUTTON -->
                    <a href="login.php"
                       class="signup-back"
                       aria-label="Back to login">

                        <i class="bi bi-arrow-left"></i>

                    </a>


                    <!-- HEADING -->
                    <h2 class="signup-title">
                        Create your Account
                    </h2>

                    <p class="signup-subtitle">
                        Sign up to access academic research, e-journals,
                        and university publications.
                    </p>


                    <form id="signupForm">

                        <!-- STUDENT NAME -->
                        <div class="signup-field">

                            <label>Student Name</label>

                            <div class="row g-2">

                                <div class="col-5">
                                    <input
                                        type="text"
                                        class="form-control signup-input"
                                        name="last_name"
                                        placeholder="Last Name"
                                        required
                                    >
                                </div>

                                <div class="col-7">
                                    <input
                                        type="text"
                                        class="form-control signup-input"
                                        name="given_name"
                                        placeholder="Given Name"
                                        required
                                    >
                                </div>

                            </div>

                        </div>


                        <!-- EMAIL -->
                        <div class="signup-field">

                            <label for="email">Email</label>

                            <input
                                type="email"
                                class="form-control signup-input"
                                id="email"
                                name="email"
                                placeholder="Email"
                                required
                            >

                        </div>


                        <!-- USERNAME -->
                        <div class="signup-field">

                            <label for="username">
                                Create your username
                            </label>

                            <input
                                type="text"
                                class="form-control signup-input"
                                id="username"
                                name="username"
                                placeholder="Username"
                                required
                            >

                        </div>


                        <!-- PASSWORD -->
                        <div class="signup-field">

                            <label for="password">
                                Create your password
                            </label>

                            <div class="input-group signup-password-group">

                                <input
                                    type="password"
                                    class="form-control signup-input"
                                    id="password"
                                    name="password"
                                    placeholder="Password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="input-group-text signup-password-toggle"
                                    id="togglePassword"
                                    aria-label="Show password"
                                >
                                    <i class="bi bi-eye-slash" id="passwordIcon"></i>
                                </button>

                            </div>

                        </div>


                        <!-- SIGN UP BUTTON -->
                        <button type="submit" class="btn signup-submit">
                            Sign up
                        </button>

                        <div
                            id="signupMessage"
                            class="signup-message"
                            role="status">
                        </div>


                        <!-- LOGIN LINK -->
                        <p class="signup-login-link">
                            Already have an account?
                            <a href="login.php">Log In</a>
                        </p>

                    </form>

                </div>

            </div>

        </div>
    </div>


    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- CUSTOM JAVASCRIPT -->
    <script src="../assets/js/account.js"></script>

</body>
</html>
