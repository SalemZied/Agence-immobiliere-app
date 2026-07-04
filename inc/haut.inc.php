<?php

require_once("fonction.inc.php");

// Vérifier si l'utilisateur demande la déconnexion
if (isset($_GET['action']) && $_GET['action'] === 'deconnexion') {
  // Appeler le fichier de déconnexion
  require_once 'logout.php';
  exit;
}
?>


<?php
if (internauteEstConnecte()) // membre et admin
{
  echo '<li class="rd-nav-item active"><a class="rd-nav-link" href="' . RACINE_SITE . 'home.php">Home</a></li>';
  echo '<li class="rd-nav-item"><a class="rd-nav-link" href="' . RACINE_SITE . '#about">About</a></li>';
  echo '<li class="rd-nav-item dropdown">
                        <a class="rd-nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Services
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                          <a class="dropdown-item" href="' . RACINE_SITE_membre . 'prop_annonce.php">voir annonces</a>
                          <a class="dropdown-item" href="' . RACINE_SITE_membre . 'annonce.php">crée annonces</a>
                          <div class="dropdown-divider"></div>
                          <a class="dropdown-item" href="' . RACINE_SITE_membre . 'prop-details.php">mes annonces</a>
                        </div></li>';
  echo '<li class="rd-nav-item"><a class="rd-nav-link" href="' . RACINE_SITE_membre . 'contact.php">contact</a></li>';
  echo '<li class="rd-nav-item">
                        <div class="container">
                          <a class="rd-nav-link" href="' . RACINE_SITE . 'logout.php">
                          <i class="bi bi-box-arrow-left fa-lg"></i>
                            se déconnecter</a>
                      </li>';
} else // visiteur
{
  echo '<li class="rd-nav-item active"><a class="rd-nav-link" href="' . RACINE_SITE . 'home.php">Home</a></li>';
  echo '<li class="rd-nav-item"><a class="rd-nav-link" href="' . RACINE_SITE . '#about">About</a></li>';

  echo '<li class="rd-nav-item"><a class="rd-nav-link" href="' . RACINE_SITE . '#portfolio">Portfolio</a></li>';
  echo '<li class="rd-nav-item"><a class="rd-nav-link" href="' . RACINE_SITE . '#contacts">Contacts</a></li>';
  echo '<li class="rd-nav-item">
                        <div class="container">
                          <a class="rd-nav-link" href="' . RACINE_SITE . 'login.php">
                            <i class="bi bi-person fa-lg"></i>
                            Se connecter</a>
                      </li>';
}
?>
</ul>
</div>
</div>
</div>
</div>
</nav>
</div>
</header>