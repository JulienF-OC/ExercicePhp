<?php

require_once 'DBConnect.php';
require_once 'Contact.php';

class ContactManager
{
    private PDO $pdo;

    public function __construct()
    {
        $dbConnect = new DBConnect();
        $this->pdo = $dbConnect->getPDO();
    }

    public function findAll(): array
{
    $sql = "SELECT * FROM contact";

    $statement = $this->pdo->query($sql);

    $contacts = [];

    while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {

        $contact = new Contact();

        $contact->setId($row['id']);
        $contact->setName($row['name']);
        $contact->setEmail($row['email']);
        $contact->setPhoneNumber($row['phone_number']);

        $contacts[] = $contact;
    }

    return $contacts;
}

public function findById(int $id): ?Contact
{
    $sql = "SELECT * FROM contact WHERE id = :id";

    $statement = $this->pdo->prepare($sql);

    $statement->execute([
        'id' => $id
    ]);

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        return null;
    }

    $contact = new Contact();

    $contact->setId($row['id']);
    $contact->setName($row['name']);
    $contact->setEmail($row['email']);
    $contact->setPhoneNumber($row['phone_number']);

    return $contact;
}

public function create(Contact $contact): void
{
    $sql = "INSERT INTO contact (name, email, phone_number)
            VALUES (:name, :email, :phone_number)";

    $statement = $this->pdo->prepare($sql);

    $statement->execute([
        'name' => $contact->getName(),
        'email' => $contact->getEmail(),
        'phone_number' => $contact->getPhoneNumber()
    ]);
}

public function delete(int $id): void
{
    $sql = "DELETE FROM contact WHERE id = :id";

    $statement = $this->pdo->prepare($sql);

    $statement->execute([
        'id' => $id
    ]);
}
}