<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body>
    <?php
    $stock = [];
    // $produit = ['libelle' => 'produit 1 ', 'prix' => rand(1000, 10000), 'qte' => rand(0, 100), 'image' => "https://picsum.org/800/600.jpg"];
    for ($i = 0; $i < 10; $i++) {
        $stock[] = ['libelle' => "produit $i", 'prix' => rand(1000, 10000), 'qte' => rand(0, 100),
         'image' => "images/".rand(1,3).".jpg"];
        ;
    }

    // $age=20;
    // var_dump($age);
    // var_dump($stock);
// print_r($stock); // pour afficher des tableau (brut raw)
    ?>
    <div class="container">
        <div class="row">
         <?php foreach($stock as $prod){ ?>  
        <div class="col-sm-12 col-md-4 col-lg-3 mb-2">
                <section class="card" style="max-width: 320px">
                    <img src="<?=$prod['image']?>" style="height: 200px;object-fit: contain;" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4 class="card-title"><?=$prod['libelle']?></h4>
                        <p class="card-text">
                        <h3><?=$prod['prix']?>dhs</h3>
                        <h4><?=$prod['qte']?> en stock</h4>
                        </p>

                        <a target="_blank" href="<?=$prod['image']?>" class="btn btn-sm btn-primary">Go somewhere</a>
                    </div>
                </section>
            
            </div>
        <?php } ?>
        </div>
    </div>



        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

</body>

</html>