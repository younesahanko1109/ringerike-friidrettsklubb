<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /Backend/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="no">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
    }

    .sidebar {
        height: 100vh;
        width: 250px;
        position: fixed;
        background-color: #2c3e50;
        color: white;
        padding: 20px;
    }

    .sidebar h4 {
        margin-bottom: 20px;
        font-weight: bold;
    }

    .sidebar a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 10px 0;
        transition: 0.3s;
    }

    .sidebar a:hover {
        color: #1abc9c;
        text-decoration: underline;
    }

    .content {
        margin-left: 270px;
        padding: 30px;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .dashboard-header h2 {
        font-weight: bold;
    }

    .card-tile {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        text-align: center;
        transition: 0.3s;
        height: 100%;
    }

    .card-tile:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transform: translateY(-3px);
    }

    .card-tile i {
        font-size: 30px;
        color: #1abc9c;
        margin-bottom: 10px;
    }

    .logout-link {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        background-color: #c0392b;
        color: white;
        text-align: center;
        padding: 10px 15px;
        border-radius: 5px;
        font-weight: bold;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .logout-link:hover {
        background-color: #e74c3c;
        text-decoration: none;
        color: white;
    }



    @media (max-width: 768px) {
        .sidebar {
            display: none;
        }

        .content {
            margin-left: 0;
        }
    }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4>Adminpanel</h4>
        <a href="add_members.php"><i class="fas fa-user-plus me-2"></i>Legg til Medlem</a>
        <a href="manage_medlem_soknad.php"><i class="fas fa-user-shield me-2"></i>Se forespørsler for medlemskap</a>
        <a href="add_arrangement.php"><i class="fas fa-user-shield me-2"></i>Legg til arrangementer</a>
        <a href="add_member_arrangement.php" class="fas fa-newspaper me-2">Administrer medlemmer i arrangementer</a>
        <a href="add_friidrett_result.php"><i class="fas fa-running me-2"></i>Legg til friidrett Resultat</a>
        <a href="add_bootcamp_result.php"><i class="fas fa-dumbbell me-2"></i>Legg til Bootcamp Resultat</a>
        <a href="add_payment.php"><i class="fas fa-credit-card me-2"></i>Legg til Betaling</a>
        <a href="add_trener.php"><i class="fas fa-user-tie me-2"></i>Legg til Trener</a>
        <a href="Nyheter/add_nyheter.php"><i class="fas fa-newspaper me-2"></i>Legg til Nyhet</a>
        <a href="add_admin.php"><i class="fas fa-user-shield me-2"></i>Legg til Admin</a>
        <a href="manage_nyheter.php" class="fas fa-newspaper me-2">Administrer Nyheter</a>

        <a href="../logout.php" class="btn btn-danger logout-button"><i class="fas fa-sign-out-alt me-2"></i>Logg ut</a>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="dashboard-header">
            <h2>Velkommen til Admin-panelet</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="manage_members.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-plus"></i>
                        <h5>Administrer Medlem</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_medlem_soknad.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-calendar-check"></i>
                        <h5>Se forespørsler for medlemskap</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_arrangement.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-running"></i>
                        <h5>Administrer arrangementer</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_member_arrangement.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-running"></i>
                        <h5>Administrer medlemmer i arrangementer</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_friidrett_result.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-running"></i>
                        <h5>Administrer Friidrett Resultat</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_bootcamp_result.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-dumbbell"></i>
                        <h5>Administrer Bootcamp Resultat</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_payment.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-credit-card"></i>
                        <h5>Administrer Betaling</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_trener.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-tie"></i>
                        <h5>Administrer Trener</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_treningsgrupper_oversikt.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-tie"></i>
                        <h5>Se Alle Grupper og Deltakere</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="manage_admin.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-shield"></i>
                        <h5>Adminstrer Admin</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="manage_treningsgrupper.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-user-shield"></i>
                        <h5>Adminstrer Treningsgruppe</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="Nyheter/manage_nyheter.php" class="text-decoration-none text-dark">
                    <div class="card-tile">
                        <i class="fas fa-newspaper"></i>
                        <h5>Administrer Nyhet</h5>
                    </div>
                </a>
            </div>


        </div>
    </div>








</body>

</html>