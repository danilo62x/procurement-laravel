# Compras & Suprimentos / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Sistema de compras corporativas em Laravel 11 + Tailwind: portal público do fornecedor com oportunidades abertas, envio de proposta e cadastro em três etapas; departamento de compras com requisição aprovada por alçada, rodada de cotação, mapa comparativo item × fornecedor destacando o menor preço e calculando a economia, escolha do vencedor com justificativa obrigatória quando não é o mais barato, pedidos com recebimento parcial, e fornecedores com nota média das entregas. O orçamento do centro de custo mostra o comprometido e alerta ao estourar. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Mapa comparativo com menor preço por item
- Aprovação por alçada e centro de custo
- Recebimento parcial e pedido atrasado
- Fornecedor com nota média das entregas
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Mapa comparativo: Item × fornecedor
- Requisição: Itens e alçada
- Pedidos: Recebimento e atraso
- Fornecedores: Homologação e nota

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `compras@suprir.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/procurement-react
- Vue 3: https://github.com/danilo62x/procurement-vue3
- Angular 19: https://github.com/danilo62x/procurement-angular
- HTML estático: https://github.com/danilo62x/procurement-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
