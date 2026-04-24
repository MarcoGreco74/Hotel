<?php
function pdoQuery($pdo, $qry, $arguments = null){
    $stmt = $pdo->prepare($qry);
    if($arguments && is_array($arguments)){
        $stmt->execute($arguments);
    }else{
        $stmt->execute();
    }
    return $stmt;
}

function requireLogin($redirect = 'login') {
    $isLoggedIn = (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true)
        || !empty($_SESSION['user']);

    if (!$isLoggedIn) {
        // richiesta AJAX, ritorna JSON
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Autenticazione richiesta']);
            exit;
        }
        // redirect
        header('Location: ' . SITE_URL . $redirect);
        exit;
    }
}

function convalidaNumeri($num, $min, $max){
	$options = ['options'=>['min_range'=>$min, 'max_range'=>$max]];
	return(filter_var($num, FILTER_VALIDATE_INT, $options));
}
function convalidaTesto($text, $min, $max){
	return(mb_strlen($text) >= $min and mb_strlen($text) <= $max);
}
function resistenzaPassword($password){
	if(mb_strlen($password) >= 8 && preg_match('/[A-Z]/', $password) && preg_match('/[a-z]/', $password) && preg_match('/[0-9]/', $password) && preg_match('/[\'\/~`\!@#\$%\^&\*\(\)_\-\+=\{\}\[\]\|;:"\<\>,\.\?\\\]/', $password)){
		return true;
	}else{
		return false;
	}
}
function convertDate($data){
  $time = strtotime($data);
  $newFormat = date('d-m-Y',$time);
  echo $newFormat;
}

function cameraHasDateConflict(PDO $pdo, int $cameraId, string $periodoIn, string $periodoOut, ?int $excludePrenotazioneId = null): bool
{
    $sql = "SELECT 1
            FROM preno
            WHERE id_camera = :camera
              AND checked = 0
              AND giorno_in < :periodo_out
              AND giorno_out > :periodo_in";

    $params = [
        ':camera' => $cameraId,
        ':periodo_in' => $periodoIn,
        ':periodo_out' => $periodoOut,
    ];

    if ($excludePrenotazioneId !== null) {
        $sql .= " AND id_prenotazione <> :exclude_prenotazione";
        $params[':exclude_prenotazione'] = $excludePrenotazioneId;
    }

    $sql .= " LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->fetchColumn()) {
        return true;
    }

    $sqlInHome = "SELECT 1
                  FROM in_home
                  WHERE id_camera = :camera
                    AND giorno_in < :periodo_out
                    AND giorno_out > :periodo_in
                  LIMIT 1";

    $stmtInHome = $pdo->prepare($sqlInHome);
    $stmtInHome->execute([
        ':camera' => $cameraId,
        ':periodo_in' => $periodoIn,
        ':periodo_out' => $periodoOut,
    ]);

    return (bool) $stmtInHome->fetchColumn();
}

function syncCameraAvailability(PDO $pdo, int $cameraId): void
{
    $sql = "SELECT COUNT(*) FROM camere_occupate WHERE id_camOccupata = :id_camera";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_camera' => $cameraId]);

    $disponibilita = (int) $stmt->fetchColumn() > 0 ? 1 : 0;

    $sqlUpdate = "UPDATE camere SET disponibilita = :disponibilita WHERE id_camera = :id_camera";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':disponibilita' => $disponibilita,
        ':id_camera' => $cameraId,
    ]);
}

function replaceOccupancyPeriod(PDO $pdo, int $cameraId, string $oldPeriodoIn, string $oldPeriodoOut, string $newPeriodoIn, string $newPeriodoOut): void
{
    $sqlDelete = "DELETE FROM camere_occupate
                  WHERE id_camOccupata = :id_camera
                    AND day_in = :old_day_in
                    AND day_out = :old_day_out
                  LIMIT 1";
    $stmtDelete = $pdo->prepare($sqlDelete);
    $stmtDelete->execute([
        ':id_camera' => $cameraId,
        ':old_day_in' => $oldPeriodoIn,
        ':old_day_out' => $oldPeriodoOut,
    ]);

    $sqlInsert = "INSERT INTO camere_occupate (id_camOccupata, day_in, day_out)
                  VALUES (:id_camera, :day_in, :day_out)";
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([
        ':id_camera' => $cameraId,
        ':day_in' => $newPeriodoIn,
        ':day_out' => $newPeriodoOut,
    ]);
}

function getCurrentStayByCamera(PDO $pdo, int $cameraId): ?array
{
    $sql = "SELECT id_prenotazione, id_camera, giorno_in, giorno_out, tariffa
            FROM in_home
            WHERE id_camera = :id_camera
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_camera' => $cameraId]);

    $stay = $stmt->fetch(PDO::FETCH_ASSOC);

    return $stay ?: null;
}

function chargeDailyBbForStay(PDO $pdo, array $stay, ?string $date = null): bool
{
    $idPrenotazione = isset($stay['id_prenotazione']) ? (int) $stay['id_prenotazione'] : 0;
    $tariffa = isset($stay['tariffa']) ? (float) $stay['tariffa'] : null;

    if ($idPrenotazione <= 0 || $tariffa === null) {
        throw new InvalidArgumentException('Dati soggiorno non validi per l\'addebito BB.');
    }

    $chargeDate = $date ?: date('Y-m-d');

    $sqlCheck = "SELECT id
                 FROM tabella_pernottamento
                 WHERE id_prenotazione = :id_prenotazione
                   AND data = :data
                 LIMIT 1";
    $stmtCheck = $pdo->prepare($sqlCheck);
    $stmtCheck->execute([
        ':id_prenotazione' => $idPrenotazione,
        ':data' => $chargeDate,
    ]);

    if ($stmtCheck->fetchColumn()) {
        return false;
    }

    $sqlInsert = "INSERT INTO tabella_pernottamento (id, id_prenotazione, tariffa, data)
                  VALUES (NULL, :id_prenotazione, :tariffa, :data)";
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([
        ':id_prenotazione' => $idPrenotazione,
        ':tariffa' => $tariffa,
        ':data' => $chargeDate,
    ]);

    return true;
}

function getOccupiedStays(PDO $pdo): array
{
    $sql = "SELECT id_prenotazione, id_camera, cognome, nome, giorno_in, giorno_out, tariffa
            FROM in_home
            ORDER BY id_camera ASC";

    return pdoQuery($pdo, $sql)->fetchAll(PDO::FETCH_ASSOC);
}

function getDailyClosureCutoffTime(): string
{
    return '00:00';
}

function canRunDailyClosure(?DateTimeImmutable $now = null): bool
{
    $currentTime = $now ?: new DateTimeImmutable('now');
    $cutoffTime = getDailyClosureCutoffTime();
    $cutoff = new DateTimeImmutable($currentTime->format('Y-m-d') . ' ' . $cutoffTime . ':00');

    return $currentTime >= $cutoff;
}

function resolveTariffaIdForCamera(PDO $pdo, int $cameraId, string $giornoIn, $prezzo = null): ?int
{
    $sql = "SELECT t.id_tariffa
            FROM camere c
            JOIN tipologia tip ON tip.id_tipologia = c.id_tipologia
            JOIN posizione pos ON pos.id_posizione = c.id_posizione
            JOIN tariffa t
              ON t.descrizione_posizione = tip.descrizione_tipologia
             AND t.descrizione_tipologia = pos.descrizione_posizione
            WHERE c.id_camera = :id_camera
            ORDER BY
              CASE
                WHEN :giorno_in_1 BETWEEN t.`from` AND t.`to` AND :prezzo_1 IS NOT NULL AND t.prezzo = :prezzo_2 THEN 0
                WHEN :giorno_in_2 BETWEEN t.`from` AND t.`to` THEN 1
                WHEN :prezzo_3 IS NOT NULL AND t.prezzo = :prezzo_4 THEN 2
                ELSE 3
              END,
              t.`to` DESC,
              t.id_tariffa DESC
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_camera' => $cameraId,
        ':giorno_in_1' => $giornoIn,
        ':giorno_in_2' => $giornoIn,
        ':prezzo_1' => $prezzo,
        ':prezzo_2' => $prezzo,
        ':prezzo_3' => $prezzo,
        ':prezzo_4' => $prezzo,
    ]);

    $idTariffa = $stmt->fetchColumn();

    return $idTariffa ? (int) $idTariffa : null;
}

