<?php

?>
<div class="form-group">
    <label>Pessoas que talvez você conheça</label>
</div>
<section class="stories" aria-label="Stories de usuários">
    <?php
        if(isset($accountList["success"])) {
            foreach($accountList["data"] as $account) {
    ?>
        <div class="story">
            <a href="index.php?p=perfil&id=<?= $account["id"] ?>">
            <div class="ring">
                <div class="avatar">
                <img src="https://images.unsplash.com/photo-1542909168-47e2b9e7c381?q=80&w=200&auto=format&fit=crop" alt="Foto de dev.marcus" />
                </div>
            </div>
            <div class="username"><?= $account["name"] ?></div>
            </a>
        </div>
    <?php
            }
        }
    ?>
</section>

