<?php

//stock

//tableau vide 
$stock = [];

for ($i = 0; $i < 100; $i++) {
  $stock[] = ['libelle' => 'produit ' . $i, 'prix' => rand(1000, 10000), 'qte' => rand(0, 20), 'image' => "images/" . rand(1, 3) . '.jpg'];
}
// print_r($stock);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body>

  <div class="container">
    <div class="row">

<?php foreach($stock as $produit){?>
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <img style="height: 150px; object-fit: contain;" src="<?=$produit['image']?>" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title"><?=$produit['libelle']?></h5>
            <p class="card-text">
              <?=$produit['prix']?>DHS <br>
              <?=$produit['qte']?> en stock <br>
            </p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
          </div>
        </div>

      </div>
<?php }?>
    </div>


  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
    crossorigin="anonymous"></script>
</body>

</html>