<form action="" method="post">
    <h3>Editar perfil</h3>
    <input type="hidden" name="editProfileForm" value="true">
    <div class="form-group">
        <label for="email">Email</label>
        <input value="<?= $profile["email"] ?>" type="email" name="email" id="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="form-group">
        <label for="name">Nome</label>
        <input value="<?= $profile["name"] ?>" type="text" name="name" id="name" class="form-control" placeholder="Nome" required>
    </div>
    <button type="submit" class="btn btn-primary">Salvar</button>
</form>

<form action="" method="post">
    <h3>Alterar senha</h3>
    <input type="hidden" name="editPasswordForm" value="true">
    <div class="form-group">
        <label for="password">Senha</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Senha" required>
    </div>

    <div class="form-group">
        <label for="password_confirmation">Confirmar senha</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirmar senha" required>
    </div>
    <button type="submit" class="btn btn-primary">Alterar senha</button>
</form>

<script>
    let password = document.getElementById('password');
    let passwordConfirmation = document.getElementById('password_confirmation');

    password.addEventListener('input', () => {
        passwordConfirmation.setAttribute('required', password.value.length > 0);
    });

    passwordConfirmation.addEventListener('input', () => {
        password.setAttribute('required', passwordConfirmation.value.length > 0);
        if(password.value.length > 0 && passwordConfirmation.value.length > 0 && password.value !== passwordConfirmation.value) {
            passwordConfirmation.setCustomValidity('As senhas não coincidem');
        } else {
            passwordConfirmation.setCustomValidity('');
        }
    });
</script>