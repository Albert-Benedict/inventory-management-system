<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        .col-8 {
            background-color: burlywood;
        }
        .col {
            background-color: cadetblue;
        }
        .col-3 {
            background-color: lightsalmon;
        }
    </style>
  </head>
  <body>
    <h1>Hello, world!</h1>

    <button class="btn btn-success">Success</button>
    <button class="btn btn-primary">Primary</button>
    <button class="btn btn-danger">Danger</button>
    <button class="btn btn-outline-primary">Outline</button>
    <button class="btn btn-primary btn-lg">Large</button>
    <button class="btn btn-primary btn-sm">Small</button>

    <h1 class="display-4 text-center text-primary">Belajar Bootstrap</h1>
    <p class="lead text-center">Ini paragraf dengan class <strong>lead</strong>.</p>
    <p class="fw-bold fs-3">Teks tebal dengan ukuran besar</p>
    <div class="bg-dark text-white p-3 mb-3 rounded">Kotak gelap dengan padding dan sudut membulat</div>
    <div class="border p-3 m-3 shadow-sm">Kotak dengan border, padding, margin, dan shadow kecil</div>

    <div class="container bg-light border">container: lebarnya menyesuaikan ukuran layar</div>
    <div class="container-fluid bg-light border mt-3">container-fluid: selalu selebar layar</div>

    <div class="container">
        <div class="row">
            <div class="col-8">Column 1</div>
            <div class="col">Column 2</div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="bg-primary text-white p-3">Box 1</div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="bg-success text-white p-3">Box 2</div>
            </div>
            <div class="col-12 col-md-12 col-lg-4">
                <div class="bg-danger text-white p-3">Box 3</div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <p class="mb-1 fw-bold">align-items-start (di row)</p>
        <div class="row align-items-start bg-light" style="height: 120px;">
            <div class="col">Col 1</div>
            <div class="col">Col 2</div>
            <div class="col">Col 3</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">align-items-center (di row)</p>
        <div class="row align-items-center bg-light" style="height: 120px;">
            <div class="col">Col 1</div>
            <div class="col">Col 2</div>
            <div class="col">Col 3</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">align-items-end (di row)</p>
        <div class="row align-items-end bg-light" style="height: 120px;">
            <div class="col">Col 1</div>
            <div class="col">Col 2</div>
            <div class="col">Col 3</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">align-self (di masing-masing col)</p>
        <div class="row bg-light" style="height: 120px;">
            <div class="col align-self-start">Start</div>
            <div class="col align-self-center">Center</div>
            <div class="col align-self-end">End</div>
        </div>
    </div>

    <div class="container mt-4">
        <p class="mb-1 fw-bold">justify-content-start</p>
        <div class="row justify-content-start bg-light">
            <div class="col-3">Col 1</div>
            <div class="col-3">Col 2</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">justify-content-center</p>
        <div class="row justify-content-center bg-light">
            <div class="col-3">Col 1</div>
            <div class="col-3">Col 2</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">justify-content-end</p>
        <div class="row justify-content-end bg-light">
            <div class="col-3">Col 1</div>
            <div class="col-3">Col 2</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">justify-content-around</p>
        <div class="row justify-content-around bg-light">
            <div class="col-3">Col 1</div>
            <div class="col-3">Col 2</div>
        </div>

        <p class="mb-1 mt-3 fw-bold">justify-content-between</p>
        <div class="row justify-content-between bg-light">
            <div class="col-3">Col 1</div>
            <div class="col-3">Col 2</div>
        </div>
    </div>

    <form class="p-3">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text">Some quick example text to build on the card title.</p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">My Website</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>