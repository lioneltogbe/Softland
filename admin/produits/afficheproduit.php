<?php
    include '../index.php';
    $pdo = include '../connexion.php';
    $error = '';
ob_start();
$donnee='';
function  valider ($donnee){
    $donnee=htmlspecialchars($donnee);
    return $donnee;
}

// la requete produits et fonctionnalité
// $query='SELECT p.id AS id_produit, p.nom AS nom_produit, p.image, p.description, f.nom AS nom_fonctionnalite , p.created_at FROM produits p, fonctionnaliteproduits pf, fonctionnalites f WHERE p.id = pf.produit_id AND pf.id= f.id ';
$query = 'SELECT 
            p.id AS id_produit, 
            p.nom AS nom_produit, 
            p.image, 
            p.description, 
            f.nom AS nom_fonctionnalite, 
            p.created_at 
          FROM 
            produits p
          JOIN 
            fonctionnaliteproduits pf ON p.id = pf.produit_id
          JOIN 
            fonctionnalites f ON pf.fonctionnalite_id = f.id';

$stmt=$pdo->prepare($query);
$stmt->execute();
// Récupérer les résultats
$lignes = $stmt->fetchAll(PDO::FETCH_ASSOC);
ob_end_flush();
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Produits</h1>
<nav>
    <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.html">Produits</a></li>
    <li class="breadcrumb-item active">Liste des produits et fonctionnalités</li>
    </ol>
</nav>
</div>
   <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Liste des produits et fonctionnalités</h5>
              
                <div class="table-responsive">
                    <table class="table datatable" >
                        <thead>
                            <tr>
                                <th>id Produit</th>
                                <th>Nom Produit</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Fonctionnalité</th>
                                <th>Date</th>
    
                            </tr>
                        </thead>
                       <tbody>
                        <?php if (!empty($lignes)) : ?>
                            <?php foreach ($lignes as $ligne) : ?>
                                <tr>
                                    <td><?=$ligne['id_produit']?></td>
                                    <td><?=$ligne['nom_produit']?></td>
                                    <td> 
                                       <?=$ligne['image'] ?>  <!-- <i class="fas fa-solid fa-file-image" style="font-size: 20px;"> -->
                                   </td>
                                    <td><?=$ligne['description']?></td>
                                    <td><?=$ligne['nom_fonctionnalite']?></td>
                                    <td><?=$ligne['created_at']?></td>
                                    
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>Aucun produit enregistrer avec ses fonctionnalittés</tr>
                        </tbody>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
          </div>
        </div>
   
    </div>

   </section>
</main>
