# Acesso-Seguro-AW2

## Descrição

Projeto PHP simples chamado **Acesso-Seguro-AW2**. Contém páginas PHP para autenticação/fluxos relacionados ao acesso (ex.: `login.php`). Este repositório usa PHP puro sem framework.

## Requisitos

* PHP 8.x instalado (linha de comando `php` disponível).
* Navegador (Chrome, Firefox, Edge).
* Opcional: XAMPP (Apache + PHP) caso prefira um ambiente com GUI.

## Rodando localmente (servidor embutido do PHP)

1. Abra o terminal (PowerShell ou CMD) e vá até a pasta do projeto:

   ```bash
   cd C:\SeuCaminho\Acesso-Seguro-AW2
   ```
2. Inicie o servidor embutido do PHP:

   ```bash
   php -S localhost:8000
   ```
3. No navegador, abra (sempre com `http://`):

   ```
   http://localhost:8000/login.php
   ```
4. Para parar o servidor, volte ao terminal e pressione `Ctrl + C`.

### Observações / solução do erro "Invalid request (Unsupported SSL request)"

* Se você vir uma mensagem como:

  ```
  Invalid request (Unsupported SSL request)
  ```

  significa que algo tentou acessar a porta via **HTTPS** (TLS) enquanto o servidor embutido só atende **HTTP**.
* Certifique-se de usar explicitamente `http://` no navegador.
* Tente abrir em janela anônima (ou outro navegador) — extensões ou HSTS podem forçar HTTPS.
* Se precisar, troque a porta:

  ```bash
  php -S localhost:8080
  ```

  e acesse `http://localhost:8080/login.php`.
* Para confirmar que o servidor responde, rode no terminal:

  ```bash
  curl -v http://localhost:8000/login.php
  ```

  (se retornar HTML, está funcionando).

## Rodando com XAMPP (alternativa)

1. Instale e abra o XAMPP.
2. Copie os arquivos do projeto para:

   ```
   C:\xampp\htdocs\Acesso-Seguro-AW2
   ```
3. No painel do XAMPP, inicie o **Apache**.
4. Acesse no navegador:

   ```
   http://localhost/Acesso-Seguro-AW2/login.php
   ```
5. Para ativar HTTPS localmente via XAMPP é preciso configurar certificado no Apache (opção mais avançada).

## Problemas comuns

* `php` não encontrado: instale o PHP e adicione ao PATH do Windows.
* Navegador forçando HTTPS: limpar HSTS para `localhost` ou usar outra porta.

---

## Ana Maria Costa Lima - Turma 413