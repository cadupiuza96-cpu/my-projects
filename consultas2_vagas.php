<?php include_once 'includes/headerestudante.inc.php' ?>



<div class="row container">
<div class="col s12">    
<h5 class="light">Vagas Consulta</h5><hr>

<table class="striped">

   

<div class="panel-body"> 
					<div align="center">
					<p class="clearfix">
						<img src="imagens/download (4).png" class="img-responsive" id="logo" alt="responsive image" width="180">
            <h5><a href="login_tela_estudante.php" class="dropdown-toggle" data-toggle="dropdown">Voltar<span class="caret"></span><span style="font-size:16px;" class="pull-right hidden-xs showopacity glyphicon glyphicon-user"></span></a></h5> 
					</p>
					</div></legend>

          <thead>
  <tr>
    <th>Codigo Vagas</th>
    <th>Nome</th>
   <th>Data da Vaga</th>
   <th>Telefone</th>
   <th>Classe</th> 
   <th>Numero da Vaga</th>
  </tr>
  
</thead>
<tbody>
  
<?php
  include_once 'read2_vagas.php';
  
  ?>
  
  </tbody>
</table>
</div>
</div>

<?php include_once 'includes/footer_vagas.inc.php' ?>
