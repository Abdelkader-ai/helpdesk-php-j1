<?php

echo "Bienvenue dans le projet Helpdesk !" . PHP_EOL;

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "La connexion Wi-Fi ne fonctionne pas.",
    "normale",
    "ouvert"
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "Impossible de se connecter à la messagerie.",
    "critique",
    "ouvert"
);

echo PHP_EOL . "===== ETAT INITIAL =====" . PHP_EOL;

$ticket1->display();
$ticket2->display();
$ticket3->display();

$ticket1->changePriority("critique");
$ticket2->changeTitle("Connexion Wi-Fi rétablie");
$ticket3->close();

echo PHP_EOL . "===== ETAT FINAL =====" . PHP_EOL;

$ticket1->display();
$ticket2->display();
$ticket3->display();