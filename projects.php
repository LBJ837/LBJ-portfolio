 <?php include 'includes/header.php'; ?>
 
 <section class="projects py-5 bg-light">
   <div class="container">
     <h2 class="text-center mb-5">ჩემი პროექტები</h2>
 
     <?php
     $projects = [
       [
         "title" => "Lux-Ventus",
         "desc" => "დინამიკური ვებგვერდი PHP ფორმების დამუშავებით.",
         "link" => "https://github.com/MariamiTut/Lux_Ventus.git"
       ],
       [
         "title" => "Online Course",
         "desc" => "ვებგვერდი შექმნილი PHP-ის გამოყენებით, დინამიკური ელემენტებითა და კონტაქტ ფორმით.",
         "link" => "https://github.com/SalomeSivsivadze12345678/Online-Course.git"
       ]
     ];
     ?>
 
     <div class="row g-5">
       <?php foreach ($projects as $p): ?>
         <div class="col-md-6 col-lg-6">
           <div class="project-card shadow-lg rounded-4 h-100 text-center">
             <h3 class="fw-bold mb-3"><?php echo $p['title']; ?></h3>
             <p class="mb-4"><?php echo $p['desc']; ?></p>
             <a href="<?php echo $p['link']; ?>" target="_blank" class="btn btn-outline-info px-4 py-2">ნახე GitHub-ზე</a>
           </div>
         </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>
 
 <?php include 'includes/footer.php'; ?>