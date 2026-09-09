<?php
require_once(__DIR__ . "/util/config.php");

require_once(__DIR__ . "/view/include/header.php");
require_once(__DIR__ . "/view/include/menu.php");
?>


<div class="row mt-3 justify-content-center">
    <div class="col-3">
        <div class="card text-center">
            <img class="card-image-top mx-auto"
                src="img/card_artes.svg"
                style="max-width: 200px; height: auto;" />

            <div class="card-body">
                <h5 class="card-title">Obras de Arte</h5>
            </div>

            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <a href="<?= BASE_URL ?>/view/artes/listar.php" 
                            class="card-link">
                        Listagem de Obras de Arte</a>
                </li>
            </ul>
        </div>
    </div>
</div>


<?php
require_once(__DIR__ . "/view/include/footer.php");
?>
