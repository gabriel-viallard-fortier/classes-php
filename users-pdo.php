<?php
// REQUETES SQL PDO 



// TODO
// HASH PASSWORDS


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Déclaration de la classe
class User
{

    private $id;
    public $login;
    public $email;
    public $firstname;
    public $lastname;
    private $logged;
    private $dbco;

    // Est appelée automatiquement lors de l’initialisation de votre objet.
    // Initialise les différents attributs de votre objet.
    public function __construct()
    {

        //On essaie de se connecter
        try {
            $this->dbco = new PDO("mysql:host=localhost;dbname=utilisateurs", 'root', 'bbad4ngd25quam7mze72');
            //On définit le mode d'erreur de PDO sur Exception
            $this->dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo 'Connexion à la base de données réussie<br>';
        }

        /*On capture les exceptions si une exception est lancée et on affiche
        les informations relatives à celle-ci*/ 
        catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage() . "<br>";
            die();
        }

        $this->id;
        $this->login = '';
        $this->email =  '';
        $this->firstname = '';
        $this->lastname = '';
        $this->logged = false;
    }

    // Crée l'utilisateur dans la BDD, retourne les informations de l'utilisateur    
    public function register($login, $password, $email, $firstname, $lastname)
    {
        // On interroge la BDD pour ne pas créer de doublons de logins

        //on prepare la requete SQL
        $verif = $this->dbco->prepare("SELECT login FROM utilisateurs WHERE login = ?;");
        //On execute la requete
        $verif->execute(array($login));
        // On fait sortir les resultats
        $verifResult = $verif->fetchAll(PDO::FETCH_ASSOC);


        // Si le login demandé n'existe pas
        if ($verifResult == null) {

            //Insertion du nouvel utilisateur dans la base de données
            $insert = $this->dbco->prepare("INSERT INTO utilisateurs (login,password,email,firstname,lastname) VALUES (?,?,?,?,?)");
            $insert->execute(array($login, $password, $email, $firstname, $lastname));
            echo "Utilisateur créé: " . $this->login . "<br>";


            // on retourne les informations de l'utilisateur (BDD) dans un tableau associatif
            $data = $this->dbco->prepare("SELECT * FROM utilisateurs WHERE login = ?;");
            $data->execute(array($login));
            $result = $data->fetchAll(PDO::FETCH_ASSOC);
            return [$result[0]['id'], $result[0]['login'], $result[0]['password'], $result[0]['email'], $result[0]['firstname'], $result[0]['lastname']];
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
        $select = $this->dbco->prepare("SELECT * FROM utilisateurs WHERE login=? ");
        $select->execute(array($login));
        $result = $select->fetchAll(PDO::FETCH_ASSOC);

        // si mauvais mdp
        if ($password !== $result[0]['password']) {
            echo "Erreur: mot de passe invalide<br>";
        }

        // Si OK, SESSION = logged
        else {
            $this->logged = true;
            echo "Vous êtes connectés en tant que " . $login . "<br>";

            // Assignation des propriétés de l'objet en fonction de la BDD
            $this->id = $result[0]['id'];
            $this->login = $result[0]['login'];
            $this->email = $result[0]['email'];
            $this->firstname = $result[0]['firstname'];
            $this->lastname = $result[0]['lastname'];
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
        $delete = $this->dbco->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $delete->execute(array($this->id));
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
