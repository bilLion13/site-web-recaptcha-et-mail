<?php
/**
 * Page Personnel
 * 
 * Page accessible uniquement aux utilisateurs connectés
 * Affiche les informations de l'utilisateur connecté et du contenu personnel
 * Contient des biographies de légendes camerounaises dans le sport
 */

require_once __DIR__ . "/authentification.php";

// Exiger que l'utilisateur soit authentifié pour accéder à cette page
$user = require_auth();

require 'header-travail-carl.php';
?>

<link href="style.css" rel="stylesheet">

<div class="user-info-box">
    <strong>Connecté :</strong> <?= htmlspecialchars($user['login']) ?> |
    <strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?> |
    <strong>Courriel :</strong> <?= htmlspecialchars($user['courriel']) ?> |
    <strong>Rôle :</strong> <?= htmlspecialchars($user['role']) ?> |
    <strong>Date naissance :</strong> <?= htmlspecialchars($user['date_naissance']) ?> |
    <strong>Connexions :</strong> <?= (int)$user['nb_connexions'] ?>
</div>

<div class="personnel-container">
    <h1>Page Personnel</h1>  
       
    <p>Les legendes Camerounaises dans le sport </p>
    
    <div class="legend-card">
        <img src="images/etoo.jpg" alt="Samuel Eto'o">
        <div class="legend-content">
            <p>Samuel Eto'o Fils, né le 10 mars 1981 à Douala, est un footballeur international camerounais évoluant au poste d'attaquant. Il est considéré comme l'un des meilleurs joueurs africains de tous les temps et a remporté de nombreux titres au cours de sa carrière, notamment la Ligue des champions de l'UEFA à quatre reprises.</p>
            <p>Eto'o a commencé sa carrière professionnelle au Real Madrid, mais c'est à l'RCD Majorque qu'il a vraiment émergé, devenant l'un des meilleurs buteurs de la Liga. Il a ensuite rejoint le FC Barcelone, où il a connu une période de succès incroyable, remportant deux titres de champion d'Espagne et deux Ligues des champions de l'UEFA. Après son passage à Barcelone, Eto'o a joué pour plusieurs clubs à travers le monde, notamment l'Inter Milan, Chelsea, Everton et Antalyaspor.</p>
            <p>En équipe nationale, Samuel Eto'o a été un pilier de l'équipe du Cameroun, remportant la Coupe d'Afrique des Nations à deux reprises et participant à trois Coupes du Monde de la FIFA. Il est le meilleur buteur de l'histoire de l'équipe nationale camerounaise.</p>
            <p>En dehors du football, Eto'o est également connu pour son engagement philanthropique, notamment à travers sa fondation qui soutient des projets éducatifs et de santé pour les enfants défavorisés en Afrique.</p>
            <p>En résumé, Samuel Eto'o est une légende du football camerounais et africain, reconnu pour ses exploits sur le terrain et son impact positif en dehors du sport.</p>
        </div>
    </div>

    <div class="legend-card">
        <img src="images/pascal.jpg" alt="Pascal Siakam">
        <div class="legend-content">
            <p>Pascal Siakam, né le 2 avril 1994 à Douala, est un joueur de basket-ball professionnel camerounais évoluant au poste d'ailier fort. Il est actuellement membre de l'équipe des Toronto Raptors en NBA. Siakam est connu pour sa polyvalence, son énergie sur le terrain et sa capacité à marquer des points.</p>
            <p>Siakam a commencé sa carrière universitaire aux États-Unis, jouant pour l'université de New Mexico State. Après une saison impressionnante, il a été repêché par les Toronto Raptors lors de la draft NBA 2016. Depuis son arrivée en NBA, Siakam a rapidement progressé pour devenir un joueur clé de l'équipe. Il a été nommé Most Improved Player de la NBA en 2019 après une saison exceptionnelle où il a aidé les Raptors à remporter leur premier championnat NBA.</p>
            <p>En équipe nationale, Pascal Siakam représente le Cameroun et a participé à plusieurs compétitions internationales, notamment la Coupe d'Afrique des Nations de basket-ball. Il est considéré comme l'un des meilleurs joueurs africains de sa génération et continue de faire des contributions significatives à son équipe nationale.</p>
            <p>En résumé, Pascal Siakam est une figure importante du sport camerounais, reconnu pour ses performances exceptionnelles en NBA et son engagement envers l'équipe nationale du Cameroun.</p>
        </div>
    </div>

    <div class="legend-card">
        <img src="images/ngannou.jpg" alt="Francis Ngannou">
        <div class="legend-content">
            <p>Francis Ngannou, né le 5 septembre 1986 à Batié, est un combattant de MMA (arts martiaux mixtes) camerounais. Il est connu pour sa puissance de frappe exceptionnelle et son parcours inspirant, passant d'une enfance difficile au Cameroun à devenir l'un des meilleurs combattants de MMA au monde.</p>
            <p>Ngannou a commencé sa carrière de combattant en France, où il a démarré dans des clubs de boxe avant de se tourner vers le MMA. Il a rapidement fait sensation grâce à sa force physique impressionnante et à ses performances spectaculaires dans l'octogone. En 2018, il a rejoint l'Ultimate Fighting Championship (UFC), la plus grande organisation de MMA au monde, où il a continué à impressionner les fans avec ses victoires par KO (knockout).</p>
            <p>En 2021, Francis Ngannou a remporté le titre de champion poids lourd de l'UFC, devenant ainsi le premier combattant camerounais à décrocher un titre mondial dans ce sport. Son parcours inspirant, de la pauvreté à la gloire, a fait de lui une figure emblématique du sport africain et un modèle pour de nombreux jeunes à travers le continent.</p>
            <p>En résumé, Francis Ngannou est une légende du MMA camerounais, reconnu pour sa puissance de frappe et son parcours inspirant, symbolisant la résilience et la détermination dans le monde du sport.</p>
        </div>
    </div>

    <div class="legend-card">
        <img src="images/francoise.jpg" alt="Francoise Mbango Etone">
        <div class="legend-content">
            <p>Francoise Mbango Etone, née le 14 avril 1976 à Yaoundé, est une athlète camerounaise spécialisée dans le triple saut. Elle est considérée comme l'une des meilleures triple-sauteuses de l'histoire du sport africain et a remporté de nombreux titres au cours de sa carrière.</p>
            <p>Mbango Etone a commencé sa carrière d'athlète dans les années 1990 et a rapidement émergé comme une force dominante dans le triple saut. Elle a remporté la médaille d'or aux Jeux Olympiques de Sydney en 2000, établissant un nouveau record olympique avec un saut de 15,33 mètres. Elle a également remporté la médaille d'or aux Jeux Olympiques d'Athènes en 2004, confirmant ainsi sa place parmi les meilleures triple-sauteuses du monde.</p>
            <p>En plus de ses succès olympiques, Francoise Mbango Etone a également remporté plusieurs médailles dans des compétitions internationales, notamment les Championnats du Monde d'athlétisme et les Jeux Africains. Elle est reconnue pour sa technique impeccable et sa capacité à réaliser des sauts impressionnants.</p>
            <p>En résumé, Francoise Mbango Etone est une légende de l'athlétisme camerounais, reconnue pour ses exploits dans le triple saut et son impact durable sur le sport africain.</p>
        </div>
    </div>

    
</div>
<div class="page-container">
    <div class="content-card conclusion-card">
        <p>
            En conclusion, ces quatre légendes camerounaises dans le sport - Samuel Eto'o, Pascal Siakam, Francis Ngannou et Francoise Mbango Etone - ont marqué l'histoire du sport africain par leurs performances exceptionnelles et leur impact positif sur leurs disciplines respectives. Leurs parcours inspirants continuent de motiver les jeunes générations à poursuivre leurs rêves dans le monde du sport.
        </p>
    </div>
</div>
<a href="logout.php">
    <button class="btn btn-danger">Déconnexion</button>
</a>