<?php
	session_start();
?>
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
background-color: yellowgreen;

  }
</style>

		
    </head>
    <body role="document" background="pics/bg.GIF">
        <div class="container">
			
  
   <!-- coluna de Espacamento  a esquerda-->
   
	    
        <div class="col-xs-12  col-lg-4 col-lg-offset-4 col-md-4 col-md-offset-4  col-sm-6 col-sm-offset-3" >
			<br>
			<section class="main"> 
				<form class="form-2" method="post" action="login_estudante_process.php" >
				 	<div class="panel panel-table">
				 		<p class="clearfix">	
							<div  class="panel-primary panel-heading text-center" ><H2 class="panel-title "  >Sistema de Gestão Escolar</H2>
						</p>

					</div>
					<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
						</p>
					</div>
					<p>
                  <h3>  <li><a href="navbar_estudante.php" class="dropdown-toggle" data-toggle="dropdown">Cadastrar Matricula<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li></h3>
  <h3><li><a href="upload_estudante.html" class="dropdown-toggle" data-toggle="dropdown">Upload Matricula<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li></h3>
                  <h3><li><a href="pesquisa2_estudante.html" class="dropdown-toggle" data-toggle="dropdown">Pesquisa Matricula<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li></h3>
  <h3><li><a href="login_principal.php" class="dropdown-toggle" data-toggle="dropdown">Logout <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></li></h3>

                
					
                        <p class="clearfix">   
						
					</p>
                    
					
                </form>
</body>
</html>
