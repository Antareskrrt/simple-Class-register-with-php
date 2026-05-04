<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dettagli Studente</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="header">
        <h1> Dettagli Studente</h1>
        <button class="logout-btn" onclick="if(confirm('Vuoi fare il logout?')) window.location.href='logout.php'">Logout</button>
    </div>

    <?php
    session_start();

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

    $matricola = intval($_GET['matricola'] ?? 0);
    if ($matricola <= 0) {
        echo "<div class='container'><div class='card'><p>Matricola non valida.</p>";
        echo "<a href='index.php' class='btn btn-secondary'>Torna alla lista</a></div></div>";
        mysqli_close($conn);
        exit();
    }

    if (isset($_POST['delete_grade'])) {
        $delete_data = $_POST['delete_data'] ?? '';
        $delete_codice = $_POST['delete_codice'] ?? '';
        $delete_tipo = $_POST['delete_tipo'] ?? '';
        
        if (!empty($delete_data) && !empty($delete_codice) && !empty($delete_tipo)) {
            $delete_query = "DELETE FROM valutazioni WHERE matricola = $matricola AND data = '" . mysqli_real_escape_string($conn, $delete_data) . "' AND codice = '" . mysqli_real_escape_string($conn, $delete_codice) . "' AND tipo_prova = '" . mysqli_real_escape_string($conn, $delete_tipo) . "'";
            mysqli_query($conn, $delete_query);
        }
        header("Location: studente_dettagli.php?matricola=$matricola");
        exit();
    }

    $query_studente = "SELECT nome, cognome FROM studenti WHERE matricola = $matricola";
    $student_result = mysqli_query($conn, $query_studente);
    if (mysqli_num_rows($student_result) == 0) {
        echo "<div class='container'><div class='card'><p>Studente non trovato.</p>";
        echo "<a href='index.php' class='btn btn-secondary'>Torna alla lista</a></div></div>";
        mysqli_close($conn);
        exit();
    }
    $student = mysqli_fetch_assoc($student_result);
    ?>

    <div class="container">
        <div class="student-info">
            <h2><?php echo htmlspecialchars($student['nome']) . " " . htmlspecialchars($student['cognome']); ?></h2>
            <p>Matricola: <?php echo $matricola; ?></p>
        </div>

        <div class="card">
            <h2>Valutazioni</h2>
            <?php
            // Query valutazioni
            $valutazioni_query = "SELECT v.data, v.codice, m.nome_materia, v.tipo_prova, v.voto FROM valutazioni v LEFT JOIN materie m ON v.codice = m.codice WHERE v.matricola = $matricola ORDER BY v.data DESC";
            $valutazioni_result = mysqli_query($conn, $valutazioni_query);

            if (mysqli_num_rows($valutazioni_result) > 0) {
                echo "<div class='table-container'>";
                echo "<table>";
                echo "<thead><tr>";
                echo "<th>Data</th>";
                echo "<th>Materia</th>";
                echo "<th>Tipo Prova</th>";
                echo "<th>Voto</th>";
                echo "<th>Azioni</th>";
                echo "</tr></thead>";
                echo "<tbody>";
                while ($row = mysqli_fetch_assoc($valutazioni_result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['data']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nome_materia']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tipo_prova']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['voto']) . "</td>";
                    echo "<td class='action-btns'>";
                    echo "<a href='modifica_voto.php?matricola=" . $matricola . "&data=" . urlencode($row['data']) . "&codice=" . urlencode($row['codice']) . "&tipo_prova=" . urlencode($row['tipo_prova']) . "' class='action-btn edit'>Modifica</a>";
                    echo "<form method='post' style='display:inline;' onsubmit=\"return confirm('Sei sicuro di voler eliminare questo voto?')\">";
                    echo "<input type='hidden' name='delete_grade' value='1'>";
                    echo "<input type='hidden' name='delete_data' value='" . htmlspecialchars($row['data']) . "'>";
                    echo "<input type='hidden' name='delete_codice' value='" . htmlspecialchars($row['codice']) . "'>";
                    echo "<input type='hidden' name='delete_tipo' value='" . htmlspecialchars($row['tipo_prova']) . "'>";
                    echo "<button type='submit' class='action-btn delete' style='border:none;cursor:pointer;'>Elimina</button>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody></table></div>";
            } else {
                echo "<div class='empty-state'><p>Nessuna valutazione trovata per questo studente.</p></div>";
            }
            ?>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn btn-secondary">Torna alla lista</a>
            <a href="aggiungi_voto.php?matricola=<?php echo $matricola; ?>" class="btn btn-success">Aggiungi Voto</a>
        </div>
    </div>

    <?php
    mysqli_close($conn);
    ?>
</body>
</html>