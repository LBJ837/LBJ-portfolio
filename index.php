 <?php include 'includes/header.php'; ?>
 
 <section id="hero" class="d-flex align-items-center text-center" style="height:100vh;">
   <div class="container">
     <img src="assets/img/b8ed6156-ea5b-4381-865f-e6653b2473de.jpg" class="rounded-circle mb-3" width="450" alt="Lasha">
     <h1>Lasha Lobjanidze</h1>
     <p class="lead">Junior Python Backend Developer</p>
     <a href="projects.php" class="btn btn-outline-light mt-3">ჩემი ნამუშევრები</a>
   </div>
 </section>
 
 <section id="about" class="py-5">
   <div class="container">
     <h2 class="text-center mb-5">ჩემს შესახებ</h2>
     <div class="row align-items-center">
       <div class="col-md-5 text-center">
         <img src="assets/img/e6c40bd8-b47d-4337-a157-6f57c1041a32.jpg" class="rounded-circle mb-3" width="200" alt="Lasha">
       </div>
       <div class="col-md-7">
         <p>მე ვარ ლაშა ლობჯანიძე, Junior Python Backend Developer. ვსწავლობ Neo University-ში და მიზნად ვისახავ პროფესიონალურ განვითარებას ბექენდ დეველოპმენტში.</p>
       </div>
     </div>
   </div>
 </section>
 
 <section id="projects" class="py-5 bg-light">
   <div class="container">
     <h2 class="text-center mb-5">ჩემი პროექტები</h2>
     <div class="row g-4">
       <?php
       $projects = [
           ["title"=>"Lux-Ventus","desc"=>"დინამიური ვებგვერდი, შექმნილი PHP-ით","link"=>"https://github.com/Ana-Narimanidze/Lux-Ventus.git"],
           ["title"=>"Online-Course","desc"=>"სასწავლო ვებპლატფორმა PHP-ის გამოყენებით","link"=>"https://github.com/SalomeSivsivadze12345678/Online-Course.git"]
       ];
       foreach($projects as $p): ?>
       <div class="col-md-6 col-lg-4">
         <div class="card h-100 shadow-sm">
           <div class="card-body">
             <h5 class="card-title"><?php echo $p['title']; ?></h5>
             <p class="card-text"><?php echo $p['desc']; ?></p>
             <a href="<?php echo $p['link']; ?>" class="btn btn-primary" target="_blank">ნახვა GitHub-ზე</a>
           </div>
         </div>
       </div>
       <?php endforeach; ?>
     </div>
   </div>
 </section>
 
 <section id="contact" class="py-5 bg-light">
   <div class="container">
     <h2 class="text-center mb-5">დამიკავშირდი</h2>
     <div class="row justify-content-center">
       <div class="col-md-8">
         <form method="POST" action="contact.php">
           <div class="mb-3"><input type="text" name="name" class="form-control" placeholder="შენი სახელი" required></div>
           <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="ელფოსტა" required></div>
           <div class="mb-3"><textarea name="message" class="form-control" rows="5" placeholder="შეტყობინება..." required></textarea></div>
           <button type="submit" class="btn btn-primary w-100">გაგზავნა</button>
         </form>
       </div>
     </div>
   </div>
 </section>
 
 <?php include 'includes/footer.php'; ?>