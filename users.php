<?php
// REQUETES MYSQLI


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Déclaration de la classe
class User
{

    // déclaration des propriétés
    private $id;
    public $login;
    public $email; // sinon
    public $firstname;
    public $lastname;

    private $mysqli;
    private $logged;

    
    // Est appelée automatiquement lors de l’initialisation de votre objet.
    public function __construct()
    {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            // Conntection à la BDD
            $this->mysqli = mysqli_connect("", "root", "", "classes");
        } catch (mysqli_sql_exception $e) {
            echo "Erreur " . $e->getMessage();
        }

        // Initialise les différentes propriétés de notre objet.
        $this->id = 0;
        $this->login = '';
        $this->email =  '';
        $this->firstname = '';
        $this->lastname = '';
        $this->logged = false;
    }


    // Crée l'utilisateur dans la BDD, retourne les informations de l'utilisateur    
    public function register($login, $password, $email, $firstname, $lastname)
    {
        // On interroge la BDD pour ne pas créer de doublons
        $verif = mysqli_query($this->mysqli, "SELECT * FROM utilisateurs WHERE login='$login';");
        $verifRow = $verif->fetch_assoc();
        
        // Si le login demandé n'existe pas
        if ($verifRow == null || $verifRow['login'] !== $login) {

            //Insertion du nouvel utilisateur dans la base de données
            mysqli_query($this->mysqli, "INSERT INTO utilisateurs (login,password,email,firstname,lastname) VALUES ('$login', '$password', '$email', '$firstname', '$lastname')");

            // on retourne les informations de l'utilisateur dans un tableau associatif
            $result = mysqli_query($this->mysqli, "SELECT * FROM utilisateurs WHERE '$login' = login;");
            $row = $result->fetch_assoc();
            return [$row['id'], $row['login'], $row['password'], $row['email'], $row['firstname'], $row['lastname']];
        }

        // Sinon on affiche une erreur
        else {

            echo "Utilisateur " . $login . " indisponible ! <br>";
        }
    }

    // Connecte l’utilisateur, et donne aux attributs de la classe 
    // les valeurs correspondantes à celles de l’utilisateur connecté.
    public function connect($login, $password)
    {

        // Selection des champs de l'utilisateur en fonction du login
        $result = mysqli_query($this->mysqli, "SELECT * FROM utilisateurs WHERE login='$login';");
        $row = $result->fetch_assoc();

        // si mauvais mdp
        if ($password !== $row['password']) {
            echo "Erreur: mot de passe invalide<br>";
        }

        // Si OK, SESSION = logged
        else {
            $this->logged = true;
            echo "Vous êtes connectés en tant que " . $login . "<br>";

            // Assignation des propriétés de l'objet en fonction de la BDD
            $this->id = $row['id'];
            $this->login = $row['login'];
            $this->email = $row['email'];
            $this->firstname = $row['firstname'];
            $this->lastname = $row['lastname'];
        }
    }


    // Déconnecte l’utilisateur
    public function disconnect()
    {
        // Si déjà loggé
        if ($this->logged === true) {
            $this->logged = false;
            echo "Utilisateur " . $this->login . " déconnecté avec succès.<br>";
        }
        // sinon
        else {
            echo "impossible de déconnecter un utilisateur non connecté.<br>";
        }
    }


    // Supprime ET déconnecte un utilisateur
    public function delete()
    {

        $this->disconnect();
        mysqli_query($this->mysqli, "DELETE FROM utilisateurs WHERE id = $this->id;");
        echo "Utilisateur " . $this->login . " supprimé avec succès.<br>";
    }


    // Met à jour les attributs de l’objet, et modifie les 
    // informations en base de données.
    public function update($login, $password, $email, $firstname, $lastname)
    {
        mysqli_query($this->mysqli, "UPDATE utilisateurs SET login='$login',
                                                        password='$password',
                                                        email='$email' ,
                                                        firstname='$firstname',
                                                        lastname='$lastname';");
        echo ("Utilisateur mis a jour avec succès<br>");
    }

    // Retourne un booléen (true ou false) permettant de savoir si
    // un utilisateur est connecté ou non
    public function isConnected()
    {
        if ($this->logged === true) {
            echo "Utilisateur " . $this->login . " connecté<br>";
            return true;
        } else {

            echo "Utilisateur " . $this->login . " déconnecté<br>";
            return false;
        }
    }

    //Retourne le login de l’utilisateur
    public function getLogin()
    {
        return $this->login;
    }

    // Retourne l'email de l’utilisateur
    public function getEmail()
    {
        return $this->email;
    }
    // Retourne le firstname de l’utilisateur
    public function getFirstname()
    {
        return $this->firstname;
    }
    // Retourne le lastname de l’utilisateur
    public function getLastname()
    {
        return $this->lastname;
    }

    //Retourne un tableau contenant l’ensemble des informations de
    // l’utilisateur
    public function getAllInfos()
    {
        $allInfos = [
            $this->id,
            $this->getLogin(),
            $this->getEmail(),
            $this->getFirstname(),
            $this->getLastname(),
            $this->logged,
        ];
        return $allInfos;
    }
}
