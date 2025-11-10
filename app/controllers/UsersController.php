<?php
require_once(__DIR__ . "/../models/UsersModel.php");
// Remplacez Name par le nom du controller
class UsersController
{
    public function view(string $method, array $params = [])
    {
        try {
            call_user_func([$this, $method], $params);
        } catch (Error $e) {
            require_once(__DIR__ . '/../views/404.php');
            // ou bien la méthode par défaut...
        }
    }

    // Remplacez methodName par le nom d'une méthode
    public function profile($params = [])
    {
        $id = $params[0];

        $userModel = new UsersModel();
        $user = $userModel->get($id);
       
        require_once(__DIR__ . '/../views/profile.php');
    }

    // Remplacez methodName par le nom d'une méthode
    public function settings($params = [])
    {
        // Remplacez vue-name par le nom de la vue
        require_once(__DIR__ . '/../views/settings.php');
    }
}
