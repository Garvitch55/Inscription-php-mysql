<?php
require_once __DIR__ . '/../config.php';
start_page('Accueil: Inscription');
?>


<article class="d-flex bg-white text-center p-5 p-md-0 w-50 rounded-2 mx-auto">
  <!-- Un formulaire en PHP ou en JS -->
  <!--  Action correspond a l'addresse du fichier ou les donnés du formulaire iront apres validation. -->
  <form action="controller/inscription/add_inscription_ctrl.php" method="post" class="p-3 w-80 mx-auto mt-3">
    <h1 class="text-center gradient-text">Inscription</h1>
    <p class="fst-italic text-secondary">Exercice PHP - Formulaire avec PDO</p>
    <?php
    if (isset($_GET['status']) && isset($_GET['message'])) {
      $status = htmlspecialchars($_GET['status']);
      $message = htmlspecialchars($_GET['message']);
      $color = $status === 'success' ? 'green' : 'red';
      $backgroundcolor = $status === 'success' ? 'rgba(0, 128, 0, 0.6)' : 'rgba(255, 0, 0, 0.6)';
      echo "<div style='color: $color; background: $backgroundcolor; font-weight: bold; margin-bottom: 10px; padding:0.5rem; border-radius:5px;'>$message</div>";
    }
    ?>


    <!-- Le nom et prénom -->
    <div class="mb-3 d-flex w-100 text-start gap-2">
      <div class="w-100">
        <label for="lastname" class="form-label w-50">Nom<span class="text-danger ms-1">*</span></label>
        <input type="text" class="form-control" name="lastname">
      </div>
      <div class="w-100">
        <label for="firstname" class="form-label w-50">Prénom<span class="text-danger ms-1">*</span></label>
        <input type="text" class="form-control" name="firstname">
      </div>
    </div>
    <!-- L'E-mail -->
    <div class="mb-3 text-start">
      <label for="email" class="form-label">Email<span class="text-danger ms-1">*</span></label>
      <input type="email" class="form-control input1" name="email" placeholder="nom@example.com">
    </div>

    <!-- Numéro de téléphone et date de naissance  -->
    <div class="mb-3 d-flex w-100 text-start gap-2">
      <!-- numéro de téléphone -->
      <div class="mb-3 w-100">
        <label for="phone" class="form-label">Téléphone</label>
        <input type="tel" class="form-control input1" name="phone" placeholder="06 01 02 03 04">
      </div>
      <!-- La date de naissance -->
      <div class="mb-3 w-100">
        <label for="birthdate" class="form-label">Date de naissance<span class="text-danger ms-1">*</span></label>
        <input type="date" class="form-control" name="birthdate">
      </div>
    </div>

    <!-- ville -->
    <div class="mb-3 text-start">
      <label for="city" class="form-label">Ville</label>
      <input type="text" class="form-control input1" name="city" placeholder="Paris">
    </div>

    <!-- bouton s'inscrire -->
    <div class="text-center w-100">
      <input type="submit" value="S'inscrire" class="button1 btn btn-primary w-100">
    </div>

    <div class="text-center my-4">
      <a href="liste.php" class="btn gradient-text">Voir la liste des inscrits -></a>
    </div>
  </form>


</article>

</body>

</html>