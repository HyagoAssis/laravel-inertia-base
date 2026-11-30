# Laravel Inertia Base

Projeto-base sem regra de negócio: **Laravel 13** (PHP 8.5) + **Inertia/Vue 3**, rodando em Docker, com
autenticação, filas e banco de dados prontos. Serve de ponto de partida para novos projetos.

---

## 🧱 Stack

| Camada | Tecnologia | Observação |
|---|---|---|
| Backend | Laravel 13, PHP 8.5 | |
| Frontend | Inertia + Vue 3 | via `laravel/breeze` |
| Build de assets | Vite | container `node`, só em dev (HMR) |
| Banco de dados | MySQL 8 | |
| Cache / Sessão / Fila | `database` | sem Redis |
| Filas / Workers | `queue:work` via Supervisor | sem Horizon |
| Autenticação | Breeze por sessão | sem Sanctum |
| Erros | Sentry (`sentry/sentry-laravel`) | opcional, via `SENTRY_LARAVEL_DSN` |
| Agendamento | `schedule:work` via Supervisor | `routes/console.php` |
| Testes | Pest + Pint | |
| Timezone | `America/Sao_Paulo` | |

---

## 🚀 Como rodar o projeto localmente com Docker

### Pré-requisitos

- [Git](https://git-scm.com/)
- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/)

### Passo a passo

1. Clone o repositório:
    ```bash
    git clone git@github.com:HyagoAssis/laravel-inertia-base.git
    cd laravel-inertia-base
    ```

2. Crie o arquivo `.env` a partir do `.env.example` (o script também define o `UID`/`GID`
   usados pelo container `app` para manter as permissões dos arquivos corretas):
    ```bash
    ./project create-envs
    # ou informando um UID/GID específico:
    # ./project create-envs 1000 1000
    ```
   > **Sentry (opcional):** preencha o `SENTRY_LARAVEL_DSN` no `.env` com o DSN do seu projeto no Sentry
   > para ativar o monitoramento de erros. Se deixar **vazio**, o Sentry fica desativado.

3. Edite o arquivo `hosts` do sistema operacional
    - Tutorial: https://docs.rackspace.com/docs/como-modifico-meus-arquivos-de-hosts
    - Insira a linha abaixo:
    ```bash
    127.0.0.1 laravel-base.site
    ```

4. Suba os containers da aplicação (a primeira vez pode demorar um pouco):
    ```bash
    ./project up
    ```
   O `entrypoint` do container já executa automaticamente `composer install`, `php artisan key:generate`
   e as **migrations**. Não é necessário rodar esses passos manualmente.

5. Pronto! A aplicação estará disponível em `http://laravel-base.site`.

6. Nas próximas vezes, para rodar a aplicação basta subir os containers novamente:
    ```bash
    ./project up
    ```

> **Observações**
> - Se precisar mudar nomes/portas dos containers, ajuste o `docker-compose.yml`, o `.env`
>   (`DB_HOST`, `DB_PORT`, etc.) e o arquivo de configuração do Nginx (`docker/nginx/conf.d/app.conf`).

---

## 🛠️ Manual dos scripts (`./project`)

O arquivo `./project` é um wrapper para os comandos mais comuns do dia a dia. Rodar `./project` sem argumentos
exibe a ajuda. Comandos disponíveis:

| Comando                        | O que faz                                                                                                    |
|--------------------------------|----------------------------------------------------------------------------------------------------------------|
| `./project up`                 | Sobe todos os containers (`docker compose up -d`).                                                             |
| `./project down`               | Derruba todos os containers.                                                                                   |
| `./project prune`              | Derruba containers + volumes + imagem local do projeto (preserva imagens de registry, como mysql).             |
| `./project prune-all`          | Derruba containers + volumes + **todas** as imagens, inclusive as de registry (mysql/nginx/node).              |
| `./project bash [cmd]`         | Abre um terminal no container `app`. Com argumentos, executa o comando (ex.: `./project bash ls -la`).         |
| `./project test [args]`        | Roda os testes em paralelo (`php artisan test --parallel`).                                                    |
| `./project pint [args]`        | Roda o [Laravel Pint](https://laravel.com/docs/pint) para formatar o código.                                   |
| `./project artisan <cmd>`      | Executa um comando Artisan no container (ex.: `./project artisan migrate`, `./project artisan db:seed`).       |
| `./project create-envs [uid] [gid]` | Cria o `.env` a partir do `.env.example` e define `UID`/`GID` (padrão `1000:1000`).                       |

Exemplos rápidos:

```bash
./project up                       # sobe o ambiente
./project artisan db:seed          # popula o banco
./project test                     # roda a suíte de testes
./project artisan migrate:fresh    # recria o banco
./project bash                     # entra no container
```

---

## 🛡️ Monitoramento de erros com Sentry

A aplicação está integrada ao **[Sentry](https://sentry.io/)** (via `sentry/sentry-laravel`) para captura de
exceções e logs. Preencha o `SENTRY_LARAVEL_DSN` no `.env` com o DSN do seu projeto:

```env
SENTRY_LARAVEL_DSN=https://<sua-chave>@<sua-org>.ingest.us.sentry.io/<id-do-projeto>
SENTRY_TRACES_SAMPLE_RATE=1.0
SENTRY_ENABLE_LOGS=true
```

Se ficar **vazio**, o Sentry é automaticamente desativado e a aplicação roda normalmente.

---

## 🧪 Testes

A suíte é escrita com **[Pest](https://pestphp.com/) 4** (rodando sobre o **PHPUnit 12**).

```bash
./project test                          # toda a suíte (em paralelo)
./project test --filter=NomeDoTeste     # um teste específico
```

---

## 📂 Organização

```bash
laravel-inertia-base/
├── app/
│   ├── Http/Controllers/    # Auth (Breeze) e Profile
│   ├── Jobs/                # ExampleJob (exemplo de fila)
│   ├── Models/              # User + Concerns/BelongsToUser
│   └── Tenancy/             # CurrentTenant (escopo automático por usuário)
├── database/
│   ├── factories/
│   ├── migrations/          # users, cache, jobs
│   └── seeders/
├── resources/js/            # Páginas e componentes Inertia (Vue 3)
├── routes/
│   ├── web.php
│   └── auth.php
├── tests/
├── docker/
│   ├── Dockerfile           # Imagem do container app (PHP-FPM + queue worker + scheduler)
│   ├── entrypoint.sh
│   ├── supervisord.conf
│   ├── nginx/
│   └── php/
├── scripts/
│   └── create_envs.sh
├── docker-compose.yml
└── project                  # Wrapper de comandos do dia a dia
```

---

## 🧩 Usando como base para um novo projeto

1. Clone e troque o remote (`git remote set-url origin <novo-repo>`).
2. Renomeie `laravel-base` / `Laravel Base` em `docker-compose.yml`, `.env.example`, `vite.config.js`,
   `docker/nginx/conf.d/app.conf`, `project` e `composer.json` (`name`).
3. Ajuste o logo em `resources/js/Components/ApplicationLogo.vue` e `ApplicationMark.vue`.
4. Models do usuário: use o trait `App\Models\Concerns\BelongsToUser` e coloque as rotas no middleware
   `tenant` para que as queries sejam filtradas por `user_id` automaticamente.
5. Filas: crie jobs em `app/Jobs` (veja `ExampleJob`); o worker já roda no container `app` via Supervisor.
