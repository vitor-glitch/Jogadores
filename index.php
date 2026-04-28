<html>
    <head>
        <title>Meu simples site...</title>

    </head>

	<style>
		.divLogin{
			border: 1px solid #969696;
			width: 15%;
			position: absolute;
			right: 3%;
		}
	</style>
	
    <body>

		<div class="divLogin">
			<form method="post" action="verificalogin.php">
				<label>>Nome do jogador: </label>
				<input type="text" name="nomejogador" id="nomejogador" size="20"><br />
				
				<label>>posição do jogador: </label>
				<input type="text" name="posicao" id="posicao" size="20">
				<br>
				<center>
					<input type="submit" value="LOGAR"  />
				</center>
			</form>
		</div>

	<center>
		<a href="cadastro.php">Cadastrar</a>
	</center>

    </body>
</html>