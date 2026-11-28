<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    die("Accès Refusé. Vous devez être connecté pour voir un billet.");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Billet introuvable !");
}

$user_id = $_SESSION['user_id'];
$ticket_id = (int)$_GET['id'];

// Récupérer le billet en s'assurant qu'il appartient bien à l'utilisateur connecté
$sql = "SELECT r.*, d.nom AS dest_nom 
        FROM reservations r 
        JOIN destinations d ON r.destination_id = d.id 
        WHERE r.id = $ticket_id AND r.user_id = $user_id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Billet introuvable ou vous n'avez pas l'autorisation de le voir.");
}

$ticket = mysqli_fetch_assoc($result);

// Générer un code barre aléatoire simulant un billet unique (ex: TICKET-12345678)
$barcode_num = str_pad($ticket['id'] . rand(100, 999) . rand(10, 99), 10, '0', STR_PAD_LEFT);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billet #<?= $ticket['id'] ?> - UHAMBO</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+39+Text&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .ticket-wrapper {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            max-width: 800px;
            width: 100%;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        .ticket-main {
            padding: 2.5rem;
            flex: 2;
            border-right: 2px dashed #e9ecef;
            position: relative;
        }

        .ticket-main::after, .ticket-main::before {
            content: '';
            position: absolute;
            right: -15px;
            width: 30px;
            height: 30px;
            background: #e9ecef;
            border-radius: 50%;
        }

        .ticket-main::after {
            top: -15px;
        }

        .ticket-main::before {
            bottom: -15px;
        }

        .ticket-stub {
            padding: 2.5rem;
            flex: 1;
            background: rgba(13, 27, 42, 0.02);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .agency-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0d1b2a;
            margin-bottom: 2rem;
            display:flex; align-items:center; gap: 8px;
        }

        .agency-brand span {
            color: #ff4757;
        }

        .ticket-route {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .station h2 {
            font-size: 2.5rem;
            margin: 0;
            color: #0d1b2a;
            line-height: 1;
        }
        .station p {
            margin: 5px 0 0 0;
            color: #6c757d;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        .route-arrow {
            text-align: center;
            color: #ff4757;
            font-size: 1.5rem;
        }

        .ticket-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .info-cell h4 {
            margin: 0 0 5px 0;
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-cell p {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: #0d1b2a;
        }

        .barcode {
            font-family: 'Libre Barcode 39 Text', cursive;
            font-size: 3rem;
            line-height: 1;
            transform: rotate(-90deg);
            margin: 20px 0;
            color: #0d1b2a;
        }

        .stub-badge {
            background: #ff4757;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        
        .stub-info h4 {
            margin: 0 0 5px 0;
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: uppercase;
        }
        
        .stub-info p {
            margin: 0 0 15px 0;
            font-size: 1rem;
            font-weight: 600;
            color: #0d1b2a;
        }

        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #0d1b2a;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            border: none;
            transition: 0.3s;
        }

        .print-btn:hover {
            transform: scale(1.1);
            background: #ff4757;
        }

        @media print {
            body { background: white; padding: 0; }
            .ticket-wrapper { box-shadow: none; border: 1px solid #ccc; max-width: 100%; margin: 0 auto; }
            .print-btn { display: none; }
        }
    </style>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <button class="print-btn" onclick="window.print()" title="Imprimer le billet"><i class="fa-solid fa-print"></i></button>

    <div class="ticket-wrapper">
        <div class="ticket-main">
            <div class="agency-brand">
                <i class="fa-solid fa-earth-africa" style="color:#ff4757;"></i> UHAMBO <span>VOYAGES</span>
            </div>
            
            <div class="ticket-route">
                <div class="station">
                    <h2>YDE</h2>
                    <p>Yaoundé (Départ)</p>
                </div>
                <div class="route-arrow">
                    <i class="fa-solid fa-bus"></i>
                </div>
                <div class="station" style="text-align: right;">
                    <h2><?= strtoupper(substr($ticket['dest_nom'], 0, 3)) ?></h2>
                    <p><?= htmlspecialchars($ticket['dest_nom']) ?> (Arrivée)</p>
                </div>
            </div>

            <div class="ticket-info-grid">
                <div class="info-cell">
                    <h4>Passager</h4>
                    <p><?= htmlspecialchars($ticket['nom'] . ' ' . $ticket['prenom']) ?></p>
                </div>
                <div class="info-cell">
                    <h4>Date de Départ</h4>
                    <p><?= date('d/m/Y', strtotime($ticket['date_depart'])) ?></p>
                </div>
                <div class="info-cell">
                    <h4>N. Passagers</h4>
                    <p><?= $ticket['passagers'] ?> <?= $ticket['passagers'] > 1 ? 'Personnes' : 'Personne' ?></p>
                </div>
                <div class="info-cell">
                    <h4>Numéro de Réservation</h4>
                    <p style="color: #ff4757; font-family: monospace;">RES-<?= str_pad($ticket['id'], 6, '0', STR_PAD_LEFT) ?></p>
                </div>
            </div>
        </div>
        
        <div class="ticket-stub">
            <div class="stub-badge"><?= $ticket['classe'] === 'vip' ? 'CLASSE VIP' : 'CLASSIQUE' ?></div>
            
            <div style="margin-top:20px; width:100%; text-align:left;">
                <div class="stub-info">
                    <h4>Dest.</h4>
                    <p><?= htmlspecialchars($ticket['dest_nom']) ?></p>
                </div>
                <div class="stub-info">
                    <h4>Date</h4>
                    <p><?= date('d/m/Y', strtotime($ticket['date_depart'])) ?></p>
                </div>
                <div class="stub-info">
                    <h4>Validité</h4>
                    <p>Usage Unique</p>
                </div>
            </div>

            <div class="barcode">
                *<?= $barcode_num ?>*
            </div>
        </div>
    </div>

</body>
</html>
