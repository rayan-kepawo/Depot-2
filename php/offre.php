<?php
session_start();
$destination = $_GET['destination'] ?? 'douala'; 
$classe = $_GET['classe'] ?? 'vip';
$date = $_GET['date'] ?? '';

// Configuration des offres spéciales
$offres = [
    'douala' => [
        'vip' => ['nom' => 'Yaoundé - Douala (VIP)', 'prix_normal' => 10000, 'prix_offre' => 8000, 'desc' => 'Voyagez avec le maximum de confort : wifi à bord, sièges inclinables, collations.'],
    ],
    'bafoussam' => [
        'classique' => ['nom' => 'Yaoundé - Bafoussam (Aller-Retour)', 'prix_normal' => 12000, 'prix_offre' => 11000, 'desc' => 'Réservez votre aller-retour en classe classique et économisez sur votre trajet.'],
    ],
    'dschang' => [
        'classique' => ['nom' => 'Yaoundé - Dschang (Étudiant)', 'prix_normal' => 5000, 'prix_offre' => 4500, 'desc' => 'Tarif préférentiel pour les étudiants sur présentation de la carte étudiante valide.'],
    ]
];

// Fallback si l'offre n'existe pas précisément
$offre_details = $offres[$destination][$classe] ?? [
    'nom' => 'Offre Spéciale - ' . ucfirst($destination),
    'prix_normal' => 8000,
    'prix_offre' => 6000,
    'desc' => 'Profitez de notre réduction exceptionnelle sur cette destination.'
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profiter de l'offre - UHAMBO</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        .offre-hero {
            min-height: 100vh;
            background-image: linear-gradient(rgba(13, 27, 42, 0.8), rgba(13, 27, 42, 0.95)), url('../photo/offer_bg.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px;
        }
        
        .checkout-widget {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 3rem;
            max-width: 650px;
            width: 100%;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease backwards;
        }

        .checkout-widget::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: var(--accent-color);
        }

        .checkout-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .checkout-header h2 {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .checkout-header p {
            color: #6c757d;
        }

        .offer-highlight {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .offer-highlight::after {
            content: '\f02b'; /* tag icon */
            font-family: 'FontAwesome';
            position: absolute;
            right: -20px;
            bottom: -30px;
            font-size: 8rem;
            opacity: 0.1;
            transform: rotate(-15deg);
        }

        .offer-badge {
            display: inline-block;
            background: var(--accent-color);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 107, 107, 0.4);
        }

        .offer-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .offer-desc {
            font-size: 0.95rem;
            opacity: 0.8;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .price-compare {
            display: flex;
            align-items: flex-end;
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .price-compare .old {
            text-decoration: line-through;
            opacity: 0.6;
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }

        .price-compare .new {
            font-size: 2.2rem;
            color: var(--accent-color);
            font-weight: 700;
            line-height: 1;
        }

        .form-section-title {
            font-size: 1.1rem;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f1f3f5;
        }
        
        /* Modern form overrides for this card */
        .checkout-widget .input-with-icon {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .checkout-widget .input-with-icon input {
            color: var(--text-dark);
        }
        
        .navbar.transparent {
            background-color: transparent !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body>

    <!-- Navbar simplifiée -->
    <nav class="navbar transparent" style="position: absolute; width: 100%; z-index: 10;">
        <a href="../index.html" class="logo" style="text-decoration:none; color: white;">
            <i class="fa-solid fa-earth-africa"></i> UHAMBO <span style="color: var(--accent-color);">VOYAGES</span>
        </a>
        <a href="../index.html" class="btn-login" style="text-decoration:none;">
            <i class="fa-solid fa-arrow-left"></i> Annuler
        </a>
    </nav>

    <div class="offre-hero">
        <div class="checkout-widget">
            <div class="checkout-header">
                <h2>Offre exclusive</h2>
                <p>Réservez dès maintenant pour profiter de cette tarification spéciale</p>
            </div>

            <div class="offer-highlight">
                <div class="offer-badge"><i class="fa-solid fa-fire"></i> Offre appliquée</div>
                <div class="offer-title"><?= htmlspecialchars($offre_details['nom']) ?></div>
                <div class="offer-desc"><?= htmlspecialchars($offre_details['desc']) ?></div>
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); font-size: 0.9rem;">
                    <i class="fa-solid fa-location-dot"></i> Destination : <?= ucfirst(htmlspecialchars($destination)) ?> <br>
                    <i class="fa-solid fa-star"></i> Classe : <?= ucfirst(htmlspecialchars($classe)) ?>
                </div>
                
                <div class="price-compare">
                    <div class="new" id="priceAmount"><?= number_format($offre_details['prix_offre'], 0, ',', ' ') ?> FCFA</div>
                    <div class="old" id="priceNormal"><?= number_format($offre_details['prix_normal'], 0, ',', ' ') ?> FCFA</div>
                </div>
            </div>

            <!-- Formulaire pointant vers book.php -->
            <form action="book.php" method="post" id="checkoutForm">
                <input type="hidden" name="depart" value="Yaoundé">
                <input type="hidden" name="destination" value="<?= htmlspecialchars($destination) ?>">
                <input type="hidden" name="classe" value="<?= htmlspecialchars($classe) ?>">

                <h3 class="form-section-title">Finaliser la réservation</h3>
                
                <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group" style="flex: 1;">
                        <label style="color:var(--text-dark); font-weight: 600;">Nom</label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" name="nom" placeholder="Saisissez votre nom" value="<?= isset($_SESSION['user_nom']) ? htmlspecialchars($_SESSION['user_nom']) : '' ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label style="color:var(--text-dark); font-weight: 600;">Prénom</label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" name="prenom" placeholder="Saisissez votre prénom" value="<?= isset($_SESSION['user_prenom']) ? htmlspecialchars($_SESSION['user_prenom']) : '' ?>" required>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group" style="flex: 2;">
                        <label style="color:var(--text-dark); font-weight: 600;">Date de départ</label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-calendar"></i>
                            <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label style="color:var(--text-dark); font-weight: 600;">Passagers</label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-user-group"></i>
                            <input type="number" min="1" max="10" value="1" name="passagers" id="passengersInput" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-search" style="width: 100%; border-radius: 50px;">
                    Valider mon offre <i class="fa-solid fa-tag" style="margin-left:5px;"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const baseOffre = <?= $offre_details['prix_offre'] ?>;
            const baseNormal = <?= $offre_details['prix_normal'] ?>;
            
            const priceAmountEl = document.getElementById('priceAmount');
            const priceNormalEl = document.getElementById('priceNormal');
            const passengersInput = document.getElementById('passengersInput');

            function updatePrice() {
                const passengers = parseInt(passengersInput.value) || 1;
                
                const totalOffre = baseOffre * passengers;
                const totalNormal = baseNormal * passengers;
                
                priceAmountEl.innerHTML = totalOffre.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + " FCFA";
                priceNormalEl.innerHTML = totalNormal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + " FCFA";
            }

            // Met à jour en live quand le nombre de passagers change
            passengersInput.addEventListener('input', updatePrice);
            passengersInput.addEventListener('change', updatePrice);
        });
    </script>
</body>
</html>
