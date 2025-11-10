<?php
/**
 * 1. Complétez les requêtes SQL (...TODO...) selon votre table.
 * 2. Les méthodes add et edit doivent être adaptées pour gérer les colonnes spécifiques à votre modèle.
 */

class UsersModel{
    private PDO $bdd;
    private PDOStatement $addUsers;
    private PDOStatement $delUsers;
    private PDOStatement $getUsers;
    private PDOStatement $getUserss;
    private PDOStatement $editUsers;

    function __construct()
    {
        $this->bdd = new PDO("mysql:host=bdd;dbname=app-database", "root", "root");

        // Adaptez cette requête à votre table Users
        $this->addUsers = $this->bdd->prepare("INSERT INTO ...TODO... ");

        $this->delUsers = $this->bdd->prepare("DELETE FROM `Users` WHERE `id` = :id;");

        $this->getUsers = $this->bdd->prepare("SELECT * FROM `Users` WHERE `id` = :id;");

        // Adaptez cette requête à votre table Users
        $this->editUsers = $this->bdd->prepare("UPDATE `Users` SET ...TODO... WHERE `id` = :id");

        $this->getUserss = $this->bdd->prepare("SELECT * FROM `Users` LIMIT :limit");
    }
    // Éditez les paramètres de la méthode add en fonction de votre table Users
    // public function add(...) : void
    // {
    //     // $this->addUsers->bindValue("...", $columnValue);
    //     $this->addUsers->execute();
    // }

    public function del(int $id) : void
    {
        $this->delUsers->bindValue("id", $id);
        $this->delUsers->execute();
    }
    public function get($id): UsersEntity | NULL
    {
        $this->getUsers->bindValue("id", $id, PDO::PARAM_INT);
        $this->getUsers->execute();
        $rawUsers = $this->getUsers->fetch(PDO::FETCH_ASSOC);

        // Si le produit n'existe pas, je renvoie NULL
        if(!$rawUsers){
            return NULL;
        }
        return new UsersEntity(
            $rawUsers["id"],
            $rawUsers["username"],
            $rawUsers["email"],
            $rawUsers["password"]
        );
    }

    public function getAll(int $limit = 50) : array
    {
        $this->getUserss->bindValue("limit", $limit, PDO::PARAM_INT);
        $this->getUserss->execute();
        $rawUserss = $this->getUserss->fetchAll();

        $UserssEntity = [];
        foreach($rawUserss as $rawUsers){
            $UserssEntity[] = new UsersEntity(
                $rawUsers["id"],
                $rawUsers["username"],
                $rawUsers["email"],
                $rawUsers["password"]
            );
        }

        return $UserssEntity;
    }

    // À part l'id, les paramètres de la méthode edit sont optionnels.
    // Nous ne voulons pas forcer le développeur à modifier tous les champs


    // public function edit(int $id, ...) : UsersEntity | NULL
    // {
    //     $originalUsersEntity = $this->get($id);

    //     // Si le produit n'existe pas, je renvoie NULL
    //     if(!$originalUsersEntity){
    //         return NULL;
    //     }

    //     // On utilise un opérateur ternaire ? : ;
    //     // Il permet en une ligne de renvoyer le nom original du 
    //     // produit si le paramètre est NULL.
    //     // En effet, si le paramètre est NULL, cela veut dire que 
    //     // l'utilisateur ne souhaite pas le modifier.
    //     // Le même résultat est possible avec des if else
    //     // Je précise PDO::PARAM_INT car id est un INT
    //     $this->editUsers->bindValue("id", $id, PDO::PARAM_INT);

    //     // $this->editUsers->bindValue($columnName,
    //     //  $columnName ? $columnName : $originalUsersEntity->getColumnName() );

    //     $this->editUsers->execute();

    //     // Une fois modifié, je renvoie le Users en utilisant ma
    //     // propre méthode public UsersModel::get().
    //     return $this->get($id);
    // }
}

class UsersEntity
{
    private $id;
    private $username;
    private $email;
    private $password;
    // private $columnName;
    function __construct(int $id = NULL, string $username, string $email, string $password)
    {
        // $this->setColumnName($columnName);
        $this->id = $id;
        $this->setUsername($username);
        $this->setEmail($email);
        $this->setPassword($password);

    }

    public function setUsername(string $username)
    {

        $this->username = $username;
    }
        public function setEmail(string $email)
    {

        $this->email = $email;
    }
        public function setPassword(string $password)
    {

        $this->password = $password;
    }
    

    // public function getColumnName(){
    //     return $this->columnName;
    // }
    
    public function getId() : int{
        return $this->id;
    }
        public function getUsername(): string
    {
        return $this->username;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getPassword(): string
    {
        return $this->password;
    }
}