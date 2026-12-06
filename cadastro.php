<?php
require_once __DIR__ . "/config.php";
$pagina = "cadastro";
$titulo = "Cadastro de Moradores";
$heroTitulo = "Cadastro de moradores";
$heroTexto  = "Preencha os dados abaixo para fazer parte da associação.";
$scriptJs   = "js/validacao.js";
include __DIR__ . "/includes/cabecalho.php";

$m = []; $erros = []; $acao = "#"; $textoBotao = "Cadastrar morador"; $comFoto = false; $voltar = "index.php";
?>
  <section class="secao">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
          <div id="mensagem_sucesso" class="alert alert-success d-none" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Cadastro validado com sucesso!</strong> Todos os dados foram preenchidos corretamente.
          </div>
          <?php include __DIR__ . "/includes/form_morador.php"; ?>
        </div>
      </div>
    </div>
  </section>
<?php include __DIR__ . "/includes/rodape.php"; ?>
