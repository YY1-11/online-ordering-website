<?php

declare(strict_types=1);

function get_email(object $pdo, string $email)
{
    $query = "SELECT email FROM users WHERE email = :email;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}

function set_user(object $pdo, string $firstName, string $lastName, string $email, string $pwd)
{
    $query = "INSERT INTO users( firstName, lastName, email, pwd) VALUES(:firstName, :lastName, :email, :pwd);";
    $stmt = $pdo->prepare($query);

    $options = [
        'cost' => 12
    ];

    $hashedPwd = password_hash($pwd, PASSWORD_BCRYPT, $options);

    try {
        $stmt->execute([
            ':firstName' => $firstName,
            ':lastName' => $lastName,
            ':email' => $email,
            ':pwd' => $hashedPwd,
        ]);
    } catch (PDOException $e) {
        die("Error inserting user: " . $e->getMessage());
    }
}