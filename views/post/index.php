<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <nav class="navbar fixed-top navbar-light bg-secondary">
        <div class="container-fluid">
            <a class="navbar-brand">DEV</a>
            <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                <button class="btn btn-outline-dark" type="submit">Login</button>
                <!-- <a class="btn btn-primary" href="">Create Account</a> -->

            </form>
        </div>
    </nav>
</head>

<body>

    <div class="row">
        <div class="col-sm-2">
            <!-- THE RIGHT SIDE TOP MOST SECTION  -->
            <div class="collapse" id="navbarToggleExternalContent">
                <div class="bg-dark p-4">
                    <h5 class="text-white h4">Collapsed content</h5>
                    <span class="text-muted">Toggleable via the navbar brand.</span>
                </div>
            </div>

            <nav class="navbar navbar-dark bg-light">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
           

            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">DEV Community is a community of 4,242,676 amazing developers</h5>
                    <!-- <h6 class="card-subtitle mb-2 text-muted">Card subtitle</h6> -->
                    <p class="card-text">We're a place where coders share, stay up-to-date and grow their careers.</p>
                    <a class="btn" href="">Login</a>
                    <a class="btn btn-primary" href="">Create Account</a>
                </div>
            </div>
            <!-- ADD THE LIST OF LINKS TO OTHER PAGES IN THE LEFT SIDEBAR -->

        </div>
        </nav>
        <!-- THE CENTER OF THE BODY WITH THE STORIES -->
        <div class="col-sm-8">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link active fs-5" aria-current="page" href="#">Relevant</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-5" href="#">Latest</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-5" href="#">Top</a>
                </li>
            </ul>
            <!-- <div>
                <a class="btn" href="">Relevant</a>
                <a class="btn" href="">Latest</a>
                <a class="btn" href="">Top</a>
            </div> -->

            <div class="card">
                <?php foreach ($data as $val) { ?>
                    <div class="card-header">
                        <p><?= $val['title'] ?></p>
                    </div>
                    <div class="card-body">
                        <blockquote class="blockquote mb-0">
                            <p><?= $val['content'] ?></p>
                            <footer class="blockquote-footer">Someone famous in <cite title="Source Title">Source Title</cite></footer>
                        </blockquote>
                    </div>
                <?php } ?>
            </div>

        </div>

        <!-- THE RIGHT SIDE BAR WITH THE CARDS, HERE THERE SHOULD BE;
            - DEVELOPER CENSUS BANNER SECTION/CARD
            - WHAT'S HAPPENING THIS WEEK SECTION/CARD
            - COMING UP SECTION
            - # discuss section -->

        <div class="col-sm-2">
            <!-- BEGINGING OF THE RIGHT SECTION CODE -->
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h5 class="card-title">Live Stream</h5>
                    <h6 class="card-subtitle mb-2 text-muted">#livestream</h6>
                    <ul>
                        <li>11:00AM-1:00PM ET</li>
                        <li>1:00AM-2:00PM ET</li>
                        <li>6:00PM-7:00PM ET</li>
                        <li>11:00AM-1:00PM ET</li>
                        <li>1:00AM-2:00PM ET</li>
                        <li>6:00PM-7:00PM ET</li>
                    </ul>
                    <a href="#" class="card-link">tolivestream1</a>
                    <a href="#" class="card-link">tolivestream2</a>
                </div>
            </div>

            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <p>👋 What's happening this week</p>
                    <h5 class="card-title">Coming Soon</h5>
                    <h6 class="card-subtitle mb-2 text-muted">#comingsoon</h6>
                    <ul>
                        <li>hackathon 11:00AM-1:00PM ET</li>
                        <li>1:00AM-2:00PM ET</li>
                        <li>6:00PM-7:00PM ET</li>
                        <li>11:00AM-1:00PM ET</li>
                        <li>1:00AM-2:00PM ET</li>
                        <li>6:00PM-7:00PM ET</li>
                    </ul>
                    <a href="#" class="card-link">tolivestream1</a>
                    <a href="#" class="card-link">tolivestream2</a>
                </div>
            </div>

            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <p>👋 What's happening this week</p>
                    <h5 class="card-title">#discuss</h5>
                    <h6 class="card-subtitle mb-2 text-muted">Discussion threads targeting the whole community!</h6>
                    <ul>
                        <li>hackathon 11:00AM-1:00PM ET</li>
                        <li>1:00AM-2:00PM ET</li>
                        <li>6:00PM-7:00PM ET</li>
                        <li>11:00AM-1:00PM ET</li>
                        <li>1:00AM-2:00PM ET</li>
                        <li>6:00PM-7:00PM ET</li>
                    </ul>
                    <a href="#" class="card-link">chatroom1</a>
                    <a href="#" class="card-link">chatroom2</a>
                </div>
            </div>

            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <p>👋 What's happening this week</p>
                    <h5 class="card-title">#hackathon</h5>
                    <h6 class="card-subtitle mb-2 text-muted">may the best hacker win</h6>

                    <!-- INSERT AN IMAGE HERE -->

                </div>
            </div>

            <!-- END OF THE RIGHT SIDE SECTION CODE    -->
        </div>

    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>