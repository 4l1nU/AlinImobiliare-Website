<!DOCTYPE html>
<html lang="ro">

<?php
session_start();

$auth = false;

if (isset($_SESSION['user'])) {
    $auth = true;
}

require_once('./config/constants.php');
require_once('./config/db.php');
require_once('./includes/functions/transactions.php');

$tip_anunt = '';
$rezervat = '';
$sort_pret = '';
if (isset($_GET['tip_anunt'])) {
    $tip_anunt = $_GET['tip_anunt'];
}
if (isset($_GET['rezervat'])) {
    $rezervat = $_GET['rezervat'];
}
if (isset($_GET['sort'])) {
    $sort_pret = $_GET['sort'];
}


$apartments = filterAllApartments($rezervat, $tip_anunt, $sort_pret)['entries'];

?>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acasa</title>

    <?php require_once('./includes/bootstrap.css.php') ?>
    <?php require_once('./includes/jquery.php') ?>

    <style>
        
        #intro-example {
            height: 400px;
        }

        
        @media (min-width: 992px) {
            #intro-example {
                height: 600px;
            }
        }
    </style>
</head>

<body>
    <?php require_once('./templates/nav.php') ?>

    <header>
        
        <div id="intro-example" class="p-5 text-center bg-image" style="background-image: url('https://upload.wikimedia.org/wikipedia/commons/thumb/3/3a/Romania-2382_-_View_from_Hotel_%287794313314%29.jpg/1920px-Romania-2382_-_View_from_Hotel_%287794313314%29.jpg');">
            <div class="mask" style="background-color: rgba(0, 0, 0, 0.7);">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-white">
                        <h1 class="mb-3">Alin Imobiliare</h1>
                        <h5 class="mb-4">Să te uiți la imobiliare e tare!</h5>
                        <?php if (!$auth) { ?>
                            <a class="btn btn-outline-light btn-lg m-2" href="<?= BASE_URL ?>/authentication.php" role="button" rel="nofollow" target="_blank">Intră în cont</a>
                            <a class="btn btn-outline-light btn-lg m-2" href="<?= BASE_URL ?>/authentication.php" target="_blank" role="button">înregistreză-te pentru a programa o vizionare</a>
                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>
        
    </header>

    <div class="container mt-4 page-container wrap">
        <div class="s009">
            <form>
                <div class="inner-form">
                    <div class="advance-search">
                        <span class="desc">IMOBILE PE ALESE</span>
                        <div class="row">
                            <div class="input-field">
                                <div class="input-select">
                                    <select data-trigger="" name="tip_anunt">
                                        <option placeholder="" value="">Tip anunț</option>
                                        <option value="lease">Închiriere</option>
                                        <option value="sale">Vânzare</option>
                                    </select>
                                </div>
                            </div>
                            <div class="input-field">
                                <div class="input-select">
                                    <select data-trigger="" name="rezervat">
                                        <option placeholder="" value="">Rezervat</option>
                                        <option value="true">Da</option>
                                        <option value="false">Nu</option>
                                    </select>
                                </div>
                            </div>
                            <div class="input-field">
                                <div class="input-select">
                                    <select data-trigger="" name="sort">
                                        <option placeholder="" value="">Sortare preț</option>
                                        <option value="asc">Ascendent</option>
                                        <option value="desc">Descendent</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row third">
                            <div class="input-field">
                                <div class="group-btn">
                                    <button class="btn-search">CAUTĂ</button>
                                    <button class="btn-delete" id="delete">RESETEAZĂ FILTRELE</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="row pb-5">
            <?php if (empty($apartments)) { ?>
                <h5 class="card-title"> Nu exista apartamente. </h5>
            <?php } ?>

            <?php
            foreach ($apartments as $apartment) :
                $image = getApartmentGallery($apartment['id'])['entries'][0]['img'];
                if ($apartment['sale_type'] == 'lease') {
                    $sale_type = 'Inchiriere';
                }
                else {
                    $sale_type = 'Vanzare';
                }
                ?>
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
                            <img src="<?= UPLOADS . '/' . $image ?>" class="img-fluid" />
                            <a href="<?= BASE_URL ?>/view-apartment.php?id=<?= $apartment['id'] ?>">
                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.15);"></div>
                            </a>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?= $apartment['title'] ?></h5>
                            <h5 class="card-title"> Preț: <?= $apartment['price'] ?> EUR </h5>
                            <h5 class="card-title"> Tip anunț: <?= $sale_type ?> </h5>
                            <h5 class="card-title"> Rezervat: <?= $apartment['is_reserved']  ? 'Da' : 'Nu' ?> </h5>
                            <p class="card-text"><?= $apartment['description'] ?></p>
                            <a href="<?= BASE_URL ?>/view-apartment.php?id=<?= $apartment['id'] ?>" class="btn btn-primary">Accesează</a>
                            <?php if ($auth) { ?>
                                <a href="<?= BASE_URL ?>/book-viewing.php?id=<?= $apartment['id'] ?>" class="btn btn-info" style="float: right;">programează o vizionare</a>
                            <?php } else { ?>
                                <a href="<?= BASE_URL ?>/authentication.php" class="btn btn-warning" style="float: right;">înregistreză-te pentru a programa o vizionare</a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>

    <?php
    require_once('./templates/footer.php');
    require_once('./includes/jquery.php');
    require_once('./includes/bootstrap.js.php');
    ?>
    <script>
        const customSelects = document.querySelectorAll("select");
        const deleteBtn = document.getElementById('delete')
        const choices = new Choices('select',
            {
                searchEnabled: false,
                itemSelectText: '',
                removeItemButton: true,
            });
        deleteBtn.addEventListener("click", function(e)
        {
            e.preventDefault()
            const deleteAll = document.querySelectorAll('.choices__button')
            for (let i = 0; i < deleteAll.length; i++)
            {
                deleteAll[i].click();
            }
        });

    </script>
</body>

</html>