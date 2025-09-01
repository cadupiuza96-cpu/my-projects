<!DOCTYPE html>
<html lang="pt">
    <head>
		<meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
		<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>Sistema Escolar</title>
        <meta name="description" content="Login" />
        <meta name="keywords" content="Login" />
        <meta name="author" content="Haggy Tomas Manjolo" />
        
		<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-theme.min.css" rel="stylesheet">
    <link href="bootstrap/css/theme.css" rel="stylesheet">
	<link href="bootstrap/manjolo.css" rel="stylesheet">
    <script src="bootstrap/js/ie-emulation-modes-warning.js"></script>
        <script src="js/modernizr.custom.63321.js"></script>
		<style>	
  body {
background-color: aqua;

  }
</style>
    <title>Registrar</title>
</head>
<body role="document" background="pics/bg.GIF">
        <div class="container">
          
        <div class="col-xs-12  col-lg-4 col-lg-offset-4 col-md-4 col-md-offset-4  col-sm-6 col-sm-offset-3" >
			<br>
			<section class="main"> 
				
				 	<div class="panel panel-table">
				 		<p class="clearfix">	
							<div  class="panel-primary panel-heading text-center"  class="panel-title "  >Sistema de Gestão Escolar>
						</p>

					</div>
					<div class="panel-body"> 
					<div align="center">
				
					</div>
					<p class="clearfix" style="color: red"></p>
			  
 

    <form method="post" action="register_process.php">
    <h1> <label for="usuario">Usuario:</label></h1> 
        <input type="text" id="usuario" name="usuario" required></h>
        
        <h1><label for="senha">Senha:</label></h1>
        <input type="senha" id="senha" name="senha" required>
        
        <h1><input type="submit" value="Registrar"  class="st"></h1>
        
    <h1><li><a href="login.php"class="dropdown-toggle" data-toggle="dropdown">Voltar<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li></h1> 
    </form>
</body>
</html>
