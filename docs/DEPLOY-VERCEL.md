# Deploy: vitrine na Vercel + WooCommerce na Hostinger (plano Single)

Decisão de 18/12/2026: manter o plano Single da Hostinger (1 site) e publicar a vitrine na Vercel.

| Endereço | Onde roda | O quê |
|---|---|---|
| `leyasdistribuidora.com.br` e `www.` | Vercel | vitrine Next.js |
| `painel.leyasdistribuidora.com.br` | Hostinger (Single) | WordPress + WooCommerce: painel, checkout, minha conta |

## 1. Hostinger (conta da Leyas)
1. Backup completo do site atual (hPanel > Sites > leyasdistribuidora.com.br > Backups).
2. Mudar o domínio do site WordPress para `painel.leyasdistribuidora.com.br` (hPanel > Sites > ⋮ > Alterar domínio). Conferir em Configurações > Geral do WordPress que as duas URLs ficaram com `https://painel.`.
3. SSL para `painel.` (hPanel > Segurança > SSL).
4. Instalar WooCommerce, Brazilian Market, plugin `leyas-complementos.zip` 1.1.0, frete e pagamento; importar catálogo (ver README do pacote).
5. `wp-config.php`: `define( 'LEYAS_LEAD_SECRET', '<valor aleatório com 32+ caracteres>' );`
6. Em Configurações > Leyas: URL da vitrine = `https://leyasdistribuidora.com.br`.

## 2. Vercel
1. Criar conta em vercel.com (plano Hobby é gratuito; para uso comercial a Vercel pede o plano Pro – conferir os termos atuais antes de lançar).
2. Importar o projeto: pelo GitHub (repositório com a pasta `loja-nextjs`) ou pela CLI `npx vercel` dentro da pasta. Framework detectado: Next.js. Nada a mudar em build/output.
3. Environment Variables (Production):
   - `WC_STORE_URL=https://painel.leyasdistribuidora.com.br`
   - `NEXT_PUBLIC_SITE_URL=https://leyasdistribuidora.com.br`
   - `NEXT_PUBLIC_WHATSAPP=55...`
   - `LEYAS_LEAD_SECRET=<mesmo valor do wp-config>`
4. Deploy e testar na URL `*.vercel.app` antes de mexer no DNS.
5. Settings > Domains: adicionar `leyasdistribuidora.com.br` e `www.leyasdistribuidora.com.br`. A Vercel mostra os valores de DNS **do seu projeto** (são específicos por projeto; não copie de tutoriais).

## 3. DNS (hPanel > Domínios > leyasdistribuidora.com.br > DNS)
- Registro `A` do `@`: trocar para o IP que a Vercel mostrar.
- `CNAME` do `www`: o destino que a Vercel mostrar.
- `painel`: registro `A` para o IP do site na Hostinger (o hPanel cria ao alterar o domínio; conferir).
- **Não mexer** nos registros MX/TXT de e-mail.
A propagação pode levar algumas horas.

## Reversão
Voltar o `A` do `@` e o `www` para a Hostinger e o domínio do site WordPress para `leyasdistribuidora.com.br`.
