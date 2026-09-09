<?php
require_once(__DIR__ . "/../../model/Arte.php");
require_once(__DIR__ . "/../include/header.php");
require_once(__DIR__ . "/../include/menu.php");

$naoSeiMarcado = $arte && $arte->getNaoSeiInformacoes() == 'S';
?>

<h3><?= $arte && $arte->getId() > 0 ? "Alterar" : "Inserir" ?> obra de arte</h3>

<div class="row">

    <div class="col-8">

        <!-- Botão / opção "Não sei as informações" -->
        <div class="alert alert-secondary d-flex align-items-center justify-content-between">
            <div>
                <strong>Não sabe o autor, o tipo, a data ou o período da obra?</strong><br>
                <small>Marque a opção abaixo e cadastre apenas a foto e um textinho descrevendo a obra.</small>
            </div>
            <div class="form-check form-switch ms-3">
                <input class="form-check-input" type="checkbox" role="switch"
                    id="chkNaoSei" onchange="alternarModoNaoSei()"
                    <?= $naoSeiMarcado ? 'checked' : '' ?>>
                <label class="form-check-label" for="chkNaoSei">Não sei as informações</label>
            </div>
        </div>

        <form action="" method="POST">

            <!-- Campos completos da obra (ocultados no modo "não sei") -->
            <div id="blocoCompleto">

                <div>
                    <label for="txtTitulo" class="form-label">Título da obra: </label>
                    <input type="text" id="txtTitulo" name="titulo" 
                        placeholder="Informe o título da obra" 
                        class="form-control"
                        value="<?= $arte ? $arte->getTitulo() : '' ?>">
                </div>

                <div class="mt-2">
                    <label for="selTipoArte" class="form-label">Tipo da arte: </label>
                    <select name="tipo_arte" id="selTipoArte" class="form-select">
                        <option value="">----Selecione-----</option>
                        <?php foreach(Arte::TIPOS as $chave => $desc): ?>
                            <option value="<?= $chave ?>"
                                <?= $arte && $arte->getTipoArte() == $chave ? 'selected' : '' ?>>
                                <?= $desc ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mt-2">
                    <label for="txtAutor" class="form-label">Nome do autor: </label>
                    <input type="text" id="txtAutor" name="nome_autor" 
                        placeholder="Informe o nome do autor" class="form-control"
                        value="<?= $arte ? $arte->getNomeAutor() : '' ?>">
                </div>

                <div class="mt-2">
                    <label for="txtDataPub" class="form-label">Data de publicação: </label>
                    <input type="text" id="txtDataPub" name="data_publicacao" 
                        placeholder="Ex: 1503, c. 1200 a.C., século XVII..." class="form-control"
                        value="<?= $arte ? $arte->getDataPublicacao() : '' ?>">
                </div>

                <div class="mt-2">
                    <label for="selPeriodo" class="form-label">Período histórico: </label>
                    <select name="periodo_historico" id="selPeriodo" class="form-select">
                        <option value="">----Selecione-----</option>
                        <?php foreach(Arte::PERIODOS as $chave => $desc): ?>
                            <option value="<?= $chave ?>"
                                <?= $arte && $arte->getPeriodoHistorico() == $chave ? 'selected' : '' ?>>
                                <?= $desc ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">
                        Se não conseguir identificar o período, ou a obra não se encaixar em nenhum,
                        selecione "Não sei o período".
                    </small>
                </div>

            </div> <!-- Fim blocoCompleto -->

            <!-- Campos sempre opcionais: imagem e descrição -->
            <div class="mt-3">
                <label for="txtImagem" class="form-label">
                    Link da imagem da obra <span class="text-muted">(opcional)</span>:
                </label>
                <input type="url" id="txtImagem" name="link_imagem" 
                    placeholder="https://..." class="form-control"
                    value="<?= $arte ? $arte->getLinkImagem() : '' ?>">
            </div>

            <div class="mt-2">
                <label for="txtDescricao" class="form-label">
                    Descrição da obra <span class="text-muted">(opcional, até 150 palavras)</span>:
                </label>
                <textarea id="txtDescricao" name="descricao" rows="5" class="form-control"
                    placeholder="Escreva um textinho sobre a obra..."
                    oninput="atualizarContadorPalavras()"><?= $arte ? $arte->getDescricao() : '' ?></textarea>
                <small id="contadorPalavras" class="text-muted">0 / 150 palavras</small>
            </div>

            <div>
                <input type="hidden" name="id" 
                    value="<?= $arte ? $arte->getId() : 0 ?>">
                <input type="hidden" name="nao_sei_informacoes" id="hdnNaoSei"
                    value="<?= $naoSeiMarcado ? 'S' : 'N' ?>">
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-success">Gravar</button>
            </div>
        </form>

    </div> <!-- Fim div-col -->

    <div class="col-4">
        <?php if($msgErro): ?>
            <div class="alert alert-danger mt-3">
                <?= $msgErro ?>
            </div>
        <?php endif; ?>
    </div> <!-- Fim div-col -->

</div> <!-- Fim div-row -->

<a href="listar.php" class="btn btn-outline-secondary mt-3">Voltar</a>

<script>
    function alternarModoNaoSei() {
        const marcado = document.getElementById('chkNaoSei').checked;
        const bloco = document.getElementById('blocoCompleto');
        const campos = bloco.querySelectorAll('input, select');

        bloco.style.display = marcado ? 'none' : 'block';

        //Quando marcado, limpa os campos completos (autor, tipo, data, período, título)
        //para deixar claro que só a foto e a descrição serão usadas
        if(marcado) {
            campos.forEach(c => c.value = '');
        }

        document.getElementById('hdnNaoSei').value = marcado ? 'S' : 'N';
    }

    function atualizarContadorPalavras() {
        const texto = document.getElementById('txtDescricao').value.trim();
        const qtd = texto.length ? texto.split(/\s+/).length : 0;
        const contador = document.getElementById('contadorPalavras');

        contador.textContent = qtd + " / 150 palavras";
        contador.classList.toggle('text-danger', qtd > 150);
        contador.classList.toggle('text-muted', qtd <= 150);
    }

    //Aplica o estado correto ao carregar a página (ex: ao editar uma obra já marcada)
    document.addEventListener('DOMContentLoaded', () => {
        if(document.getElementById('chkNaoSei').checked)
            document.getElementById('blocoCompleto').style.display = 'none';

        atualizarContadorPalavras();
    });
</script>

<?php
require_once(__DIR__ . "/../include/footer.php");
?>
