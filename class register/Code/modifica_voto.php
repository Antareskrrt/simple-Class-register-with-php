<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica Voto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="header">
        <h1>Modifica Voto</h1>
        <button class="logout-btn" onclick="if(confirm('Vuoi fare il logout?')) window.location.href='logout.php'">Logout</button>
    </div>

    <?php
    session_start();

    // Check if user is logged in
    if (!isset($_SESSION['logged_in'])) {
        header('Location: login.php');
        exit();
    }

    // 1. Connessione al database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "alunni_valutazioni";
    $conn = mysqli_connect($servername, $username, $password, $database);

    // Controllo connessione
    if (!$conn) {
        die("Connessione fallita: " . mysqli_connect_error());
    }

    // Get parameters
    $matricola = intval($_GET['matricola'] ?? 0);
    $data = $_GET['data'] ?? '';
    $codice = $_GET['codice'] ?? '';
    $tipo_prova = $_GET['tipo_prova'] ?? '';

    if ($matricola <= 0 || empty($data) || empty($codice) || empty($tipo_prova)) {
        echo "<div class='container'><div class='card'><p>Parametri non validi.</p>";
        echo "<a href='javascript:history.back()' class='btn btn-secondary'>Torna indietro</a></div></div>";
        mysqli_close($conn);
        exit();
    }

    // Get nome_materia
    $materia_query = "SELECT nome_materia FROM materie WHERE codice = '" . mysqli_real_escape_string($conn, $codice) . "'";
    $materia_result = mysqli_query($conn, $materia_query);
    if (mysqli_num_rows($materia_result) > 0) {
        $materia_row = mysqli_fetch_assoc($materia_result);
        $nome_materia = $materia_row['nome_materia'];
    } else {
        $nome_materia = $codice; // fallback if not found
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_voto = floatval($_POST['voto']);
        $update_query = "UPDATE valutazioni SET voto = $new_voto WHERE matricola = $matricola AND data = '" . mysqli_real_escape_string($conn, $data) . "' AND codice = '" . mysqli_real_escape_string($conn, $codice) . "' AND tipo_prova = '" . mysqli_real_escape_string($conn, $tipo_prova) . "'";
        if (mysqli_query($conn, $update_query)) {
            header("Location: studente_dettagli.php?matricola=$matricola");
            exit();
        } else {
            echo "<div class='container'><div class='card'><div class='message error'>Errore durante l'aggiornamento: " . mysqli_error($conn) . "</div></div></div>";
        }
    }

    // Query current values
    $query = "SELECT voto FROM valutazioni WHERE matricola = $matricola AND data = '" . mysqli_real_escape_string($conn, $data) . "' AND codice = '" . mysqli_real_escape_string($conn, $codice) . "' AND tipo_prova = '" . mysqli_real_escape_string($conn, $tipo_prova) . "'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) == 0) {
        echo "<div class='container'><div class='card'><p>Valutazione non trovata.</p>";
        echo "<a href='javascript:history.back()' class='btn btn-secondary'>Torna indietro</a></div></div>";
        mysqli_close($conn);
        exit();
    }
    $row = mysqli_fetch_assoc($result);
    $current_voto = $row['voto'];

    // Get student name
    $student_query = "SELECT nome, cognome FROM studenti WHERE matricola = $matricola";
    $student_result = mysqli_query($conn, $student_query);
    $student = mysqli_fetch_assoc($student_result);
    ?>

    <div class="container">
        <div class="card form-card">
            <h1 class="page-title">Modifica Voto</h1>
            <p style="text-align: center; margin-bottom: 24px; color: #6b7280;">
                <?php echo htmlspecialchars($student['nome'] . ' ' . $student['cognome']); ?> (Matricola: <?php echo $matricola; ?>)
            </p>

            <form method="post">
                <div class="form-group">
                    <label for="data">Data:</label>
                    <input type="text" id="data" name="data_display" value="<?php echo htmlspecialchars($data); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="codice">Materia:</label>
                    <input type="text" id="codice" name="codice_display" value="<?php echo htmlspecialchars($nome_materia); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="tipo_prova">Tipo Prova:</label>
                    <input type="text" id="tipo_prova" name="tipo_prova_display" value="<?php echo htmlspecialchars($tipo_prova); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="voto">Voto:</label>
                    <input type="number" id="voto" name="voto" value="<?php echo htmlspecialchars($current_voto); ?>" step="0.01" min="1" max="10" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Salva Modifiche</button>
                    <a href="studente_dettagli.php?matricola=<?php echo $matricola; ?>" class="btn btn-secondary">Annulla</a>
                </div>
            </form>
        </div>
    </div>

    <?php
    mysqli_close($conn);
    ?>
</body>
</html>