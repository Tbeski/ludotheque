<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\UtilisateurModel;
use App\utils\ViewRenderer;

class AuthController
{
    private UtilisateurModel $userModel;
    private ViewRenderer $renderer;

    public function __construct(UtilisateurModel $userModel, ViewRenderer $renderer)
    {
        $this->userModel = $userModel;
        $this->renderer = $renderer;
    }

    public function showLogin(?string $error = null): string
    {
        return $this->renderer->render("auth/login", ["error" => $error,]);
    }

    public function login(): string
    {
        $email = trim((string) ($_POST["email"] ?? ""));
        $password = (string) ($_POST["password"] ?? "");

        if ($email === "" || $password === "") {
            return $this->showLogin("Veuillez renseigner l'emil ou le mot de passe.");
        }

        $user = $this->userModel->readByEmail($email);

        if ($user === null || !password_verify($password, (string) $user["mdp_hash"])){
            return $this->showLogin("Identifiants invalides.");
        }

        session_regenerate_id(true);
        $_SESSION["user"] = [
            "id" => (int) $user["id_utilisateur"],
            "pseudo" => (string) $user["pseudo"],
            "email" => (string) $user["email"],
            "role" => (string) $user["pseudo"],
        ];

        header("Location; index.php?page=home");
        exit;
    }

    public function showRegister(?string $error = null): string
    {
        return $this->renderer->render("auth/register", ["error" => $error,]);
    }

    public function register(): string
    {
        $pseudo = trim((string)($_POST["pseudo"] ?? ""));
        $email = trim((string)($_POST["email"] ?? ""));
        $password = (string)($_POST["password"] ?? "");
        $passwordConfirm = (string) ($_POST["password_confirm"] ?? "");

        if ($pseudo === "" || $email === "" || $password === ""){
            return $this->showRegister("Tous les champs sont obligatoires");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            return $this->showRegister("L'email n'est pas valide");
        }

        if(strlen($password) < 6){
            return $this->showRegister("Le mot de passe doit contenir au moins 6 caractères");
        }

        if ($password !== $passwordConfirm){
            return $this->showRegister("Les mots de passe ne correspondent pas");
        }

        if ($this->userModel->readByEmail($email) !== null){
            return $this->showRegister("L'email ".$email." est déjà utilisé");
        }

        if ($this->userModel->readByEmail($pseudo) !== null){
            return $this->showRegister("Le pseudo ".$email." est déjà pris");
        }

        $userId = $this->userModel->create($pseudo, $email, $password);

        session_regenerate_id(true);
        $_SESSION["user"] =  [
            "id" => $userId,
            "pseudo" => $pseudo,
            "email" => $email,
            "role" => "user",
        ];

        header("Location: index.php?page=home");
        exit;
    }

    public function logout(): never 
    {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php?page=home");
        exit;
    }

    public static function isLoggedIn(): bool 
    {
        return isset($_SESSION["user"]);
    }
    
    public static function isAdmin(): bool 
    {
        return isset($_SESSION["user"]) && (($_SESSION["user"]["role"] ?? "") === "admin");
    }

    public static function requireAuth(): void
    {
        if(!self::isLoggedIn()){
            header("Location: index.php?page=login");
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();

        if(!self::isAdmin()){
            http_response_code(403);
            echo "<h1>403 - Accès réservé aux admins</h1>";
            exit;
        }
    }


}
