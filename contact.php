 <?php include 'includes/header.php'; ?>

<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">დამიკავშირდი</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-lg p-4 border-0 rounded-4">
          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label fw-semibold">სახელი</label>
              <input type="text" name="name" class="form-control" placeholder="შენი სახელი" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">ელფოსტა</label>
              <input type="email" name="email" class="form-control" placeholder="შენი ელფოსტა" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">შეტყობინება</label>
              <textarea name="message" class="form-control" rows="5" placeholder="შენი ტექსტი აქ..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">გაგზავნა</button>
          </form>

          <?php
          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
              $name = htmlspecialchars($_POST['name']);
              $email = htmlspecialchars($_POST['email']);
              $message = htmlspecialchars($_POST['message']);

              echo "<div class='alert alert-success mt-4 text-center'>მადლობა, {$name}! შენი შეტყობინება მიღებულია ✅</div>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>