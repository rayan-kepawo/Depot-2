<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer l'historique des réservations de cet utilisateur
$sql = "SELECT r.*, d.nom AS dest_nom 
        FROM reservations r 
        JOIN destinations d ON r.destination_id = d.id 
        WHERE r.user_id = $user_id 
        ORDER BY r.created_at DESC";

$result = mysqli_query($conn, $sql);
$reservations = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $reservations[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations - UHAMBO</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        .reserve-hero {
            min-height: 100vh;
            background-image: linear-gradient(rgba(13, 27, 42, 0.8), rgba(13, 27, 42, 0.95)), url('../photo/bus_1.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 120px 20px 60px;
        }

        .dashboard-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--card-bg);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease backwards;
        }

        .dashboard-container::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: var(--accent-color);
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding-bottom: 1rem;
        }

        .dashboard-header h2 {
            color: var(--primary-color);
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .ticket-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .ticket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            border-color: rgba(255, 107, 107, 0.3);
        }

        .ticket-info {
            flex: 1;
        }

        .ticket-route {
            font-size: 1.4rem;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ticket-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            color: #6c757d;
            font-size: 0.95rem;
        }

        .ticket-details p {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ticket-details strong {
            color: var(--text-dark);
        }

        .ticket-actions {
            margin-left: 2rem;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .badge-class {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
        }

        .badge-vip {
            background: rgba(255, 179, 0, 0.1);
            color: #ffb300;
            border: 1px solid #ffb300;
        }

        .badge-classique {
            background: rgba(13, 27, 42, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(13, 27, 42, 0.2);
        }

        .btn-print {
            background: var(--accent-color);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background 0.3s ease;
            white-space: nowrap;
        }

        .btn-print:hover {
            background: #ff4757;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 0;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            color: #e9ecef;
            margin-bottom: 1rem;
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
            <i class="fa-solid fa-house"></i> Accueil
        </a>
    </nav>

    <div class="reserve-hero">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h2><i class="fa-solid fa-ticket"></i> Mes Réservations</h2>
                <div style="text-align: right; color: #6c757d;">
                    Bienvenue, <strong style="color:var(--text-dark);"><?= htmlspecialchars($_SESSION['user_prenom']) ?></strong>
                </div>
            </div>

            <?php if (count($reservations) > 0): ?>
                <?php foreach ($reservations as $res): ?>
                    <div class="ticket-card">
                        <div class="ticket-info">
                            <div class="ticket-route">
                                Yaoundé <i class="fa-solid fa-arrow-right" style="color:var(--accent-color); font-size:1rem;"></i> <?= htmlspecialchars($res['dest_nom']) ?>
                                <span class="badge-class <?= $res['classe'] === 'vip' ? 'badge-vip' : 'badge-classique' ?>">
                                    <?= $res['classe'] === 'vip' ? '<i class="fa-solid fa-star"></i> VIP' : 'Classique' ?>
                                </span>
                            </div>
                            <div class="ticket-details">
                                <p><i class="fa-regular fa-calendar" style="color: var(--primary-color);"></i> Départ: <strong><?= date('d/m/Y', strtotime($res['date_depart'])) ?></strong></p>
                                <p><i class="fa-solid fa-user-group" style="color: var(--primary-color);"></i> Passagers: <strong><?= $res['passagers'] ?></strong></p>
                                <p><i class="fa-regular fa-id-card" style="color: var(--primary-color);"></i> Passager Gérant: <strong><?= htmlspecialchars($res['nom'] . ' ' . $res['prenom']) ?></strong></p>
                                <p><i class="fa-regular fa-clock" style="color: var(--primary-color);"></i> Acheté le: <strong><?= date('d/m/y H:i', strtotime($res['created_at'])) ?></strong></p>
                            </div>
                        </div>
                        <div class="ticket-actions">
                            <a href="ticket.php?id=<?= $res['id'] ?>" target="_blank" class="btn-print">
                                <i class="fa-solid fa-print"></i> Générer Billet
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fa-solid fa-ticket-simple"></i>
                    <h3>Aucune réservation</h3>
                    <p>Vous n'avez pas encore acheté de billets de voyage.</p>
                    <a href="../index.html" class="btn-search" style="display:inline-block; margin-top:20px; text-decoration:none;">Voir les offres</a>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>
