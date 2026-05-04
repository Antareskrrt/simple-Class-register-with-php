<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aggiungi studente</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="header">
        <h1>Aggiungi Studente</h1>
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
    ?>

    <div class="container">
        <div class="card form-card">
            <h1 class="page-title">Aggiungi Nuovo Studente</h1>

            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); //funzione global lascia il post nello stesso file ?>"> 
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required>
                </div>
                <div class="form-group">
                    <label for="cognome">Cognome</label>
                    <input type="text" id="cognome" name="cognome" required>
                </div>
                <div class="form-group">
                    <label for="data_nascita">Data di nascita</label>
                    <input type="date" id="data_nascita" name="data_nascita" required>
                </div>
                <div class="form-group">
                    <label for="id_citta">Città</label>
                    <select name="id_citta" id="id_citta" required>
                        <option value="">Seleziona città...</option>
                        <option value="A449">Artena</option>
                        <option value="C390">Cave</option>
                        <option value="G699">Genazzano</option>
                        <option value="C858">Colleferro</option>
                        <option value="D945">Gavignano</option>
                        <option value="I573">Segni</option>
                        <option value="L639">Valmontone</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Aggiungi studente</button>
                    <a href="index.php" class="btn btn-secondary">Torna alla lista</a>
                </div>
            </form>
            
            <?php   
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nome = mysqli_real_escape_string($conn, $_POST['nome']);  //mysqli_real_escape_string prepara $*' stringa per la query
                $cognome = mysqli_real_escape_string($conn, $_POST['cognome']);
                $data_nascita = mysqli_real_escape_string($conn, $_POST['data_nascita']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $id_citta = mysqli_real_escape_string($conn, $_POST['id_citta']);

                $sql = "INSERT INTO studenti (nome, cognome, data_nascita, email, id_citta)
                VALUES ('$nome', '$cognome', '$data_nascita', '$email', '$id_citta')";

                if (mysqli_query($conn, $sql)) {
                    echo "<div class='message success'>Studente aggiunto con successo!</div>";
                } else {
                    echo "<div class='message error'>Errore: " . mysqli_error($conn) . "</div>";
                }
            }

            mysqli_close($conn);
            ?>
        </div>
    </div>
</body>
</html>