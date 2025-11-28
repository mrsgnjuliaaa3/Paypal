<?php
// donation.php
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donation Drive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #c3f5f8, #9ac2fa);
            background-attachment: fixed;
        }

        section {
            padding: 60px 0;
        }

        .glass {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .navbar-glass {
            background: rgba(0, 0, 0, 0.45) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-part {
            display: none;
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-glass sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Donation Drive</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showMainPage('home')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showMainPage('about')">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showMainPage('contact')">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('donate')">Donate</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="main" class="page-part" style="display:block;">
        <!-- HOME SECTION -->
        <section id="home">
            <div class="container">
                <div class="glass text-center">
                    <h1 class="display-5 fw-bold">Welcome to Our Donation Drive</h1>
                    <p class="lead mt-3">
                        Together, we can make a difference. Your contributions help bring hope, support, and essential
                        resources to communities in need.
                    </p>
                </div>
            </div>
        </section>

        <!-- ABOUT US SECTION -->
        <section id="about">
            <div class="container">
                <div class="glass text-center">
                    <h2 class="mb-4">About Us</h2>
                    <p class="fs-5">
                        Our Donation Drive initiative was established to support families and individuals affected
                        by poverty, disasters, and emergencies. Our mission is to provide food, clothing, hygiene
                        kits, and financial help to those who need it most.
                    </p>
                    <p class="fs-5">
                        We work with volunteers, local organizations, and kind-hearted donors to ensure assistance
                        reaches the right people at the right time. Every donation—big or small—creates a meaningful impact.
                    </p>
                </div>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact">
            <div class="container">
                <div class="glass text-center">
                    <h2 class="mb-4">Contact Us</h2>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <p class="fs-5"><strong>Email:</strong> donationdrive@gmail.com</p>
                            <p class="fs-5"><strong>Phone:</strong> +63 912 345 6789</p>
                            <p class="fs-5"><strong>Address:</strong> Manila, Philippines</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- DONATE PAGE PART -->
    <div id="donate" class="page-part">
        <section>
            <div class="container">
                <div class="glass text-center">
                    <h2 class="mb-4">Donate</h2>
                    <p class="fs-5">
                        Welcome to the Donate page. You can integrate a PayPal form or other donation methods here.
                    </p>
                    
                    <!-- Example: Donation Form -->
                    <form action="process_donation.php" method="POST">
                        <div class="mb-3">
                            <label for="donorName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="donorName" name="donorName" required>
                        </div>
                        <div class="mb-3">
                            <label for="donorEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="donorEmail" name="donorEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="donationAmount" class="form-label">Donation Amount (USD)</label>
                            <input type="number" class="form-control" id="donationAmount" name="donationAmount" min="1" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Donate</button>
                    </form>

                    <p class="fs-5 mt-3">Thank you for supporting our cause!</p>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showPage(pageId) {
            document.getElementById('main').style.display = 'none';
            document.getElementById('donate').style.display = 'none';
            document.getElementById(pageId).style.display = 'block';
            if (pageId === 'main') {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function showMainPage(sectionId) {
            document.getElementById('donate').style.display = 'none';
            document.getElementById('main').style.display = 'block';
            setTimeout(() => {
                const section = document.getElementById(sectionId);
                section.scrollIntoView({ behavior: 'smooth' });
            }, 50);
        }
    </script>

</body>

</html>
