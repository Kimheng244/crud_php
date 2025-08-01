<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
   <header class="container d-flex justify-content-center pt-3">
        <nav class="bg-primary p-2 rounded-pill align-items-center">
            <ul class="container d-flex justify-content-center  gap-4 p-2 m-0 ">
                <li class=" nav-link">
                    <a href="./index.php" class="text-white text-decoration-none">Register</a>
                </li>
                <li class=" nav-link">
                    <a href="./user.php" class="text-white text-decoration-none active">User</a>
                </li>
            </ul>
        </nav>
   </header>
   <main class="container pt-5">
        <table class="table table-hover table-striped align-middle text-center shadow ">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Creation Date</th>
                    <th>Action</th>
                </tr> 
            </thead>
            <tbody>
                <?php
                
                    include './db.php';
                    $query = "SELECT * FROM mytbl";
                    $res = mysqli_query($conn, $query);
                    
                    if(mysqli_num_rows($res)>0){
                        foreach($res as $row){
                            
                ?>
                    <tr class="">
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['pass'] ?></td>
                        <td><?= $row['cr_date'] ?></td>
                    </tr>
                <tr>
                    <td>
                        <article class="d-flex gap-2 justify-content-center">
                            <a href="" class="btn btn-danger "><i class="bi bi-pencil-square"></i>Edit</a>
                            <a href="" class="btn btn-warning"><i class="bi bi-trash3"></i> Delete</a>
                        </article>
                    </td>
                </tr>
                <?php
                }
            }
            else{
                ?>

                    <tr>
                        <td colspan="6">
                            <span class="text-secondary">No information found! </span>
                        </td>
                    </tr>

                <?php
            }
                
                ?>
                
            </tbody>
        </table>
   </main>
</body>
</html>