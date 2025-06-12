<?php
// details_services.php

// Inclure le fichier contenant les descriptions longues et titres
include 'long_descriptions.php';

// Récupérer les informations dynamiques passées via l'URL (GET parameters)
$service_title = isset($_GET['title']) ? $_GET['title'] : 'Service Inconnu';
$service_image = isset($_GET['image']) ? $_GET['image'] : 'images/default-service.jpg';
$service_short_description = isset($_GET['description']) ? $_GET['description'] : 'Aucune description disponible.';
$service_price = isset($_GET['price']) ? $_GET['price'] : '0,00 €';

// Récupérer la description longue depuis le tableau en utilisant le titre comme clé
$service_long_description_html = '<p>Description longue non disponible.</p>';
if (isset($detailed_service_content[$service_title])) {
    $service_long_description_html = $detailed_service_content[$service_title];
}

// Définir les autres informations qui sont statiques ou dérivées du HTML fourni
$service_availability = 'En stock'; // Tiré de votre HTML fourni
$service_duration = 'En fonction de la charge de travail'; // Tiré de votre HTML fourni
$service_included_features = [
    'Diagnostic complet de la console',
    'Réparation - ' . htmlspecialchars($service_title),
    'Test de fonctionnement',
    'Garantie 6 mois'
];
// La galerie d'images utilise la même image principale que celle passée en GET
$service_gallery_images = [$service_image]; 

// Ces champs n'étaient pas présents dans les $_GET de votre dernier code HTML fourni, donc je les commente si vous voulez les ajouter plus tard.
// $service_old_price = '99,99 €';
// $service_discount = '-15%';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service_title); ?> - Gamup</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="vente.css">
</head>
<body>
    <div class="top-bar">
        <span>Ouvert du lundi au samedi de 10h00 à 18h00</span>
        <span>+33 01.42.54.36.29</span>
    </div>

    <header>
        <div class="container d-flex align-items-center justify-content-between py-4">
            <a href="index.html" class="navbar-brand">
                <img src="images/logo-removebg-preview (1).png" alt="Gamup">
            </a>
            <div class="search-bar">
                <input type="search" placeholder="Rechercher un produit..." aria-label="Rechercher">
                <button type="submit"><i class="bi bi-search"></i></button>
            </div>
            <div class="nav-icons">
                <a href="#espace-client" class="nav-link"><i class="bi bi-person"></i></a>
                <a href="#contact" class="nav-link"><i class="bi bi-envelope"></i></a>
                <a href="#panier" class="icon-badge"><i class="bi bi-cart-fill"></i><span class="badge">0</span></a>
            </div>
        </div>
    </header>

    <main class="product-page">
        <div class="container">
            <nav aria-label="breadcrumb" class="mt-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="services.html">Services</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($service_title); ?></li>
                </ol>
            </nav>

            <div class="product-details mt-4">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="product-images">
                            <div class="main-image">
                                <img src="<?php echo htmlspecialchars($service_image); ?>" alt="Service Image" id="mainImage">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="product-info">
                            <h1 class="product-title"><?php echo htmlspecialchars($service_title); ?></h1>
                            <div class="product-meta">
                                <span class="availability <?php echo (strpos($service_availability, 'stock') !== false) ? 'in-stock' : 'out-of-stock'; ?>">
                                    <i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($service_availability); ?>
                                </span>
                            </div>

                            <div class="product-price">
                                <span class="current-price"><?php echo htmlspecialchars($service_price); ?></span>
                                <?php /* // Si vous voulez réactiver l'ancien prix et la réduction, il faudra les passer via GET ou les définir
                                if (!empty($service_old_price)): ?>
                                    <span class="old-price"><?php echo htmlspecialchars($service_old_price); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($service_discount)): ?>
                                    <span class="discount"><?php echo htmlspecialchars($service_discount); ?></span>
                                <?php endif; 
                                */ ?>
                            </div>

                            <div class="product-description">
                                <h2>Description du service</h2>
                                <p><?php echo htmlspecialchars($service_short_description); ?></p>
                                
                                <div class="service-features">
                                    <h3>Ce service inclut :</h3>
                                    <ul>
                                        <?php foreach ($service_included_features as $feature): ?>
                                            <li><i class="bi bi-check2"></i> <?php echo htmlspecialchars($feature); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <div class="service-duration">
                                    <i class="bi bi-clock"></i>
                                    <span>Durée estimée : <?php echo htmlspecialchars($service_duration); ?></span>
                                </div>
                            </div>

                            <div class="add-to-cart-section">
                                <div class="quantity-selector">
                                    <button class="qty-btn" onclick="decrementQty()">-</button>
                                    <input type="number" value="1" min="1" id="quantity">
                                    <button class="qty-btn" onclick="incrementQty()">+</button>
                                </div>
                                <button class="btn btn-primary btn-lg add-to-cart">
                                    <i class="bi bi-cart-plus"></i>
                                    Ajouter au panier
                                </button>
                            </div>

                            <div class="additional-info">
                                <div class="info-item">
                                    <i class="bi bi-shield-check"></i>
                                    <span>Garantie 6 mois sur la réparation</span>
                                </div>
                                <div class="info-item">
                                    <i class="bi bi-truck"></i>
                                    <span>Intervention sans rendez-vous</span>
                                </div>
                                <div class="info-item">
                                    <i class="bi bi-tools"></i>
                                    <span>Techniciens certifiés</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="long-description-full mt-5">
                <?php echo $service_long_description_html; ?>
            </section>
        </div>
    </main>

    <footer class="mt-5">
        </footer>

    <div class="cart-notification" id="cartNotification">
        <div class="notification-content">
            <i class="bi bi-check-circle-fill"></i>
            <span>Produit ajouté au panier !</span>
        </div>
        <div class="notification-actions">
            <a href="#panier" class="btn btn-sm btn-primary">Voir le panier</a>
            <button class="btn btn-sm btn-outline-secondary" onclick="closeNotification()">Continuer mes achats</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Quantity controls
        function incrementQty() {
            const input = document.getElementById('quantity');
            input.value = parseInt(input.value) + 1;
        }

        function decrementQty() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        // Image gallery
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.addEventListener('click', function() {
                // Remove active class from all thumbnails
                document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
                // Add active class to clicked thumbnail
                this.classList.add('active');
                // Update main image
                document.getElementById('mainImage').src = this.querySelector('img').src;
            });
        });

        // Cart notification
        document.querySelector('.add-to-cart').addEventListener('click', function() {
            const notification = document.getElementById('cartNotification');
            notification.classList.add('show');
            setTimeout(() => {
                notification.classList.remove('show');
            }, 5000);
        });

        function closeNotification() {
            document.getElementById('cartNotification').classList.remove('show');
        }
    </script>
</body>
</html>