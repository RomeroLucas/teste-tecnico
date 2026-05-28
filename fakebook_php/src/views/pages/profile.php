<?php
    // $profilke are loaded in controller
    $profile = reset($profile["data"]);
?>
<main>
    <div class="post-header">
        <div class="avatar" aria-hidden="true">
            <!-- Opcional: imagem do autor -->
            <!-- <img src="https://placekitten.com/200/200" alt="Avatar do autor" /> -->
        </div>
        <div class="author">
            <div class="author-name"><?= $profile["name"] ?></div>
            <div class="author-meta">Rio de Janeiro • desde <?= date('m/Y', strtotime($profile["created_at"])) ?></div>
        </div>
    </div>

    <?php
        if(!isset($friendshipStatus["success"]) && $_SESSION['user_id'] != $_GET['id']) {
    ?>
        <form action="" method="post">
            <div class="form-group">
                <input type="hidden" name="send_invitation" value="true">
                <input type="hidden" name="friend_id" value="<?= $_GET['id'] ?>">
                <button class="btn btn-primary">Adicionar amizade</button>
            </div>
        </form>
    <?php
        }
    ?>

    <?php
        if(isset($friendshipStatus["success"]) && $friendshipStatus['data'][0]['receiver_id'] == $_SESSION['user_id'] && $friendshipStatus['data'][0]["status"] == 'pending') {
    ?>
        <form action="" method="post">
            <div class="form-group">
                <input type="hidden" name="response_invitation" value="true">
                <input type="hidden" name="friend_id" value="<?= $_GET['id'] ?>">
                <input type="hidden" name="friend_status">
                <button class="btn btn-primary" name="friend_accept" value="true">Aceitar amizade</button>
                <button class="btn btn-danger" name="friend_reject" value="true">Rejeitar amizade</button>
            </div>
        </form>
    <?php
        }
    ?>

    <?php 
        if($isEditable) include_once ROOT_PATH . '/src/views/form_edit_perfil.php';

        include_once ROOT_PATH . '/src/views/publi_list.php';
    ?>
</main>