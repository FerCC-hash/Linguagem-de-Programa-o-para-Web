<?php
require_once(__DIR__ . "/../../controller/ArteController.php");

//Buscar as obras -> origem: base de dados
$arteCont = new ArteController();
$obras = $arteCont->listar();

//Inclui o cabeçalho da página
require_once(__DIR__ . "/../include/header.php");
require_once(__DIR__ . "/../include/menu.php");
?>

<h3>Listagem de obras de arte</h3>

<a href="inserir.php" class="btn btn-primary">Inserir</a>

<table class="table table-striped table-hover mt-3 align-middle">
    <tr>
        <th>Imagem</th>
        <th>Título</th>
        <th>Tipo</th>
        <th>Autor</th>
        <th>Data de publicação</th>
        <th>Período histórico</th>
        <th></th>
        <th></th>
    </tr>

    <?php foreach($obras as $a): ?>
        <tr>
            <td>
                <?php if($a->getLinkImagem()): ?>
                    <img src="<?= htmlspecialchars($a->getLinkImagem()) ?>" alt="Imagem da obra"
                        style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
                <?php else: ?>
                    <span class="text-muted">Sem imagem</span>
                <?php endif; ?>
            </td>
            <td><?= $a->getTitulo() ?: '<span class="text-muted">Obra sem título</span>' ?></td>
            <td><?= $a->getTipoArteDesc() ?: '<span class="text-muted">Não informado</span>' ?></td>
            <td><?= $a->getNomeAutor() ?: '<span class="text-muted">Não informado</span>' ?></td>
            <td><?= $a->getDataPublicacao() ?: '<span class="text-muted">Não informado</span>' ?></td>
            <td><?= $a->getPeriodoHistoricoDesc() ?: '<span class="text-muted">Não informado</span>' ?></td>
            <td>
                <a href="alterar.php?id=<?= $a->getId() ?>">
                    <img src="../../img/btn_editar.png" alt="Editar">
                </a>    
            </td>
            <td>
                <a href="excluir.php?id=<?= $a->getId() ?>"
                    onclick="return confirm('Confirma a exclusão?');" >
                    <img src="../../img/btn_excluir.png" alt="Excluir">
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

    <?php if(empty($obras)): ?>
        <tr>
            <td colspan="8" class="text-center text-muted">Nenhuma obra cadastrada ainda.</td>
        </tr>
    <?php endif; ?>

</table>


<?php
//Inclui o rodapé da página
require_once(__DIR__ . "/../include/footer.php");
?>
