<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Académie de Langues</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<!-- Lien vers le style du footer -->
<link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>
<body>
<header>
<h1>Académie de Langues</h1>
@if(session()->has('secretaire_id'))
<nav>
<a href="/dashboard">Dashboard</a>
<a href="/etudiants">Étudiants</a>
<a href="/inscriptions">Inscriptions</a>
<a href="/paiements">Paiements</a>
<a href="/besoins">Besoins</a>
<a href="/niveaux">Niveaux</a>
<a href="/deconnexion">Déconnexion</a>
</nav>
@endif
</header>
<main>@yield('content')</main>
<!-- 🌟 Nouveau footer -->
<footer>
    <style>
        footer {
    background: linear-gradient(90deg, #004aad, #007bff);
    color: white;
    text-align: center;
    padding: 20px 0;
    margin-top: 40px;
    font-family: "Poppins", sans-serif;
    font-size: 14px;
    letter-spacing: 0.5px;
    border-top: 3px solid rgba(255,255,255,0.2);
    position: relative;
    bottom: 0;
    width: 100%;
}

footer a {
    color: #ffeb3b;
    text-decoration: none;
    font-weight: 500;
}

footer a:hover {
    text-decoration: underline;
}

    </style>
    <div class="footer-links">
        <a href="/dashboard">Accueil</a> |
        <a href="/etudiants">Étudiants</a> |
        <a href="/niveaux">Formations</a> |
        <a href="/paiements">Paiements</a>
    </div>
    <p class="copyright">
        &copy; {{ date('Y') }} Académie de Langues — Tous droits réservés.
    </p>
</body>
</html>
