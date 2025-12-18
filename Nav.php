<?php
require_once __DIR__ . '/banner_image_change/banner_functions.php';
$navbarLogo = getBanner('navbar_logo');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <link rel="stylesheet" href="path/to/bootstrap.min.css">
</head>
<body>
<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <h4 style="color: #119f11; margin: 2px; background-color: rgb(250, 253, 251); border-radius: 3px;">GHSS</h4>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <!-- Dynamic Navbar Logo -->
      

<img src="<?php echo $navbarLogo; ?>" 
     style="border-radius: 2px; width: 30px; height: 30px;" 
     alt="Logo">


            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
                <li class="nav-item">
                    <a class="nav-link active" href="Index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="About.php">About us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Contact.php">Contact us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Addmission.php">Admission</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                       aria-expanded="false">
                       Subject
                    </a>
                    <ul class="dropdown-menu text-center start-50 translate-middle-x">
                        <li><a class="dropdown-item" href="#">English</a></li>
                        <li><a class="dropdown-item" href="#">Math</a></li>
                        <li><a class="dropdown-item" href="#">Urdu</a></li>
                        
                    </ul>
                </li>
            </ul>

            <form class="d-flex" role="search" action="search.php" method="get">
                <input class="form-control me-2" type="search" name="query" placeholder="Search for information..." aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>

            <div class="ms-3">
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#LoginModal">Login</button>
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#SignUpModal">SignUp</button>
            </div>
        </div>
    </div>
</nav>


</body>
</html>
