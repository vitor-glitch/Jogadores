<html>	
    <body>
		<?php
			$hostname = "127.0.0.1";
			$user = "root";
			$password = "";
			$database = "jogadores";
		
			$conexao = new mysqli($hostname,$user,$password,$database);

			if ($conexao -> connect_errno) {
				echo "Failed to connect to MySQL: " . $conexao -> connect_error;
				exit();
			} else {
				// Evita caracteres especiais (SQL Inject)
				$nome_jogador = $conexao -> real_escape_string($_POST['nome_jogador']);
				$posicao_jogador = $conexao -> real_escape_string($_POST['posicao_jogador']);

				$sql = "INSERT INTO `jogadores`.`jogadores`
							(`nome_jogador`,  `posicao_jogador`)
						VALUES
							('".$nome_jogador."', '".$posicao_jogador."');";

				$resultado = $conexao->query($sql);
echo $sql;
				$conexao -> close();
				//header('Location: index.php', true, 301);
			}
		?>
	</body>
</html>