# Aurora Podcast - Trabalho Prático 01

## Identificação

- Autor: Ricardo Santos
- Número: a22505882
- Unidade curricular: Programação Web - Servidor I
- Curso: CTeSP DWDM

## Tema

Tema 14 - Podcasts:

- Tabela principal: episódios
- Tabela secundária: podcasts
- Relação: um podcast tem muitos episódios
- Filtro da listagem: duração dos episódios
- Página da relação: um podcast e os seus episódios

## Requisitos cumpridos

O projeto usa Laravel, rotas com nomes, controllers, views Blade, layout, partials, componentes, CSS próprio, migrations, seeders, Eloquent e uma relação 1:N.

## Como executar a partir de um clone

1. Instalar as dependências:

   ```bash
   composer install
   npm install
   ```

2. Criar o ficheiro de ambiente:

   ```bash
   copy .env.example .env
   ```

   No Windows PowerShell, usa `Copy-Item .env.example .env` se `copy` não estiver disponível.

3. Gerar a chave da aplicação:

   ```bash
   php artisan key:generate
   ```

4. Criar uma base de dados MySQL vazia chamada `trabalho_pratico` e confirmar os dados `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env`.

5. Criar as tabelas e carregar os dados:

   ```bash
   php artisan migrate:fresh --seed
   ```

6. Compilar os assets:

   ```bash
   npm run build
   ```

7. Iniciar o servidor:

   ```bash
   php artisan serve
   ```

Depois, abrir `http://127.0.0.1:8000`.

## Repositório GitHub

O repositório ainda não foi publicado. Será necessário criar o repositório público no GitHub e associar este projeto com um remoto antes da entrega.

## Declaração de uso de IA

A IA foi usada para apoiar a compreensão e revisão de erros, a organização do projeto Laravel e a correção de código. A implementação foi integrada e revista pelo autor, que é responsável pelo projeto entregue.
