<?php
include "db.php";
$result=$conn->query("select * from menu");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $dish_name=$_POST["dish_name"];
    $category=$_POST["category"];
    $food_type=$_POST["food_type"];
    $price=$_POST["price"];
    $available_date=$_POST["available_date"];
    $description=$_POST["description"];
    
    $sql=$conn->prepare("insert into menu(dish_name,category,food_type,price,available_date,description) values (?,?,?,?,?,?)");
    $sql->bind_param("sssdss",$dish_name,$category,$food_type,$price,$available_date,$description);
    if($sql->execute()){
        header("Location:home.php");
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
          
           <nav
            class="navbar navbar-expand-sm" style="background-color: #e19ac3;"
           >
            <div class="container">
                <a class="navbar-brand" href="#" style=" color: #123266;
                 font-weight: bold;font-style: italic;">Restaurant Menu Management </a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page"
                                ><h3 style=" color: #1e293b;
                           font-weight: bold; font-style: italic;">Hello  <?= $_SESSION["name"] ?> !!!</h3>
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li> 
                         
                    </ul>
                    <form class="d-flex my-2 my-lg-0 col-2 " action="insert.php">
                        <button
                            class="btn btn-outline my-4 my-sm-0"
                            type="submit"
                            style="background-color: #8fa2c1; text-decoration: underline;"
                        >
                           Menu Link
                        </button>
                    </form>
                    <form class="d-flex my-2 my-lg-0 col-4" action="logout.php">
                     <button
                            class="btn btn-outline my-2 my-sm-0"
                            type="submit"
                            style="background-color: #8fa2c1; text-decoration: underline;"
                        >
                           Logout
                        </button>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main>
          
            <div
                class="container col-5 my-5 py-5 border rounded shadow" 
            >
               <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img
                            src="https://tse1.mm.bing.net/th/id/OIP.JaXsqtUtPHL_X5e3iNjfzgHaE8?r=0&pid=Api&h=220&P=0"
                            class="w-100 d-block"
                            alt="First slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Restaurant 1</h3>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Inventore enim recusandae, necessitatibus vel voluptatibus aut quaerat corporis nisi veniam natus?</p>

                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://images.pexels.com/photos/3201921/pexels-photo-3201921.jpeg?cs=srgb&dl=pexels-quark-studio-1159039-3201921.jpg&fm=jpg"
                            class="w-100 d-block"
                            alt="Second slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Restaurant 2</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit, sequi ullam? At magnam dolor corporis natus voluptate ea placeat labore! 

                            </p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://tse3.mm.bing.net/th/id/OIP.3MEpKjAjT2jsg_JaMsx7egHaE8?r=0&pid=Api&h=220&P=0"
                            class="w-100 d-block"
                            alt="Third slide"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Restaurant 3</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsa, blanditiis.</p>
                        </div>
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
               </div>
               
            </div>
            <h3 class="text-center my-5" style=" color: #1e293b;
                font-weight: bold;font-style: oblique;">Menu Dashboard</h3>
            <div
                class="container my-5  py-4 border shadow rounded"
            >
               <div
                class="table-responsive"
               >
                <table
                    class="table table-success"
                >
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Dish Name</th>
                            <th scope="col">Category</th>
                            <th scope="col">Food Type</th>
                            <th scope="col">Price</th>
                            <th scope="col">Available Date</th>
                            <th scope="col">Description</th>
                            <th scope="col">Action</th>
                             <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody style="tr:hover{background-color: #dbeafe;}">
                        <?php while($row=$result->fetch_assoc()){?>
                        <tr class="">
                            <td><?= $row["id"] ?></td>
                            <td><?= $row["dish_name"] ?></td>
                            <td><?= $row["category"] ?></td>
                             <td><?= $row["food_type"] ?></td>
                            <td><?= $row["price"] ?></td>
                            <td><?= $row["available_date"] ?></td>
                             <td><?= $row["description"] ?></td>
        
                            <td><a
                                name=""
                                id=""
                                class="btn btn-danger"
                                href="edit.php?id=<?= $row["id"] ?>"
                                role="button"
                                >Edit</a
                            >
                            </td>
                            <td>
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?id=<?= $row["id"] ?>"
                                role="button"
                                >Delete</a
                            >
                          </td>
                        </tr>
                       <?php } ?>
                    </tbody>
                </table>
               </div>
               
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

