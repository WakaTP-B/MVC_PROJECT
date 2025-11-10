<?php

require_once(__DIR__ . "/../controllers/ProductController.php");
require_once(__DIR__ . "/../controllers/HomeController.php");
require_once(__DIR__ . "/../controllers/NotFoundController.php");
require_once(__DIR__ . "/../controllers/AdminController.php");
require_once(__DIR__ . "/../controllers/UsersController.php");

// Je vais créer les routes /product/... j'ai donc besoin
// de controleur ProductController

class Router
{
    public static function getController(string $controllerName)
    {
        switch ($controllerName) {
            // Si la route est /product 
            case 'product':
                // Je renvoi le controleur ProductController
                return new ProductController();
                break;

            // Route : /
            case '':
                return new HomeController();
                break;

            case 'admin':
                return new AdminController();
                break;
                
            case 'users':
                return new UsersController();
                break;

            default:
                // Si aucune route de match
                return new NotFoundController();
                break;
        }
    }
}
