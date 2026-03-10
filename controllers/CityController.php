<?php
require_once 'config/database.php';
require_once 'models/CountryModel.php';
require_once 'models/CityModel.php';

class CityController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();

        $countryModel = new CountryModel($db);
        $cityModel = new CityModel($db);

        $paises = $countryModel->getAll();
        $paisSeleccionado = $_GET['country'] ?? '';
        
        $topMasPobladas = [];
        $topMenosPobladas = [];

        if ($paisSeleccionado) {
            $topMasPobladas = $cityModel->getTop10MostPopulated($paisSeleccionado);
            $topMenosPobladas = $cityModel->getTop10LeastPopulated($paisSeleccionado);
        }

        // Cargar la vista
        require_once 'views/home.php';
    }
}
