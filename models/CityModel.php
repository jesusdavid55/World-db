<?php
class CityModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getTop10MostPopulated($countryCode) {
        $query = "SELECT ID, Name, Population FROM City WHERE CountryCode = ? ORDER BY Population DESC LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$countryCode]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTop10LeastPopulated($countryCode) {
        $query = "SELECT ID, Name, Population FROM City WHERE CountryCode = ? ORDER BY Population ASC LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$countryCode]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
