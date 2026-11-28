<?php
include 'config.php';
$destination = $_GET['destination'] ?? 'douala'; // douala par défaut si non spécifié
$classe = $_GET['classe'] ?? 'classique';
$date = $_GET['date'] ?? '';

$destinations_names = [
    'bangangte' => 'Bangangté',
    'douala' => 'Douala',
    'bafoussam' => 'Bafoussam',
    'dschang' => 'Dschang',
    'mbouda' => 'Mbouda'
];

$chosen_dest_name = $destinations_names[$destination] ?? ucfirst($destination);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Réservation - UHAMBO</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        .reserve-hero {
            min-height: 100vh;
            background-image: linear-gradient(rgba(13, 27, 42, 0.7), rgba(13, 27, 42, 0.9)), url('../photo/bus_1.jpg');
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
            margin-bottom: 2.5rem;
        }

        .checkout-header h2 {
            color: var(--primary-color);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .checkout-header p {
            color: #6c757d;
        }

        .dest-card {
            background: rgba(13, 27, 42, 0.03);
            border: 1px solid rgba(13, 27, 42, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dest-info h3 {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 0.2rem;
            display: flex;
            align-items: center;
        }

        .dest-info p {
            color: #6c757d;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .price-display {
            text-align: right;
        }

        .price-display span {
            display: block;
            font-size: 0.85rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .price-display strong {
            font-size: 2rem;
            color: var(--accent-color);
            font-weight: 700;
            line-height: 1;
        }

        .class-selector {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .class-option {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            transition: var(--transition);
            background: white;
            font-weight: 600;
            color: #6c757d;
        }

        .class-option:hover {
            border-color: rgba(255, 107, 107, 0.3);
            background: rgba(255, 107, 107, 0.05);
        }

        .class-option.active {
            border-color: var(--accent-color);
            background: rgba(255, 107, 107, 0.1);
            color: var(--accent-color);
        }

        .class-option i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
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

    <div class="reserve-hero">
        <div class="checkout-widget">
            <div class="checkout-header">
                <h2>Finalisez votre voyage</h2>
                <p>Confirmez les détails de votre réservation pour <strong><?= htmlspecialchars($chosen_dest_name) ?></strong></p>
            </div>

            <!-- Remplacer book.php par l'action de votre choix -->
            <form action="book.php" method="post" id="checkoutForm">
                <input type="hidden" name="depart" value="Yaoundé">
                <input type="hidden" name="destination" value="<?= htmlspecialchars($destination) ?>">
                <input type="hidden" name="classe" id="selectedClasse" value="<?= htmlspecialchars($classe) ?>">

                <div class="dest-card">
                    <div class="dest-info">
                        <h3>Yaoundé <i class="fa-solid fa-arrow-right" style="font-size:1.2rem; margin:0 15px; color:var(--accent-color);"></i> <?= htmlspecialchars($chosen_dest_name) ?></h3>
                        <p><i class="fa-solid fa-bus"></i> Trajet direct, sans correspondance</p>
                    </div>
                    <div class="price-display">
                        <span>Prix Total</span>
                        <strong id="priceAmount">-- FCFA</strong>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label style="color:var(--text-dark); margin-bottom:0.8rem; display:block; font-weight: 600;">Choix du bus</label>
                    <div class="class-selector">
                        <div class="class-option <?= $classe=='classique'?'active':'' ?>" data-class="classique">
                            <i class="fa-solid fa-star-half-stroke"></i>
                            Classique
                        </div>
                        <div class="class-option <?= $classe=='vip'?'active':'' ?>" data-class="vip">
                            <i class="fa-solid fa-star" style="color: #ffb300;"></i>
                            VIP
                        </div>
                    </div>
                </div>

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
                    Confirmer la réservation <i class="fa-solid fa-check"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Matrice des prix, calquée sur celle de la page d'accueil
            const prices = {
                classique: {
                    bangangte: 5000,
                    douala: 6000,
                    bafoussam: 6000,
                    dschang: 5000,
                    mbouda: 5000
                },
                vip: {
                    bangangte: 6500,
                    douala: 8000,
                    bafoussam: 8000,
                    dschang: 6500,
                    mbouda: 6500
                }
            };

            const currentDest = "<?= htmlspecialchars($destination) ?>";
            const currentClasseInput = document.getElementById('selectedClasse');
            const priceAmountEl = document.getElementById('priceAmount');
            const classOptions = document.querySelectorAll('.class-option');
            const passengersInput = document.getElementById('passengersInput');

            function updatePrice() {
                const classe = currentClasseInput.value;
                const passengers = parseInt(passengersInput.value) || 1;
                
                // fallback = 5000 par défaut si la destination n'est pas reconnue
                let basePrice = 5000; 
                if(prices[classe] && prices[classe][currentDest]) {
                    basePrice = prices[classe][currentDest];
                }

                const total = basePrice * passengers;
                priceAmountEl.innerHTML = total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + " <span style='font-size:1.2rem;'>FCFA</span>";
            }

            classOptions.forEach(opt => {
                opt.addEventListener('click', () => {
                    // Retirer l'état actif de tous
                    classOptions.forEach(o => o.classList.remove('active'));
                    // L'ajouter au cliqué
                    opt.classList.add('active');
                    // Mettre à jour l'input caché gérant le formulaire
                    currentClasseInput.value = opt.getAttribute('data-class');
                    // Rafraîchir le prix
                    updatePrice();
                });
            });

            // Met à jour en live quand le nombre de passagers change
            passengersInput.addEventListener('input', updatePrice);
            passengersInput.addEventListener('change', updatePrice);

            // Calculer le prix dès le chargement de la page
            updatePrice();
        });
    </script>
</body>
</html>