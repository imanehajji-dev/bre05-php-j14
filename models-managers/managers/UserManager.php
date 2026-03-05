<?php

class UserManager extends AbstractManager
{
    public function __construct()
    {
        parent::__construct();
    }

    public function create(User $user): User
    {
        $query = $this->db->prepare(
            'INSERT INTO users (firstName, lastName, email, password, created_at)
             VALUES (:firstName, :lastName, :email, :password, :createdAt)'
        );

        $query->execute([
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'createdAt' => $user->getCreatedAt()
        ]);

        $user->setId($this->db->lastInsertId());

        return $user;
    }

    public function update(User $user): User
    {
        $query = $this->db->prepare(
            'UPDATE users
            SET firstName = :firstName,
                lastName = :lastName,
                email = :email,
                password = :password
            WHERE id = :id'
        );

        $query->execute([
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'id' => $user->getId()
        ]);

        return $user;
    }

    public function delete(User $user): void
    {
        $query = $this->db->prepare(
            'DELETE FROM users WHERE id = :id'
        );

        $query->execute([
            'id' => $user->getId()
        ]);
    }

    public function findOne(int $id): ?User
    {
        $query = $this->db->prepare(
            'SELECT * FROM users WHERE id = :id'
        );

        $query->execute([
            'id' => $id
        ]);

        $result = $query->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return new User(
            $result["firstName"],
            $result["lastName"],
            $result["email"],
            $result["password"],
            $result["created_at"],
            $result["id"]
        );
    }

    public function findAll(): array
    {
        $query = $this->db->prepare(
            'SELECT * FROM users'
        );

        $query->execute();

        $results = $query->fetchAll(PDO::FETCH_ASSOC);

        $users = [];

        foreach ($results as $result) {
            $users[] = new User(
                $result["firstName"],
                $result["lastName"],
                $result["email"],
                $result["password"],
                $result["created_at"],
                $result["id"]
            );
        }

        return $users;
    }
}