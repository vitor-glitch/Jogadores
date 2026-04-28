<html>
    <body>
		
		<?php
			// iniciar uma sessão
			session_start();
			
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

				$sql="SELECT `posicao_jogador`, `nome_jogador` FROM `jogadores`
					WHERE `nome_jogador` = '$nome_jogador'
					AND `posicao_jogador` = '$posicao_jogador';";
			

				$resultado = $conexao->query($sql);
				
				if($resultado->num_rows != 0)
				{
				$row = $resultado -> fetch_array();
                echo $row[1];
					exit();
				} else {
					
					$conexao -> close();
					//header('Location: index.php', true, 301);
				}
			}
		?>
	</body>
</html>