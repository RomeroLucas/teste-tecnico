<?php
    foreach($postList["data"] as $post) {
?>
    <article class="post" aria-label="Publicação da rede social">
        <!-- Cabeçalho -->
        <div class="post-header">
            <div class="avatar" aria-hidden="true">
                <!-- Opcional: imagem do autor -->
                <!-- <img src="https://placekitten.com/200/200" alt="Avatar do autor" /> -->
            </div>
            <div class="author">
                <div class="author-name"><?= $post["author_name"] ?></div>
                <div class="author-meta">Rio de Janeiro • há <?= date('H:i', strtotime($post["publication_date"])) ?></div>
            </div>
        </div>

        <!-- Texto -->
        <div class="post-content">
        <p>
            <?= $post["content"] ?>
        </p>
        </div>

        <!-- Imagem opcional: remova este bloco se a publicação não tiver mídia -->
        <figure class="post-media">
        <img src="https://images.unsplash.com/photo-1550439062-609e1531270e?q=80&w=1200&auto=format&fit=crop"
                alt="Foto ilustrativa relacionada ao conteúdo da publicação" />
        </figure>

        <!-- Ações -->
        <div class="post-actions" role="group" aria-label="Ações da publicação">
            <div class="actions-left">
                <button class="btn btn-like" id="likeBtn" aria-pressed="false" aria-label="Curtir">
                <!-- Ícone de like -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M7 11V21H19.3C20.8 21 22 19.8 22 18.3V11H13.9L15 6.5C15.3 5.2 14.4 4 13.1 4H12.5C11.8 4 11.2 4.4 11 5L9.5 9.5L7 11Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7 11H4C2.9 11 2 11.9 2 13V19C2 20.1 2.9 21 4 21H7" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Curtir</span>
                <span class="count" id="likeCount">12</span>
                </button>

                <button class="btn btn-dislike" id="dislikeBtn" aria-pressed="false" aria-label="Não curtir">
                <!-- Ícone de dislike -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M17 13V3H4.7C3.2 3 2 4.2 2 5.7V13H10.1L9 17.5C8.7 18.8 9.6 20 10.9 20H11.5C12.2 20 12.8 19.6 13 19L14.5 14.5L17 13Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M17 13H20C21.1 13 22 12.1 22 11V5C22 3.9 21.1 3 20 3H17" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Não curtir</span>
                <span class="count" id="dislikeCount">2</span>
                </button>
            </div>

            <div class="actions-right">
                <a class="btn" href="#comentarios" aria-label="Ver comentários">
                <!-- Ícone de comentários -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M21 15C21 16.6569 19.6569 18 18 18H8L3 21V6C3 4.34315 4.34315 3 6 3H18C19.6569 3 21 4.34315 21 6V15Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Comentários</span>
                </a>
            </div>
        </div>
    </article>
<?php
    }
?>



<script>
    const likeBtn = document.getElementById('likeBtn');
    const dislikeBtn = document.getElementById('dislikeBtn');
    const likeCountEl = document.getElementById('likeCount');
    const dislikeCountEl = document.getElementById('dislikeCount');

    let liked = false;
    let disliked = false;
    let likeCount = parseInt(likeCountEl.textContent, 10);
    let dislikeCount = parseInt(dislikeCountEl.textContent, 10);

    function updateAria(btn, active) {
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    }

    likeBtn.addEventListener('click', () => {
      if (!liked) {
        likeBtn.classList.add('active');
        likeCountEl.textContent = ++likeCount;
        liked = true;
        updateAria(likeBtn, true);

        if (disliked) {
          dislikeBtn.classList.remove('active');
          dislikeCountEl.textContent = --dislikeCount;
          disliked = false;
          updateAria(dislikeBtn, false);
        }
      } else {
        likeBtn.classList.remove('active');
        likeCountEl.textContent = --likeCount;
        liked = false;
        updateAria(likeBtn, false);
      }
    });

    dislikeBtn.addEventListener('click', () => {
      if (!disliked) {
        dislikeBtn.classList.add('active');
        dislikeCountEl.textContent = ++dislikeCount;
        disliked = true;
        updateAria(dislikeBtn, true);

        if (liked) {
          likeBtn.classList.remove('active');
          likeCountEl.textContent = --likeCount;
          liked = false;
          updateAria(likeBtn, false);
        }
      } else {
        dislikeBtn.classList.remove('active');
        dislikeCountEl.textContent = --dislikeCount;
        disliked = false;
        updateAria(dislikeBtn, false);
      }
    });

</script>