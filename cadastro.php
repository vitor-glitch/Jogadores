<html>
    <head>
        <title>.: Meu lindo site :.</title>
    
		<style>
			.imagemLogo{
				width:8%;
				height:12%;
			}
			
			.tituloSite{
				position:absolute;
				top:22px;
				font-size:44px;
				text-shadow:2px 2px #ff0000;
			}
		</style>
	</head>
	
    <body>
		<form method="post" action="jogadores.php">
			<label>>Nome do jogador: </label>
			<input type="text" name="nomejogador" id="nomejogador" size="20"><br />
		
			<label>>Posição do jogador: </label>
			<input type="text" name="posicao" id="posicao" size="20">
			<br>
			<center>
				<input type="submit" value="CADASTRAR"  />
			</center>
		</form>
	</body>
</html>