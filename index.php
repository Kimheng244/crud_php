<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
   <header class="container d-flex justify-content-center pt-3">
        <nav class="bg-primary p-2 rounded-pill align-items-center">
            <ul class="container d-flex justify-content-center  gap-4 p-2 m-0 ">
                <li class=" nav-link">
                    <a href="./index.php" class="text-white text-decoration-none active">Register</a>
                </li>
                <li class=" nav-link">
                    <a href="./user.php" class="text-white text-decoration-none">User</a>
                </li>
            </ul>
        </nav>
   </header>
   <main class="container">
        <form method="post" action="insert.php" class="container shadow col-5 p-5 mt-3">
            <div class="mb-3 text-center ">
                <h3>Register Form</h3>
                <p class="text-secondary">Register with us for making a bright.</p>
            </div>
            <?php
                session_start();
                if(isset($_POST['submitbtn'])){
            ?>
            <div class="mb-3">
                <div class="card" <?= $_SESSION['isSuccess'] ? 'bg-success' : 'bg-danger' ?>>
                    <div class="card-body text-link-light fw-fw-semibold">
                        <?= $_SESSION['msg'] ?>
                    </div>
                </div>
            </div>
            <?php  }
                unset($_SESSION['msg']);
                unset($_SESSION['isSuccess']);
            ?>
            <div class="mb-3">
                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" placeholder="name">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" placeholder="email">
            </div>
            <div class="mb-3">
                <label for="pw" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="pass" name="pass" placeholder="#########">
            </div>
            <div class="mb-3">
                <label for="cpw" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="cpass" name="cpass" placeholder="#########">
            </div>
            <button type="submit" name="submitbtn" class="btn btn-primary">Submit</button>
        </form>
            </main>
</body>
</html>