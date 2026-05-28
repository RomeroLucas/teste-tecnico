<main>
    <form action="" method="post">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Senha" required>
        </div>
        <button type="submit"  class="btn btn-primary">Entrar</button>
        <button onclick="event.preventDefault(); ajax.request('login.php');" type="submit" class="btn btn-primary">Entrar com Api</button>  
    </form>
</main>