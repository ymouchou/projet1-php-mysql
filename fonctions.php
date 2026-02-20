<?php
require_once("connexion.php");
function getLesSalaries(){
        try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn ;
        $sql = "SELECT * FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $resultat ;
        }
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
        }
}

function nbSalaries(){
        try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn ;
        $sql = "SELECT COUNT(*) as nb FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['nb'];
        }
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
        }
        }

        function salaireMoyen(){
        try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn ;
        $sql = "SELECT avg(salaire) as avg FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['avg'];
        }
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
        }
        }



        function maxSalaires(){
        try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn ;
        $sql = "SELECT max(salaire) as max FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['max'];
        }
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
        }
        }

        function minSalaires(){
        try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn ;
        $sql = "SELECT min(salaire) as min FROM salaries";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['min'];
        }
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
        }
        }

        function nbSalariesParService(){
        try {
        /*Sélectionne toutes les valeurs dans la table contact*/
        global $conn ;
        $sql = "SELECT COUNT(*) as nb FROM salaries GROUP BY service";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultat ['nb'];
        }
        catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
        }
        }
?>