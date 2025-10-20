<?php include 'includes/header.php'; ?>

<section class="py-5" id="about">
  <div class="container">
    <h2 class="text-center mb-5">ინფორმაცია ჩემს შესახებ</h2>

    <div class="row align-items-center">
      <div class="col-md-5 text-center mb-4 mb-md-0">
        <div class="position-relative d-inline-block">
          <img src="assets/img/e6c40bd8-b47d-4337-a157-6f57c1041a32.jpg" class="rounded-circle shadow-lg img-fluid about-photo" width="300" alt="Lasha Lobjanidze">
          <span class="position-absolute top-100 start-50 translate-middle badge bg-primary text-light py-2 px-3 shadow">Junior Developer</span>
        </div>
      </div>
      <div class="col-md-7">
        <h3 class="fw-bold mb-3">გამარჯობა, მე ვარ ლაშა ლობჯანიძე 👋</h3>
        <p class="lead">მე ვსწავლობ <strong>Neo University</strong>-ში და მაინტერესებს <strong>Backend Development</strong>, განსაკუთრებით <span class="text-primary">Python</span> და <span class="text-primary">PHP</span> ენები.</p>
        <p>ჩემი მიზანია შევქმნა სტაბილური, ეფექტური და მარტივად გასაზრდელი ვებ-სერვისები. ვაფასებ წესრიგს კოდში, სტრუქტურას და გუნდურ თანამშრომლობას.  
        ყოველთვის ვცდილობ ვისწავლო ახალი ტექნოლოგიები — რადგან სიჩქარე და ცოდნა თანამედროვე დეველოპერის მთავარი იარაღია.</p>
        <a href="projects.php" class="btn btn-outline-primary mt-3">ნახე ჩემი პროექტები</a>
      </div>
    </div>
  </div>
</section>

<style>
.about-photo {
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.about-photo:hover {
  transform: scale(1.07);
  box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}
</style>

<?php include 'includes/footer.php'; ?>