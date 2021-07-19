<?php
if ($_SESSION['LIBELLE_ROLE'] != "Admin") {
    redirect('autorisation');
  }