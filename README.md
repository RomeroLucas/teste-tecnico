# Teste Técnico

Este repositório contém dois projetos separados:

- `back/` — API em .NET (.NET 8) consumindo MySQL
- `fakebook_php/` — frontend PHP independente

## Requisitos

- .NET SDK 8.x
- PHP 8.x
- MySQL / MariaDB
- Navegador web

## Banco de dados

O projeto usa MySQL na porta `3307` com o banco de dados `fakebook`.

Configurações atuais:

- Host: `localhost`
- Porta: `3307`
- Banco: `fakebook`
- Usuário: `root`
- Senha: vazia

> Se você alterar as credenciais ou porta, atualize ambos:
> - `back/appsettings.json`
> - `fakebook_php/config.php`

### Importar dados iniciais

Há dumps SQL disponíveis para configurar as tabelas e dados:

- `back/Data/dump.sql`
- `fakebook_php/dump.sql`

Use um cliente MySQL ou linha de comando para importar.

## Executando a API .NET

1. Abra um terminal na pasta `back/`:

```bash
cd back
```

2. Restaurar dependências (opcional se já estiverem instaladas):

```bash
dotnet restore
```

3. Executar a aplicação:

```bash
dotnet run
```

4. A API será iniciada e normalmente estará disponível em:

- `https://localhost:5001`
- `http://localhost:5000`

5. O Swagger estará disponível em:

- `https://localhost:5001/swagger`

## Executando o frontend PHP

1. Abra um terminal na pasta `fakebook_php/`:

```bash
cd fakebook_php
```

2. Inicie o servidor PHP embutido:

```bash
php -S localhost:8000
```

3. Acesse no navegador:

- `http://localhost:8000`

> Se preferir, use Apache ou Nginx apontando o documento raiz para a pasta `fakebook_php/`.

## Observações

- O frontend PHP envia requisições para a API via `ApiClient` e depende do mesmo banco de dados.
- Se a API e o frontend estiverem em hosts diferentes, verifique CORS e URLs de chamada.
- Mantenha as credenciais de produção fora do repositório e use arquivos de ambiente quando necessário.


## Nota técnica

- A ideia inicial era fazer uma aplicação frontend com React e consumir a API, mas eu inicei o teste sem querer em um momento não muito apropriado, o que me deixou sem tempo tendo que improvisar, como eu já estou com o PHP fresco na mente devido a trabalhos recentes, eu resolvi fazer uma aplicação de ponta a ponta com PHP. Se eu fosse dar continuidade para o desenvolvimento ao meu ver eu teria algumas opções:
  - Consumir a API .NET via PHP
  - Consumir a API .NET via JS
  - Construir um frontend mais robusto com React para consumir a API .NET
  - Prosseguir com o desenvolvimento de ponta a ponta apenas com o PHP