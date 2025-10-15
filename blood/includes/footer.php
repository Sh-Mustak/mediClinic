<!-- banner bottom -->
<div class="text-center bg-red p-5">
				<h1 class="text-light font-weight-bold p-3">Become a Blood Donar</h1>

				<a style=" background-color: white;" href="sign-up.php" class="btn px-4 py-2 fw-bold text-uppercase">Registraion</a>
	</div>
<!-- //banner bottom -->

<footer class="bg-dark text-white">
  <div class="container py-xl-5 py-lg-3 p-5 ">
    <div class="row ">
      <!-- Hospital Info Section -->
      <div class="col-md-4 w3l-footer mb-4 ">
        <h2 class="mb-3">
          <a href="index.php" class="text-white font-italic font-weight-bold text-decoration-none" style="font-size: 25px;">
            <span>Mediclinic </span>
          </a>
        </h2>
        <p>
          "Your blood can be the lifeline someone desperately needs. A single donation can save up to three lives and spread hope to countless families."
        </p>
      </div>

      <!-- Address Section -->
      <div class="col-md-4 w3l-footer mb-4 ">
        <h3 class="mb-3 text-uppercase">Address</h3>
        <ul class="list-unstyled">
          <?php 
          $pagetype = "contactus";
          $sql = "SELECT * from tblcontactusinfo";
          $query = $dbh->prepare($sql);
          $query->execute();
          $results = $query->fetchAll(PDO::FETCH_OBJ);
          if ($query->rowCount() > 0) {
            foreach ($results as $result) { ?>
              <li class="mb-3 ">
                <i class="fas fa-location-arrow"></i>
                <span class="ms-2">Dhaka, Bangladesh</span>
              </li>
              <li class="mb-3">
                <i class="fas fa-phone"></i>
                <span class="ms-2">+8801616108956</span>
              </li>
              <li>
                <i class="far fa-envelope-open"></i>
                <a href="#" class="ms-2 text-white text-decoration-none">info@mediclinic.com</a>
              </li>
          <?php } } ?>
        </ul>
      </div>

      <!-- Quick Links Section -->
      <div class="col-md-4 w3l-footer">
        <h3 class="mb-3 text-uppercase ">Quick Links</h3>
        <ul class="list-unstyled">
          <li class="mb-2">
            <a href="index.php" class="text-white text-decoration-none">Home</a>
          </li>
          <li class="mb-2">
            <a href="about.php" class="text-white text-decoration-none">About Us</a>
          </li>
          <li class="mb-2">
            <a href="contact.php" class="text-white text-decoration-none">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Footer Bottom Section -->
    <div class="border-top mt-4 pt-3 text-center">
      <p class="mb-0">&copy; <?php echo date('Y'); ?> | All Rights Reserved.</p>
    </div>

  </div>

  <!-- Scroll to Top Button -->
  <a href="#" class="btn btn-danger rounded-circle position-fixed" id="scrollToTop" style="right: 20px; bottom: 20px;">
    <i class="fas fa-arrow-up text-primary"></i>
  </a>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Scroll to Top Functionality
  const scrollToTopButton = document.getElementById('scrollToTop');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
      scrollToTopButton.style.display = 'block';
    } else {
      scrollToTopButton.style.display = 'none';
    }
  });

  scrollToTopButton.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
</script>
