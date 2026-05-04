<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aggiungi Voto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="header">
        <h1>Aggiungi Voto</h1>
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

    // Get matricola from GET
    $matricola = intval($_GET['matricola'] ?? 0);
    if ($matricola <= 0) {
        echo "<div class='container'><div class='card'><p>Matricola non valida.</p>";
        echo "<a href='index.php' class='btn btn-secondary'>Torna alla lista</a></div></div>";
        mysqli_close($conn);
        exit();
    }

    // Get student name
    $student_query = "SELECT nome, cognome FROM studenti WHERE matricola = $matricola";
    $student_result = mysqli_query($conn, $student_query);
    if (mysqli_num_rows($student_result) == 0) {
        echo "<div class='container'><div class='card'><p>Studente non trovato.</p>";
        echo "<a href='index.php' class='btn btn-secondary'>Torna alla lista</a></div></div>";
        mysqli_close($conn);
        exit();
    }
    $student = mysqli_fetch_assoc($student_result);

    // Get list of materie for dropdown
    $materie_query = "SELECT codice, nome_materia FROM materie ORDER BY nome_materia";
    $materie_result = mysqli_query($conn, $materie_query);
    $materie = [];
    while ($row = mysqli_fetch_assoc($materie_result)) {
        $materie[] = $row;
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = $_POST['data'] ?? '';
        $codice = $_POST['codice'] ?? '';
        $tipo_prova = $_POST['tipo_prova'] ?? '';
        $voto = floatval($_POST['voto'] ?? 0);

        if (empty($data) || empty($codice) || empty($tipo_prova) || $voto <= 0) {
            echo "<div class='container'><div class='card'><div class='message error'>Per favore, compila tutti i campi correttamente.</div></div></div>";
        } else {
            $insert_query = "INSERT INTO valutazioni (matricola, data, codice, tipo_prova, voto) VALUES ($matricola, '" . mysqli_real_escape_string($conn, $data) . "', '" . mysqli_real_escape_string($conn, $codice) . "', '" . mysqli_real_escape_string($conn, $tipo_prova) . "', $voto)";
            if (mysqli_query($conn, $insert_query)) {
                header("Location: studente_dettagli.php?matricola=$matricola");
                exit();
            } else {
                echo "<div class='container'><div class='card'><div class='message error'>Errore durante l'inserimento: " . mysqli_error($conn) . "</div></div></div>";
            }
        }
    }

    mysqli_close($conn);
    ?>

    <div class="container">
        <div class="card form-card">
            <h1 class="page-title">Aggiungi Voto</h1>
            <p style="text-align: center; margin-bottom: 24px; color: #6b7280;">
                <?php echo htmlspecialchars($student['nome'] . ' ' . $student['cognome']); ?> (Matricola: <?php echo $matricola; ?>)
            </p>

            <form method="post">
                <div class="form-group">
                    <label for="data">Data:</label>
                    <input type="date" id="data" name="data" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="codice">Materia:</label>
                    <select id="codice" name="codice" required>
                        <option value="">Seleziona materia...</option>
                        <?php foreach ($materie as $materia): ?>
                            <option value="<?php echo htmlspecialchars($materia['codice']); ?>">
                                <?php echo htmlspecialchars($materia['nome_materia']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tipo_prova">Tipo Prova:</label>
                    <select id="tipo_prova" name="tipo_prova" required>
                        <option value="">Seleziona tipo prova...</option>
                        <option value="scritto">Scritto</option>
                        <option value="orale">Orale</option>
                        <option value="pratico">Pratico</option>
                        <option value="grafico">Grafico</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="voto">Voto:</label>
                    <input type="number" id="voto" name="voto" step="0.01" min="1" max="10" placeholder="Es: 7.50" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-success">Aggiungi Voto</button>
                    <a href="studente_dettagli.php?matricola=<?php echo $matricola; ?>" class="btn btn-secondary">Annulla</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>