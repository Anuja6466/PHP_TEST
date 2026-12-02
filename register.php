<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $pass=password_hash($_POST["password"],PASSWORD_DEFAULT);
    $mobile_number=$_POST["mobile_number"];
    $dob=$_POST["dob"];
    $food_preference=$_POST["food_preference"];
    $city=$_POST["city"];
    $address=$_POST["address"];

    $sql=$conn->prepare("insert into user(name,email,password,mobile_number,dob,food_preference,city,address) values(?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssissss",$name,$email,$pass,$mobile_number,$dob,$food_preference,$city,$address);
    if($sql->execute()){
        header("Location:login.php");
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
            <h3 class="text-center my-4">Register With Us</h3>
            <div
                class="container col-5 my-4 py-4 bordered shadow rounded"
            >
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                      
                    </div>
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
                    <div class="mb-3">
                        <label for="" class="form-label">Mobile Number</label>
                        <input
                            type="text"
                            class="form-control"
                            name="mobile_number"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />

                    </div>
                   <div class="mb-3">
                    <label for="" class="form-label">Date Of Birth</label>
                    <input
                        type="date"
                        class="form-control"
                        name="dob"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                   </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Food Preference</label>
                        <select
                            class="form-select form-select-lg"
                            name="food_preference"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Vegetarian">Vegetarian</option>
                            <option value="Non-vegetarian">Non-Vegetarian</option>
                      
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <select
                            class="form-select form-select-lg"
                            name="city"
                            id=""
                        >
                            <option selected>Select one</option>
                            <option value="Mumbai">Mumbai</option>
                            <option value="Pune">Pune</option>
                            <option value="Nashik">Nashik</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <input
                            type="text"
                            class="form-control"
                            name="address"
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
