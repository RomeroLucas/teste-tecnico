<style>
    form {
        display: flex;
        flex-direction: column;
        gap: 4px;
        box-shadow: 1px 1px 20px rgba(0,0,0,0.5);
        border-radius: 8px;
        padding: 12px;
    }
</style>
<div>
    <form action="" method="post">
        <input type="hidden" name="publiForm" value="true">
        <div class="form-group">
            <textarea name="description" id="description" class="form-control" placeholder="No que está pensando?" required></textarea>
        </div>
        <div class="form-group">
            <label for="image">Imagem</label>
            <input type="file" name="image" id="image" class="form-control" placeholder="Imagem">
        </div>
        <button type="submit" class="btn btn-primary">Publicar</button>
    </form>
</div>