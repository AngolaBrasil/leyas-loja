# Deploy na Hostinger

> **Conta de destino:** a loja será criada em **outra conta Hostinger** (não a conta conectada ao projeto da CONEKTAH). Todos os passos abaixo devem ser feitos logado na conta da loja; no CLI, rode `hostinger auth login` com o acesso dessa conta antes do `hostinger up`. Nada foi criado ou alterado em nenhuma Hostinger até agora.

Dois sites no mesmo plano (confirme no hPanel que o plano tem suporte a aplicações Node.js):

| Endereço sugerido | O que roda |
|---|---|
| `www.leyas.com.br` | Esta vitrine (aplicação Node.js) |
| `painel.leyas.com.br` | WordPress + WooCommerce (painel, checkout, minha conta) |

## 1. WordPress (painel)
1. Criar o site `painel.` com WordPress, instalar WooCommerce, Brazilian Market, plugins de frete e pagamento (ver `integracoes/`).
2. Instalar o plugin `leyas-complementos.zip` (v1.1.0). Em Configurações > Leyas, preencher WhatsApp, e-mail e **URL da vitrine**.
3. No `wp-config.php`, acima de “That's all, stop editing”: `define( 'LEYAS_LEAD_SECRET', 'um-valor-aleatorio-com-mais-de-24-caracteres' );`
4. Criar atributos Cor e Capacidade e importar `leyas-produtos.csv`.
5. Criar as páginas `sobre`, `privacidade`, `entrega`, `trocas-e-devolucoes`, `termos-de-uso` (o texto aparece na vitrine).
6. Opcional: Configurações > Leitura > “Desencorajar mecanismos de busca” no painel, para o Google indexar só a vitrine (checkout e conta continuam funcionando).

## 2. Vitrine (Node.js)
Opção A – CLI da Hostinger (a partir de uma pasta com o projeto):
```bash
hostinger up ./leyas-loja --domain www.leyas.com.br --format json --dry-run   # confere o plano
hostinger up ./leyas-loja --domain www.leyas.com.br --format json
```
Opção B – hPanel > Sites > Node.js: enviar o projeto ou conectar o repositório GitHub; comando de build `npm run build`, comando de início `node .next/standalone/server.js` (o build precisa copiar `public` e `.next/static` para `.next/standalone`; use o script abaixo como comando de build):
```bash
npm ci && npm run build && cp -r public .next/standalone/ && cp -r .next/static .next/standalone/.next/
```
Variáveis de ambiente (painel da aplicação Node.js): `WC_STORE_URL=https://painel.leyas.com.br`, `NEXT_PUBLIC_SITE_URL=https://www.leyas.com.br`, `NEXT_PUBLIC_WHATSAPP=55...`, `LEYAS_LEAD_SECRET=<mesmo valor do wp-config>`. Variáveis `NEXT_PUBLIC_*` exigem novo build ao mudar.

> Cada deploy substitui o site de destino. Confirme o domínio antes do primeiro deploy e faça backup se já houver conteúdo.

## 3. Depois do deploy
- SSL nos dois domínios.
- Teste: produto colorido → escolher cor/capacidade → CEP → adicionar → Finalizar compra → checkout do painel com o mesmo item → pagamento sandbox.
- Search Console: enviar `https://www.leyas.com.br/sitemap.xml`.

## Reversão
Vitrine: redeploy da versão anterior (ou apontar `www` para o WordPress temporariamente). Painel: backup do hPanel.
