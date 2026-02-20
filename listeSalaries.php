

<?php

require_once('header.html');
require_once('fonctions.php');


  $lesSalaries = getLesSalaries();
  $nbSalaries = nbSalaries();
  $salaireMoyen = salaireMoyen();
  $maxSalaire = maxSalaires();
  $minSalaire = minSalaires();
  $nbSalariesParService = nbSalariesParService();


?>
<div class="container my-5">
   
  <table class="table table-hover">
      <th>id</th> 
      <th>nom</th>
      <th>prenom</th>
      <th>date-naissance</th>
      <th>date-embauche</th>
      <th>salaire</th>
      <th>service</th>
    <?php foreach ($lesSalaries as $leSalarie): ?>    
      <tr>      
        <td><?= htmlspecialchars( $leSalarie['id']); ?></td> 
        <td><?= htmlspecialchars( $leSalarie['nom']); ?></td>  
        <td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['date_naissance']); ?></td> 
        <td><?= htmlspecialchars( $leSalarie['date_embauche']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['salaire']); ?></td>
        <td><?= htmlspecialchars( $leSalarie['service']); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p> Nombre de salariés : <?= $nbSalaries ; ?></p>
  <p> Salaire moyen : <?= $salaireMoyen ; ?></p>
  <p> Max salaire : <?= $maxSalaire ; ?></p>
  <p> Min salaire : <?= $minSalaire ; ?></p>
  <p> Nombre de salariés par service : <?= $nbSalariesParService ; ?></p>
</div>

<?php
    require_once('footer.html');
?>