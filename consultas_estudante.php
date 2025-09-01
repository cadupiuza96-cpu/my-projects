<?php include_once 'includes/headerestudante.inc.php' ?>


<div class="row container">
<div class="col s12">    
<h5 class="light">Matriculas Consulta</h5><hr>

<table class="striped">

   

<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
						<img src="imagens/download (4).png" class="img-responsive" id="logo" alt="responsive image" width="180"><li >
              <h5><a href="login_tela_secretaria.php" class="dropdown-toggle" data-toggle="dropdown">Voltar Tela Principal <span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></h5> 
					</p>
					</div></legend>


<thead>


<tr>
   <th>Codigo</th>
   <th>Nome</th>
   <th>Nome do Pai</th>
   <th>Nome da Mae</th> 
   <th>Naturalidade</th>
   <th>Data de Nascimento</th>
   <th>Genero</th>
   <th>BI/Passaporte</th>
   <th>Data de Emissao</th>
   <th>Rua/Avenida/Bairro</th>
   <th>Numero da Rua/Avenida/Bairro</th> 
   <th>Telefone</th>
   <th>Classe</th>
   <th>Valor da Matricula</th> 
   <th>Status</th>  


</tr>
</thead>
<tbody>
<?php
  include_once 'read_estudante.php';
  ?>
  </tbody>
</table>
</div>
</div>

<?php include_once 'includes/footer_estudante.inc.php' ?>
