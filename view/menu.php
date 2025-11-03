<style>
.sidebar {
    background-color: #002147; /* bleu foncé */
    padding: 20px;
    height: 100vh;
    width: 250px;
    color: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar h4 {
    color: #ffffff;
    border-bottom: 1px solid #3c4a5a;
    padding-bottom: 15px;
    font-size: 20px;
    text-align: center;
}

.sidebar .nav-link {
    color: #d1d1d1;
    margin: 10px 0;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    display: flex;
    align-items: center;
    transition: background-color 0.3s, color 0.3s;
}

.sidebar .nav-link i {
    margin-right: 10px;
    font-size: 18px;
}

.sidebar .nav-link:hover {
    background-color: #004080;
    color: #ffffff;
}

.sidebar .nav-link.active {
    background-color: #FFD700;
    color: #002147;
    font-weight: bold;
}

.sidebar .logout {
    margin-top: 30px;
    color: #ff4d4d;
    font-weight: bold;
}

.sidebar .logout:hover {
    background-color: #661111;
    color: #ffffff;
}
</style>

<?php $pageActive = basename($_SERVER['PHP_SELF']); ?>
<div class="sidebar">
    <div>
        <h4>INTERFACE ADMIN</h4>
        <ul class="nav flex-column">
            <li>
                <a href="tableau-de-bord.php" class="nav-link <?= $pageActive === 'tableau-de-bord.php' ? 'active' : '' ?>">
                    <i class="bi bi-house-door"></i> Accueil
                </a>
            </li>
           
        </ul>
    </div>

    <a class="nav-link logout" href="logout.php">
        <i class="bi bi-box-arrow-right"></i> Déconnexion (<?= htmlspecialchars($_SESSION['nom']) ?>)
    </a>
</div>
