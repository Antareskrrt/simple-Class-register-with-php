<!DOCTYPE html>
<html lang="it">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Elenco alunni</title>
		<link rel="stylesheet" href="styles.css">
	</head>
	<body>
		<div class="header">
			<h1>Elenco Alunni</h1>
			<button class="logout-btn" onclick="if(confirm('Vuoi fare il logout?')) window.location.href='logout.php'">Logout</button>
		</div>

		<div class="container">

		<?php
		session_start();

		if (!isset($_SESSION['logged_in'])) {
			header('Location: login.php');
			exit();
		}
		

		$servername = "localhost";
		$username = "root";
		$password = "";
		$database = "alunni_valutazioni";
		$conn = mysqli_connect($servername, $username, $password, $database);

		if (!$conn) {
			die("Connessione fallita: " . mysqli_connect_error());
		}

		$delete_id = intval($_GET['delete_id'] ?? 0);  //intavl converte value in int, ?? altrimenti usa 0
		if ($delete_id > 0) {
			$delete_query = "DELETE FROM studenti WHERE matricola = $delete_id";
			if (mysqli_query($conn, $delete_query)) {
				header("Location: index.php");
			} else {
				echo "Errore durante la cancellazione: " . mysqli_error($conn);
			}
		}

		$id_citta_selezionata = $_POST['citta_id'] ?? '';

		// 4. Query per ottenere le città
		$sql = "SELECT id_citta, nome FROM citta";
		$risultato = mysqli_query($conn, $sql);
		?>

			<div class="filter-section">
				<form method="post" action="">
					<div class="form-group">
						<label for="citta_id">Seleziona la Città:</label>
						<select name="citta_id" id="citta_id">
							<option value="">-- Scegli una città --</option>
							<?php
							if (mysqli_num_rows($risultato) > 0) {
								while ($row = mysqli_fetch_assoc($risultato)) {
									$selected = ($id_citta_selezionata == $row['id_citta']) ? 'selected' : ''; //se $id_citta_selezionata == id_citta allora selected senno ''
									echo '<option value="' . $row['id_citta'] . '" ' . $selected . '>';  //mette nel value id_città e in caso selected
									echo htmlspecialchars($row['nome']);
									echo '</option>';
								}
							}
							?>
						</select>
					</div>
					<button type="submit" class="btn btn-primary">Filtra</button>
					<button type="button" class="btn btn-secondary" onclick="window.location.href='aggiungi_studente.php'">Aggiungi Studente</button>
				</form>
			</div>

			<div class="card">
			<?php
			$sql = "SELECT s.matricola, s.nome nome_studente, s.cognome cognome_studente, c.nome
			nome_citta, TIMESTAMPDIFF(YEAR, s.data_nascita, CURDATE()) as eta_studente
			FROM studenti s
			LEFT JOIN citta c
			ON c.id_citta = s.id_citta";

			if ($id_citta_selezionata) {
				$sql = $sql . " where c.id_citta='$id_citta_selezionata'";
			}

			$results = mysqli_query($conn, $sql);

			if (mysqli_num_rows($results) > 0) {
				echo "<div class='table-container'>";
				echo "<table>";
				echo "<thead><tr>";
				echo "<th> Nome</th>";
				echo "<th> Cognome</th>";
				echo "<th> Città</th>";
				echo "<th> Età</th>";
				echo "<th> Dettagli</th>";
				echo "<th> Cancella</th>";
				echo "</tr></thead>";
				echo "<tbody>";

				while ($row = mysqli_fetch_array($results)) {
					echo "<tr>";
					echo "<td>" . htmlspecialchars($row["nome_studente"]) . "</td>";
					echo "<td>" . htmlspecialchars($row["cognome_studente"]) . "</td>";
					echo "<td>" . htmlspecialchars($row["nome_citta"]) . "</td>";
					echo "<td>" . htmlspecialchars($row["eta_studente"]) . "</td>";
					echo "<td><a href='studente_dettagli.php?matricola=" . $row["matricola"] . "'>Visualizza</a></td>";
					echo "<td><a href='?delete_id=" . $row["matricola"] . "' onclick='return confirm(\"sicuro di cancellare? AZIONE IRREVERSIBILE\")'>Cancella</a></td>";
					echo "</tr>";
				}

				echo "</tbody></table></div>";
			} else {
				echo "<div class='empty-state'><p>Nessun studente trovato.</p></div>";
			}
			?>
			</div>
		</div>

		<?php
		mysqli_close($conn);
		?>
	</body>
</html>