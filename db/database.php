<?php

class DatabaseHelper{
    private $db;
    
    //colonne comuni per ogni card di card.php
    //The COALESCE() function returns the first non-null value in a list.
    //gli alias servono perché in card.php sono scritti così
    private const ITEM_COLUMNS =
        "o.idoggetto AS id, o.titolo AS title, COALESCE(o.autore, '') AS author,
         o.immagine AS image, o.prezzo AS price, o.tipo AS type,
         COALESCE((SELECT AVG(r.voto) FROM recensione r WHERE r.oggetto = o.idoggetto), 0) AS rating";


    public function __construct($servername, $username, $password, $dbname, $port) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            // connessione al server SENZA scegliere il database
            $this->db = new mysqli($servername, $username, $password, '', $port);
            $this->db->set_charset('utf8mb4');

            $this->ensureDatabase($dbname);
        } catch (mysqli_sql_exception $e) {
            die("Errore database: " . $e->getMessage()); // togliere getMessage() a fine progetto
        }
    }

/* __contruct alternativa MYSQLI_REPORT_ERROR segnala gli errori e REPORT_STRICT li 
   rende eccezioni sql, crea la connessione e gestisce possibili errori
   il getMessage() mostra il messaggio d'errore direttamente, quindi è da togliere 
   quando si finisce 

public function __construct($servername, $username, $password, $dbname, $port) {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $this->db = new mysqli($servername, $username, $password, $dbname, $port);

        $this->db->set_charset('utf8mb4');

    } catch (mysqli_sql_exception $e) {
        die("Errore di connessione al database: " . $e->getMessage());
    }
}
    */



//private functions


private function ensureDatabase($dbname) {
        $safeName = str_replace('`', '``', $dbname);
        $this->db->query("CREATE DATABASE IF NOT EXISTS `$safeName` DEFAULT CHARACTER SET utf8mb4");
        $this->db->select_db($dbname);

        // se la tabella principale manca, esegue schema e dati di prova
        $res = $this->db->query("SHOW TABLES LIKE 'utente'");
        if ($res->num_rows === 0) {
            $this->runSqlFile(__DIR__ . '/creazione_db.sql');
            $this->runSqlFile(__DIR__ . '/inserisci_dati.sql');
        }
    }

private function runSqlFile($path) {
    $sql = file_get_contents($path);
    if ($sql === false) {
        throw new RuntimeException("Impossibile leggere $path");
    }
    $this->db->multi_query($sql);
    do {
        if ($result = $this->db->store_result()) {
            $result->free();
        }
    } while ($this->db->more_results() && $this->db->next_result());
}


//public functions

public function getLatestItems($limit = 10) {
    $sql = "SELECT " . SELF::ITEM_COLUMNS . " 
    FROM oggetto o 
    WHERE o.disponibile = 1
    ORDER BY o.dataInserimento DESC
    LIMIT ?";

    $stmt = $this->db->prepare($sql);
    $limit = max(1, $limit);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);

    return $items;
}

//questi sono i bestseller, come top rated sono più facili da gestire
public function getTopRatedItems($limit = 10) {
    $sql = "SELECT " . SELF::ITEM_COLUMNS . " 
    FROM oggetto o 
    WHERE o.disponibile = 1
    ORDER BY rating DESC
    LIMIT ?";

    $stmt = $this->db->prepare($sql);
    $limit = max(1, $limit);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $items = $result->fetch_all(MYSQLI_ASSOC);

    return $items;
}

public function getCarouselImages($limit = 5) {
    $sql = "SELECT o.immagine AS image 
    FROM oggetto o 
    WHERE o.disponibile = 1
    ORDER BY o.dataInserimento DESC
    LIMIT ?";

    $stmt = $this->db->prepare($sql);
    $limit = max(1, $limit);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result->fetch_all(MYSQLI_ASSOC);

    return array_column($rows, 'image');   //array_column fa si che arrivino direttamente le immagini fuori da un array      
    
}

//copiata da chatgpt, non è stata controllata
public function getFeaturedUsers($limit = 3) {
    $sql = "SELECT
                u.idutente AS id,
                u.username AS username,
                COALESCE(u.immagine, '') AS image,

                COALESCE((
                    SELECT AVG(r.voto)
                    FROM oggetto o
                    JOIN recensione r ON r.oggetto = o.idoggetto
                    WHERE o.venditore = u.idutente
                ), 0) AS rating,

                COALESCE((
                    SELECT GROUP_CONCAT(
                        DISTINCT c.nomecategoria
                        SEPARATOR ', '
                    )
                    FROM oggetto o
                    JOIN oggetto_ha_categoria ohc
                        ON ohc.oggetto = o.idoggetto
                    JOIN categoria c
                        ON c.idcategoria = ohc.categoria
                    WHERE o.venditore = u.idutente
                ), '') AS category

            FROM utente u
            WHERE u.attivo = 1
            ORDER BY rating DESC
            LIMIT ?";

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();

    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $users;
}

}


?>