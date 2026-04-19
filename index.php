<?php 
include "inc/conn.php";
include "inc/form.php";
include "inc/select.php";
?> 



<?php include_once "parts/header.php"; ?>

    <div class="position-relative overflow-hidden p-3 p-md-5 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
    <img src="./images/immm.png" alt="" class="img-fluid">
      <h1 class="display-4 fw-normal"> Win with me </h1>
      <p class="lead fw-normal">time remaining to open registration</p>
      <h3 id="countdown"></h3>
    </div>
    <div class="product-device shadow-sm d-none d-md-block"></div>
    <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div>
    <ul class="list-group list-group-flush">
  <li class="list-group-item">   Somethin</li>
  <li class="list-group-item">   Somethin</li>
  <li class="list-group-item">  Somethin</li>
  <li class="list-group-item">   Somethin</li>
  <li class="list-group-item">  Somethin</li>
</ul>
  </div>

<div class="container-fluid">

 <div class="position-relative  text-center ">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
    <h3> Enter you data !!! </h3>
  <div class="mb-3">
    <label for="first_name" class="form-label">fisrt name</label>
    <input type="text" name="first_name" class="form-control" id="first_name" value="<?php echo $first_name; ?>" >
    <div id="emailHelp" class="form-text erorr"><?php echo $errors['first_nameerorr']; ?></div>
  </div>

  <div class="mb-3">
    <label for="last_name" class="form-label">last name</label>
    <input type="text" name="last_name" class="form-control" id="last_name" value="<?php echo $last_name; ?>" >
    <div id="emailHelp" class="form-text erorr"><?php echo $errors['last_nameerorr']; ?></div>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email address</label>
    <input type="text" name="email" class="form-control" id="email" value="<?php echo $email; ?>" >
    <div id="emailHelp" class="form-text erorr"><?php echo $errors['emailerorr']; ?></div>
  </div>


  <button type="submit" name="submit" class="btn btn-primary">Send it to me</button>
</form>
</div>
</div>




<div class="loader-container">
  <div id="loader">
    <canvas id="circularLoader" width="200" height="200"></canvas>
  </div>
</div>
  



<div id="winner-container" class="d-grid gap-2 col-6 mx-auto my-5 d-none">
<button type="button"  id="winner" class="btn btn-primary" >
  Show winner
</button>
</div>

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Lotary winner</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <?php foreach ($result as $user) : ?>
          <h1 class="display-3 text-center modal-title" id="modalLabel"><?php echo $user['first_name'] . " " . $user['last_name'] . " " ?></h5>
        <?php endforeach; ?> 
      <div class="modal-footer">  
      </div>
    </div>
  </div>
</div>

<!-- <div id="card" class="row mb-5 pb-5">

   <div class="col-md-6">
    <div class="card my-2 bg-light">
        <div class="card-body">
            <h5 class="card-title"><?php echo $user['first_name'] . " " . $user['last_name'] . " " ?></h5>
            <p class="card-text"><?php echo $user['email']; ?></p>
        </div>
    </div>
   </div> -->

<!-- </div> -->
<?php include_once "parts/footer.php"; ?>
<?php include "inc/closedb.php"; ?>