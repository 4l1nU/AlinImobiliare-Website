<?php
$base_url = 'http://127.0.0.1/licenta';

if (!isset($_SESSION)) {
    session_start();
}

$auth = isset($_SESSION['user']);
?>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
    
    <div class="container-fluid">
        
        <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>

        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            
            <a class="navbar-brand mt-2 mt-lg-0" href="<?= $base_url ?>">
                Alin Imobiliare
            </a>
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>">Acasă</a>
                </li>
                <?php if ($auth) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/profile">Gestionare cont</a>
                    </li>
                <?php endif; ?>
                <?php if (!$auth) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/authentication.php">Autentificare</a>
                    </li>
                <?php endif; ?>
            </ul>
            
        </div>
        

        
        <div class="d-flex align-items-center">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if ($auth) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/logout.php">Ieși din cont</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>/profile">
                            BINE AI VENIT, <?= $_SESSION['user']->first_name ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
        
    </div>
    
</nav>
