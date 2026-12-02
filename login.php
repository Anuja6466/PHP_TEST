<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){

    $email = $_POST["email"];
    $pass = $_POST["password"];
    $sql = $conn->prepare("Select name, password FROM user WHERE email=?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $sql->bind_result($name, $password);
    $sql->fetch();

        if(password_verify($pass, $password)){
            $_SESSION["name"] = $name;
            header("Location:home.php");
        }
        else{
            echo "<script> alert ('Invalid Credentials') </script>";
        }
    }

?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body style=" background: linear-gradient(-45deg, #dbeafe, #e0e7ff, #fce7f3, #cffafe);">
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center my-4">Login With Us</h3>
            <div
                class="container col-5 my-4 py-4 bordered shadow rounded"
            >
                <form method="POST">
                     <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                       
                     </div>
                     <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="text"
                            class="form-control"
                            name="password"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                      
                     </div>
                     <button
                        type="submit"
                        class="btn btn-primary"
                     >
                        Submit
                     </button>
                     
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
