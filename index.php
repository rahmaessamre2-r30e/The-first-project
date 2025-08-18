<?php
include './inc/conn.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';




?>


<?php include_once './parts/header.php'; ?>

<div class="position-relative text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
      <h1 class="display-4 fw-normal">أشطر شطورة 🎀🎀
</h1>
      <p class="lead fw-normal">باقي على التخرج سنة واحدة</p>
      <h3 id="countdown"></h3>
      <p class="lead fw-normal">للنجاة أنظر الزر التالي</p>
      <a class="btn btn-outline-secondary" href="#">أعصر على نفسك لمونة وأتحمل</a>
   
       <ul class="list-group list-group-flush">
  <li class="list-group-item">Hebrew</li>
  <li class="list-group-item">English</li>
  <li class="list-group-item">Dutch</li>
  <li class="list-group-item">Marketing</li>
  <li class="list-group-item">Video Editing</li>
  <li class="list-group-item">Programming</li>
  <li class="list-group-item">Cyber Security</li>
</ul>

<div class="container">
  <form class="mt-5" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
    <h3>خش برجلك اليمين</h3>
  <div class="mb-3">
    <label for="FirstName" class="form-label">First Name</label>
    <input type="text" name="FirstName" id="FirstName" class="form-control" required>
    <div class="form-text error"><?php echo $errors['FirstNameError'];?></div>
  </div>

   <div class="mb-3">
    <label for="LastName" class="form-label">Last Name</label>
    <input type="text" name="LastName" id="LastName" class="form-control" required>
    <div class="form-text error"><?php echo $errors['LastNameError'];?></div>
  </div>

   <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="text" name="email" id="email" class="form-control" required>
    <div class="form-text error"><?php echo $errors['emailError'];?></div>
  </div>

  <div class="mb-3">
  <label for="field" class="form-label">Field</label>
  <select name="field" id="field" class="form-control" required>
    <option value="">--  Select The Field --</option>
    <option value="Hebrew">Hebrew</option>
    <option value="English">English</option>
    <option value="Dutch">Dutch</option>
    <option value="Marketing">Marketing</option>
    <option value="Video Editing">Video Editing</option>
    <option value="Programming">Programming</option>
    <option value="Cyber Security">Cyber Security</option>
  </select>
  <div class="form-text error"><?php echo $errors['fieldError'] ?? ''; ?></div>
</div>

 
 
  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</form>
 </div>
  </div>

<div class="loader-con">
  
 <div id="loader" class="d-flex justify-content-center my-5">
	<canvas id="circularLoader" width="200" height="200"></canvas>
 </div>
</div>

<!-- Button trigger modal -->
 <div class="d-grid gap-2 col-6 mx-auto my-5">
<button id="winner" type="button" class="btn btn-primary">
 Who Passed His Dream
</button>
</div>

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
             <h1 class="modal-title fs-5" id="modalLabel">The Winner In His Life</h1>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <?php foreach ($people as $person) : ?>
      <h1 class="display-1 text-center modal-title fs-5" id="modalLabel"><?php echo htmlspecialchars($person['FirstName'] . ' ' . $person['LastName']); ?></h1>
       <?php endforeach; ?>
      </div>
      
    </div>
  </div>
</div>


    <div id="cards" class="row mb-5 pb-5">

  
    <div class="col-sm-6">
      <div class="card my-1 bg-light">
        <div class="card-body">
          <h5 class="card-title">
            
          </h5>
          <p class="card-text">
            <?php echo htmlspecialchars($person['Email']); ?>
          </p>
          <p class="card-text">
            <strong>Field:</strong> <?php echo htmlspecialchars($person['Field']); ?>
          </p>
        </div>
      </div>
    </div>
  
</div>



<!------
<?php    foreach($people as $person): ?>
<h1><?php echo htmlspecialchars($person['FirstName'] . ' ' . $person['LastName']); ?>
<br>
<?php echo htmlspecialchars($person['Email']); ?></h1>
<?php endforeach; ?>
  ---->  
<?php include_once './parts/footer.php'; ?>

