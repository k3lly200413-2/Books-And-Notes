<?php

class DatabaseHelper{
    private $db;
    
    //colonne comuni per ogni card di card.php
    //The COALESCE() function returns the first non-null value in a list.
    //gli alias servono perché in card.php sono scritti così
    private const ITEM_COLUMNS =
    "o.idoggetto AS id, o.titolo AS title, COALESCE(o.autore, '') AS author,
     o.immagine AS image, o.prezzo AS price, o.nuovo_prezzo AS new_price,
     COALESCE(o.nuovo_prezzo, o.prezzo) AS final_price, o.tipo AS type,
     COALESCE((SELECT AVG(r.voto) FROM recensione r WHERE r.oggetto = o.idoggetto), 0) AS rating";


    public function __construct($servername, $username, $password, $dbname, $port) {
        // usato per generare errori quando mysqli da errori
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

    public function checkLogin($email, $password){
        $sql = "SELECT * FROM utente WHERE attivo = 1 AND email = ? LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user === null || !password_verify($password, $user['password'])){
            return null;
        }
        
        unset($user['password']);
        return $user;
    }

    public function usernameExists($username){
        $stmt = $this->db->prepare("SELECT 1 FROM utente WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result){
            $exists = $result->num_rows > 0;
        } else {
            $exists = false;
            };
        $stmt->close();
        return $exists;
    }

    public function emailExists($email){
        $stmt = $this->db->prepare("SELECT 1 FROM utente WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result){
            $exists = $result->num_rows > 0;
        } else {
            $exists = false;
        };
        $stmt->close();
        return $exists;
    }

    public function registerUser($username, $email, $password, $nome, $cognome){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO utente (username, email, password, nome, cognome)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssss", $username, $email, $hash, $nome, $cognome);
        try {
            $stmt->execute();
            $id = $stmt->insert_id;
            $stmt->close();
            return $id;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {    //1062 = valore duplicato su un UNIQUE
                return false;
            }
            throw $e;

        }

    }

    public function getUser($idutente){
        $sql = "SELECT idutente, username, email, nome, cognome, immagine, universita, facolta, anno
               FROM utente
               WHERE idutente = ? AND attivo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idutente);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user;

    }

    public function updateUser($idutente, $username, $nome, $cognome, $universita, $facolta, $anno){
        $sql = "UPDATE utente
                SET username = ?, nome = ?, cognome = ?, universita = ?, facolta = ?, anno = ?
                WHERE idutente = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssssii", $username, $nome, $cognome, $universita, $facolta, $anno, $idutente);
        $stmt->execute();
        $stmt->close();
        return True;
    }

    public function addChat($sellerId, $buyerId, $itemId, $chatId){
        $stmt = $this->db->prepare(
            "INSERT INTO chat (idchat, utente1, utente2, idOggetto) VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE idchat = idchat");
        $stmt->bind_param("siii", $chatId, $sellerId, $buyerId, $itemId);
        $stmt->execute();
        $stmt->close();
    }

    public function chatExists($chatId){
        $stmt = $this->db->prepare("SELECT 1 FROM chat WHERE idchat = ? LIMIT 1");
        $stmt->bind_param("s", $chatId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result){
            $exists = $result->num_rows > 0;
        }
        else {
            $exists = false;
        }
        $stmt->close();
        return $exists;
    }

    public function getChat($chatId) {
        $sql = "SELECT c.idchat, c.utente1 AS seller_id, c.utente2 AS buyer_id, o.titolo AS title, c.idOggetto
                FROM chat c
                JOIN oggetto o ON o.idoggetto = c.idOggetto
                WHERE c.idchat = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $chatId);
        $stmt->execute();
        $chat = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $chat;   // null se non esiste
    }

    public function saveMessage($chatId, $senderId, $text) {
        $stmt = $this->db->prepare("INSERT INTO messaggio (chat, mittente, testo) VALUES (?, ?, ?)");
        $chatId = (string)$chatId;
        $senderId = (int)$senderId;
        $stmt->bind_param("sis", $chatId, $senderId, $text);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;   // id of the new message
    }

    public function getMessages($chatId, $limit = 100) {
        $sql = "SELECT m.idmessaggio AS id,
                    m.mittente AS uid,
                    u.username AS user,
                    m.testo AS text,
                    UNIX_TIMESTAMP(m.inviatoIl) * 1000 AS ts
                FROM messaggio m
                JOIN utente u ON u.idutente = m.mittente
                WHERE m.chat = ?
                ORDER BY m.idmessaggio DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $chatId = (string)$chatId;
        $limit = max(1, (int)$limit);
        $stmt->bind_param("si", $chatId, $limit);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return array_reverse($rows);   // oldest first, ready to display
    }

    public function getUserChats($userId) {
        $sql = "SELECT c.idchat AS id, o.titolo AS title, o.immagine AS image,
                    IF(c.utente1 = ?, ub.username, us.username) AS other_user,
                    (SELECT m.testo FROM messaggio m
                    WHERE m.chat = c.idchat
                    ORDER BY m.idmessaggio DESC LIMIT 1) AS last_message
                FROM chat c
                JOIN oggetto o ON o.idoggetto = c.idOggetto
                JOIN utente us ON us.idutente = c.utente1
                JOIN utente ub ON ub.idutente = c.utente2
                WHERE c.utente1 = ? OR c.utente2 = ?
                ORDER BY c.creataIl DESC";
        $stmt = $this->db->prepare($sql);
        $userId = (int)$userId;
        $stmt->bind_param("iii", $userId, $userId, $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getItem($itemId) {
        $sql = "SELECT " . self::ITEM_COLUMNS . ",
                    COALESCE(o.descrizione, '') AS description,
                    o.dataInserimento AS inserted_at,
                    o.disponibile AS available,
                    u.idutente AS seller_id,
                    u.username AS seller_name,
                    COALESCE((
                        SELECT GROUP_CONCAT(c.nomecategoria SEPARATOR ', ')
                        FROM oggetto_ha_categoria ohc
                        JOIN categoria c ON c.idcategoria = ohc.categoria
                        WHERE ohc.oggetto = o.idoggetto
                    ), '') AS categories
                FROM oggetto o
                JOIN utente u ON u.idutente = o.venditore
                WHERE o.idoggetto = ?";

        $stmt = $this->db->prepare($sql);
        $itemId = (int)$itemId;
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($item) {
            // copertina per prima, poi le immagini extra
            $item['images'] = array_merge([$item['image']], $this->getItemImages($item['id']));
        }

        return $item ?: null;
    }

    public function getSellerId($itemId) {
        $stmt = $this->db->prepare("SELECT venditore FROM oggetto WHERE idoggetto = ? LIMIT 1");
        $itemId = (int)$itemId;
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? (int)$row['venditore'] : null;   // null se l'oggetto non esiste
    }

    public function getItemImages($itemId) {
        $sql = "SELECT percorso AS src
                FROM immagine_oggetto
                WHERE oggetto = ?
                ORDER BY ordine, idimmagine";

        $stmt = $this->db->prepare($sql);
        $itemId = (int)$itemId;
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return array_column($rows, 'src');
    }

    public function getCartItems($idUtente) {
        $sql = "SELECT g.idoggetto                              AS itemId,
                    g.titolo                                 AS title,
                    g.immagine                               AS image,
                    v.username                               AS usernameVendor,
                    c.quantita                               AS quantity,
                    g.prezzo * c.quantita                    AS totale,
                    DATE_FORMAT(g.dataInserimento, '%d/%m/%Y') AS date,
                    ''                                       AS address,
                    0                                        AS orderNumber
                FROM carrello c
                JOIN oggetto g ON g.idoggetto = c.oggetto
                JOIN utente v  ON v.idutente = g.venditore
                WHERE c.utente = ? AND g.disponibile = 1
                ORDER BY g.titolo";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idUtente);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows;
    }

    public function addToCart($idUtente, $idOggetto) {
        $sql = "INSERT INTO carrello (oggetto, utente, quantita)
                VALUES (?, ?, 1)
                ON DUPLICATE KEY UPDATE quantita = quantita + 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $idOggetto, $idUtente);
        $stmt->execute();
        $stmt->close();
    }
 
    public function removeFromCart($idUtente, $idOggetto) {
        // quantity 1: remove the row
        $stmt = $this->db->prepare("DELETE FROM carrello WHERE utente = ? AND oggetto = ? AND quantita <= 1");
        $stmt->bind_param("ii", $idUtente, $idOggetto);
        $stmt->execute();
        $stmt->close();

        // quantity above 1: take one away
        $stmt = $this->db->prepare("UPDATE carrello SET quantita = quantita - 1 WHERE utente = ? AND oggetto = ? AND quantita > 1");
        $stmt->bind_param("ii", $idUtente, $idOggetto);
        $stmt->execute();
        $stmt->close();
    }

    public function addOrder($idUtente, $indirizzo) {
        $this->db->begin_transaction();
        try {
            // total of the cart (available items only)
            $stmt = $this->db->prepare(
                "SELECT SUM(o.prezzo * c.quantita)
                FROM carrello c
                JOIN oggetto o ON o.idoggetto = c.oggetto
                WHERE c.utente = ? AND o.disponibile = 1");
            $stmt->bind_param("i", $idUtente);
            $stmt->execute();
            $stmt->bind_result($totale);
            $stmt->fetch();
            $stmt->close();

            if ($totale === null) {                 // empty cart
                $this->db->rollback();
                return false;
            }

            // the order
            $stmt = $this->db->prepare(
                "INSERT INTO ordine (acquirente, indirizzo, totale) VALUES (?, ?, ?)");
            $stmt->bind_param("isd", $idUtente, $indirizzo, $totale);
            $stmt->execute();
            $idOrdine = $stmt->insert_id;
            $stmt->close();

            // its lines, copied from the cart with the price at this moment
            $stmt = $this->db->prepare(
                "INSERT INTO dettaglio_ordine (ordine, oggetto, prezzo, quantita)
                SELECT ?, o.idoggetto, o.prezzo, c.quantita
                FROM carrello c
                JOIN oggetto o ON o.idoggetto = c.oggetto
                WHERE c.utente = ? AND o.disponibile = 1");
            $stmt->bind_param("ii", $idOrdine, $idUtente);
            $stmt->execute();
            $stmt->close();

            // empty the cart
            $stmt = $this->db->prepare("DELETE FROM carrello WHERE utente = ?");
            $stmt->bind_param("i", $idUtente);
            $stmt->execute();
            $stmt->close();

            $this->db->commit();
            return $idOrdine;
        } catch (mysqli_sql_exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getLastNOrders($amount, $idUtente) {
        $stmt = $this->db->prepare(
            "SELECT idordine                            AS orderNumber,
                    DATE_FORMAT(dataOrdine, '%d/%m/%Y') AS date,
                    totale                              AS totale,
                    indirizzo                           AS address
            FROM ordine
            WHERE acquirente = ?
            ORDER BY dataOrdine DESC, idordine DESC
            LIMIT ?");
        $amount = max(1, (int)$amount);
        $stmt->bind_param("ii", $idUtente, $amount);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getOrderItems($idUtente) {
        $sql = "SELECT d.ordine   AS orderNumber,
                    d.oggetto  AS itemId,
                    d.quantita AS quantity,
                    g.titolo   AS title,
                    COALESCE(g.autore, '') AS author,
                    g.immagine AS image
                FROM dettaglio_ordine d
                JOIN ordine o  ON o.idordine = d.ordine
                JOIN oggetto g ON g.idoggetto = d.oggetto
                WHERE o.acquirente = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idUtente);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getLikedItems($idUtente) {
        $sql = "SELECT " . self::ITEM_COLUMNS . ",
                    o.disponibile AS available
                FROM preferito p
                JOIN oggetto o ON o.idoggetto = p.oggetto
                WHERE p.utente = ?
                ORDER BY o.dataInserimento DESC";

        $stmt = $this->db->prepare($sql);
        $idUtente = (int)$idUtente;
        $stmt->bind_param("i", $idUtente);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $items;
    }

    public function isInWishlist($userId, $itemId) {
        $stmt = $this->db->prepare("SELECT 1 FROM preferito WHERE utente = ? AND oggetto = ? LIMIT 1");
        $userId = (int)$userId;
        $itemId = (int)$itemId;
        $stmt->bind_param("ii", $userId, $itemId);
        $stmt->execute();
        $found = $stmt->get_result()->num_rows > 0;
        $stmt->close();

        return $found;
    }

    public function addToWishlist($idUtente, $idOggetto) {
        $sql = "INSERT INTO preferito (utente, oggetto) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE utente = utente";

        $stmt = $this->db->prepare($sql);
        $idUtente = (int)$idUtente;
        $idOggetto = (int)$idOggetto;
        $stmt->bind_param("ii", $idUtente, $idOggetto);
        $stmt->execute();
        $added = $stmt->affected_rows === 1;   // true se nuovo, false se c'era già
        $stmt->close();

        return $added;
    }

    public function removeFromWishlist($idUtente, $idOggetto) {
        $stmt = $this->db->prepare("DELETE FROM preferito WHERE utente = ? AND oggetto = ?");
        $idUtente = (int)$idUtente;
        $idOggetto = (int)$idOggetto;
        $stmt->bind_param("ii", $idUtente, $idOggetto);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }
    

    public function getPublicProfile($idutente) {
        $sql = "SELECT u.idutente AS id,
                    u.username,
                    u.immagine AS image,
                    u.universita,
                    u.facolta,
                    COALESCE((SELECT AVG(r.voto)
                                FROM recensione r
                                JOIN oggetto o ON o.idoggetto = r.oggetto
                                WHERE o.venditore = u.idutente), 0) AS rating,
                    (SELECT COUNT(*)
                        FROM oggetto o
                        WHERE o.venditore = u.idutente AND o.disponibile = 1) AS items_count
                FROM utente u
                WHERE u.idutente = ? AND u.attivo = 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idutente);
        $stmt->execute();
        $profile = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $profile;   // null se non esiste
    }


    public function getItemsBySeller($idutente) {
        $sql = "SELECT " . self::ITEM_COLUMNS . "
                FROM oggetto o
                WHERE o.venditore = ? AND o.disponibile = 1
                ORDER BY o.dataInserimento DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idutente);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $items;
    }

}




?>