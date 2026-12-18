# Leyas Distribuidora – vitrine em código (headless)

Loja feita em **Next.js 16 + React 19 + TypeScript**, sem WordPress no front.
O **WooCommerce continua sendo o painel**: a Leyas cadastra produtos, preços, estoque, fretes, pagamentos e vê os pedidos lá. A vitrine lê tudo pela **WooCommerce Store API** (pública, sem chaves).

```
Cliente ──▶ Vitrine Next.js (www.)            ──▶ Store API do WooCommerce (catálogo, frete por CEP)
              │  "Finalizar compra"
              └──────────────▶ Checkout nativo do WooCommerce (painel/checkout.)
                               Pix · cartão · boleto · PAC · SEDEX · Melhor Envio · retirada
```

## Por que o checkout fica no WooCommerce
Pagamentos brasileiros (Mercado Pago, PagBank, Asaas, Pagar.me) e plugins de frete funcionam de forma oficial e testada no checkout do WooCommerce. Refazer o checkout no Next exigiria integrar cada gateway na mão (tokenização de cartão, Pix, webhooks) com risco financeiro. A vitrine envia o carrinho para lá com um clique e o cliente paga no ambiente seguro do WooCommerce.

## O que a vitrine faz
- Home, categorias, busca, ofertas, página de produto, carrinho, atacado, contato, sobre, políticas (textos editados no WordPress), 404, sitemap.xml, robots.txt, dados estruturados de produto (Google).
- **Produto variável com seleção de cor e capacidade**: bolinhas de cor; só aparecem as combinações que existem no WooCommerce; opção indisponível fica riscada; preço, SKU, estoque e foto mudam na hora.
- **Frete por CEP** no produto e no carrinho: cria um carrinho temporário na Store API e mostra todas as modalidades configuradas no WooCommerce (Correios PAC/SEDEX, Melhor Envio, retirada, entrega regional, frete grátis) com preço.
- Carrinho local (no navegador) → botão “Finalizar compra” recria o carrinho no WooCommerce (preços sempre do WooCommerce) e abre o checkout.
- Orçamento de atacado/contato → plugin Leyas Complementos (lead salvo no painel + e-mail).
- Fotos reais, sem ilustrações; ícones apenas de navegação (busca, carrinho, conta).

## Rodar localmente
```bash
npm install
cp .env.example .env.local   # deixe WC_STORE_URL vazio para o modo demonstração
npm run dev                  # http://localhost:3000
```
Produção: **Vercel** (ver docs/DEPLOY-VERCEL.md). Alternativa em servidor Node próprio: docs/DEPLOY-HOSTINGER.md.

## Variáveis de ambiente
| Variável | Para quê |
|---|---|
| `WC_STORE_URL` | URL do WordPress/WooCommerce (ex.: `https://painel.leyas.com.br`). Vazio = modo demonstração. |
| `NEXT_PUBLIC_SITE_URL` | URL pública da vitrine (SEO). |
| `NEXT_PUBLIC_WHATSAPP` | WhatsApp comercial, só números. |
| `LEYAS_LEAD_SECRET` | Segredo longo, igual ao `define('LEYAS_LEAD_SECRET', '...')` no wp-config.php. |
| `CATALOG_REVALIDATE` | Segundos de cache do catálogo (padrão 300). |

## Requisitos no WordPress
WooCommerce 9.8+ (Store API estável), plugin **Leyas Complementos 1.1.0** (ponte de checkout e leads), atributos globais `pa_cor` e `pa_capacidade`, plugins de frete e pagamento (ver pasta `integracoes/` do pacote). O tema do WordPress só aparece no checkout e em “Minha conta”: use Hello Elementor + o CSS da Leyas para manter a identidade.

## Estrutura
```
app/                 páginas (App Router) e rotas de API (frete, checkout, lead)
components/          ProductBuy (variações + compra), Frete, Carrinho, Cards, Formulário
lib/woo.ts           cliente da Store API + mapeamento de dados
lib/mock.ts          catálogo de demonstração (espelha o CSV do pacote)
public/img/          fotos (provisórias, recortadas do layout aprovado; trocar pelas fotos reais)
docs/                deploy, design system, testes
```
