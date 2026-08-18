<?php

require_once 'Command.php';

$command = new Command();

while (true) {

    $line = readline("Entrez votre commande : ");

    if ($line === "list") {

        $command->list();

    } elseif (preg_match('/^detail ([0-9]+)$/', $line, $matches)) {

        $id = (int) $matches[1];

        $command->detail($id);

    } elseif (preg_match('/^create (.+), (.+), (.+)$/', $line, $matches)) {

        $name = $matches[1];
        $email = $matches[2];
        $phoneNumber = $matches[3];

        $command->create($name, $email, $phoneNumber);

    } elseif (preg_match('/^delete ([0-9]+)$/', $line, $matches)) {

        $id = (int) $matches[1];

        $command->delete($id);

    } elseif ($line === "quit") {

        echo "Au revoir !\n";
        break;

    } else {

        echo "Commande inconnue.\n";
    }
}