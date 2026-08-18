<?php

require_once 'ContactManager.php';

class Command
{
    private ContactManager $contactManager;

    public function __construct()
    {
        $this->contactManager = new ContactManager();
    }

    public function list(): void
    {
        $contacts = $this->contactManager->findAll();

        echo "Liste des contacts :\n";
        echo "id, name, email, phone number\n";

        foreach ($contacts as $contact) {
            echo $contact->toString() . "\n";
        }
    }

    public function detail(int $id): void
{
    $contact = $this->contactManager->findById($id);

    if ($contact === null) {
        echo "Aucun contact trouvé avec l'id $id.\n";
        return;
    }

    echo $contact->toString() . "\n";
}

public function create(string $name, string $email, string $phoneNumber): void
{
    $contact = new Contact();

    $contact->setName($name);
    $contact->setEmail($email);
    $contact->setPhoneNumber($phoneNumber);

    $this->contactManager->create($contact);

    echo "Le contact a bien été créé.\n";
}

public function delete(int $id): void
{
    $contact = $this->contactManager->findById($id);

    if ($contact === null) {
        echo "Aucun contact trouvé avec l'id $id.\n";
        return;
    }

    $this->contactManager->delete($id);

    echo "Le contact a bien été supprimé.\n";
}
}