
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PUP E-Library | PUP-Biñan Campus</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/headerfooter.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Header -->
    <?php include __DIR__ . '/shared-pages/header.php'; ?>


    <!-- Hero Section -->
    <section class="hero-section">

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <h1>WELCOME!</h1>

            <h2>
                An E-Journal and Academic<br>
                Research Repository
            </h2>

            <div class="hero-search">

                <i class="bi bi-search"></i>

                <input
                    type="search"
                    placeholder="Search for latest research or keywords..."
                    aria-label="Search research">

                <button type="button" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>

            </div>

        </div>

    </section>


    <!-- Explore Our Collection -->
    <section class="collection-section">

        <div class="section-heading">
            <h2>Explore Our Collection</h2>
            <p>
                Discover a wide range of academic resources and research materials from the PUP community.
            </p>
        </div>

        <div class="collection-grid">

            <a href="#" class="collection-card">

                <div class="collection-icon">
                    <i class="bi bi-book-half"></i>
                </div>

                <h3>E-Journals</h3>

                <p>Access scholarly<br>articles and periodicals.</p>

                <span class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </span>

            </a>


            <a href="#" class="collection-card">

                <div class="collection-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <h3>Theses and<br>Dissertation</h3>

                <p>Browse undergraduate and<br>graduate research.</p>

                <span class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </span>

            </a>


            <a href="#" class="collection-card">

                <div class="collection-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>

                <h3>Research<br>Repository</h3>

                <p>Explore PUP academic<br>outputs and publications.</p>

                <span class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </span>

            </a>


            <a href="#" class="collection-card">

                <div class="collection-icon">
                    <i class="bi bi-journal-bookmark"></i>
                </div>

                <h3>Research Guide</h3>

                <p>Learn, cite, and conduct<br>better research.</p>

                <span class="card-arrow">
                    <i class="bi bi-arrow-right"></i>
                </span>

            </a>

        </div>

    </section>


    
<!-- Recently Added Publication -->
<section class="publications-section">

    <div class="section-heading">
        <h2>Recently Added Publication</h2>
        <p>
            Check out the latest research, thesis, and academic papers in our repository.
        </p>
    </div>

    <div class="publications-grid">

        <!-- Publication 1 -->
        <a href="#" class="publication-card">

            <div class="publication-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div class="publication-details">

                <span class="publication-type">Research Paper</span>

                <h3>
                    AI-Assisted Security Screening Using Thermal Imaging and Metal Detection
                </h3>

                <p>Academic Research Publication</p>

            </div>

        </a>


        <!-- Publication 2 -->
        <a href="#" class="publication-card">

            <div class="publication-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div class="publication-details">

                <span class="publication-type">Thesis</span>

                <h3>
                    Design and Evaluation of a Real-Time In-Vehicle Alcohol Detection System
                </h3>

                <p>Academic Research Publication</p>

            </div>

        </a>


        <!-- Publication 3 -->
        <a href="#" class="publication-card">

            <div class="publication-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div class="publication-details">

                <span class="publication-type">Research Paper</span>

                <h3>
                    IoT-Based Smart Tollgate System with Automated Vehicle Detection
                </h3>

                <p>Academic Research Publication</p>

            </div>

            </a>

        </div>

    </section>



    <!-- Why Use PUP E-Library -->
    <section class="benefits-section">

        <div class="section-heading">
            <h2>Why Use PUP E-Library?</h2>
            <p>A reliable and accessible platform for your academic and research needs.</p>
        </div>

        <div class="benefits-grid">

            <div class="benefit-card">

                <div class="benefit-icon">
                    <i class="bi bi-person-lock"></i>
                </div>

                <div class="benefit-details">
                    <h3>Easy Access</h3>
                    <p>Read and download research anytime, anywhere.</p>
                </div>

            </div>


            <div class="benefit-card">

                <div class="benefit-icon">
                    <i class="bi bi-search"></i>
                </div>

                <div class="benefit-details">
                    <h3>Research Discovery</h3>
                    <p>Find relevant studies, theses, and academic publications.</p>
                </div>

            </div>


            <div class="benefit-card">

                <div class="benefit-icon">
                    <i class="bi bi-building"></i>
                </div>

                <div class="benefit-details">
                    <h3>Academic Resources</h3>
                    <p>Access credible resources and PUP-curated materials.</p>
                </div>

            </div>

        </div>

    </section>


    <!-- Footer -->
    <?php include __DIR__ . '/shared-pages/footer.php'; ?>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>

</body>
</html>
