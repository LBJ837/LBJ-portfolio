 <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
   <div class="container">
     <a class="navbar-brand" href="index.php">Lasha Lobjanidze</a>
     <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
       <span class="navbar-toggler-icon"></span>
     </button>
 
     <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
       <ul class="navbar-nav">
         <li class="nav-item"><a class="nav-link" href="index.php">მთავარი</a></li>
         <li class="nav-item"><a class="nav-link" href="about.php">ჩემს შესახებ</a></li>
         <li class="nav-item"><a class="nav-link" href="projects.php">პროექტები</a></li>
         <li class="nav-item"><a class="nav-link" href="contact.php">კონტაქტი</a></li>
         <li class="nav-item"><a class="nav-link btn btn-sm btn-outline-light ms-2" href="download.php">რეზიუმე</a></li>
       </ul>
 
       <?php if ($theme === 'dark'): ?>
         <a href="?theme=light" class="btn btn-sm btn-outline-light ms-3"><i class="fa-solid fa-sun"></i></a>
       <?php else: ?>
         <a href="?theme=dark" class="btn btn-sm btn-outline-dark ms-3"><i class="fa-solid fa-moon"></i></a>
       <?php endif; ?>
     </div>
   </div>
 </nav>