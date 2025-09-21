<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/60cc7488ee.js" crossorigin="anonymous"></script>

    <title>Document</title>
</head>
<style>
    /* Define the active state style for the navigation link */


</style>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-auto bg-light sticky-top">
                <nav class="sidebar">
                    <ul class="nav flex-column">
                      <li class="nav-item">
                        <a class="nav-link" href="#"> Link name </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#"> About page </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#"> Category name </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#"> Another page </a>
                      </li>
                    </ul>
                  </nav>
            </div>
            <div class="col-sm p-3 min-vh-100">
                <!-- content -->
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script type="text/javascript">
    // Get all the navigation links
    const navLinks = document.querySelectorAll('.nav-link');

    // Add a click event listener to each navigation link
    navLinks.forEach(link => {
      link.addEventListener('click', function(event) {
        // Prevent the default link behavior
        event.preventDefault();

        // Remove the 'active' class from all other navigation links
        navLinks.forEach(link => link.classList.remove('active'));

        // Add the 'active' class to the clicked navigation link
        this.classList.add('active');
      });
    });
  </script>

</body>
</html>
