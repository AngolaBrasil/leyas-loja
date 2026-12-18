# Loja Leyas em WordPress + WooCommerce: passo a passo (custo extra R$ 0)

A loja roda inteira no plano **Single da Hostinger** que a Leyas já paga. Tema e plugins são gratuitos. Não precisa de Vercel, Elementor Pro nem plugin com mensalidade.

## O que vai no site

| Item | Para que serve | Custo |
|---|---|---|
| WordPress (já instalado) | Base do site | incluso no plano |
| WooCommerce | Produtos, carrinho, pedidos, frete, pagamentos | grátis |
| Tema **Leyas Distribuidora** (`leyas-tema.zip`) | Visual da loja: home, categorias, produto, carrinho, rodapé | grátis (feito para a Leyas) |
| Plugin **Leyas Complementos 1.2.0** (`leyas-complementos-1.2.0.zip`) | Botões de cor e capacidade, orçamento no atacado, newsletter, WhatsApp flutuante | grátis (feito para a Leyas) |
| Brazilian Market on WooCommerce | CPF/CNPJ, número e bairro no checkout | grátis |
| Virtuaria Correios | PAC e SEDEX (cotação sem contrato; etiqueta exige contrato) | grátis |
| Melhor Envio (opcional) | Jadlog, Loggi, J&T etc. Paga só a etiqueta usada | grátis |
| Mercado Pago **ou** PagBank | Pix, cartão e boleto | sem mensalidade, só taxa por venda |

## 1. Backup (antes de tudo)
hPanel > Sites > leyasdistribuidora.com.br > Gerenciar > **Backups** > gerar backup do site e do banco. Só siga depois que o backup aparecer na lista.

## 2. Deixar a loja "Em breve" enquanto monta
WooCommerce > Configurações > **Visibilidade do site** > "Em breve". Visitantes veem um aviso; você logado vê a loja.

## 3. Configurações do WooCommerce (ANTES de importar produtos)
WooCommerce > Configurações > Geral: país **Brasil**, moeda **Real (R$)**, separador decimal `,` e de milhar `.`.
WooCommerce > Configurações > Produtos: peso **kg**, dimensões **cm**.
> Testado: se as unidades estiverem em lbs/in, o importador ignora peso e medidas do CSV.

## 4. Tema e plugin da Leyas
1. Aparência > Temas > Adicionar novo > **Enviar tema** > `leyas-tema.zip` > Instalar > **Ativar**.
   Ao ativar, o tema cria as páginas Início, Comprar no atacado, Contato e Sobre, e define Início como página inicial. Nada é apagado.
2. Plugins > Adicionar novo > **Enviar plugin** > `leyas-complementos-1.2.0.zip` > Instalar > Ativar.
3. Configurações > **Leyas**: WhatsApp (só números, ex.: 5511999999999) e e-mail que recebe os orçamentos.

## 5. Produtos
Produtos > **Importar** > `leyas-produtos.csv` > Continuar > Executar importação (o mapeamento automático já está certo).
Resultado do teste: 12 produtos e 23 variações, 0 falhas. O Saco de Lixo Colorido vem com 18 variações (30 L em 4 cores; 60 L e 100 L em 7 cores).
- Os produtos entram como **rascunho** e com a marca [DEMO]. Troque preços, medidas e fotos reais e publique.
- As cores já aparecem com a cor certa e na ordem da coleta seletiva; capacidades ficam em 30, 60, 100 litros.
- Enquanto um produto não tem foto, o tema mostra a foto provisória da categoria.

## 6. Frete
1. Instale **Virtuaria Correios** (Plugins > Adicionar novo > buscar). Configure o CEP de origem e ative PAC e SEDEX.
2. WooCommerce > Configurações > Entrega > Adicionar zona:
   - Zona "Região da Leyas" (CEPs ou cidades atendidas): Taxa fixa "Entrega regional" + "Retirada no local".
   - Zona "Brasil": PAC, SEDEX e, se quiser, "Frete grátis" com valor mínimo.
3. (Opcional) Melhor Envio para transportadoras.
A página de produto mostra a calculadora de frete se o plugin de Correios oferecer o shortcode `[virtuaria_correios_calculadora]`; senão, mostra o aviso para calcular no carrinho. No carrinho e no checkout o cálculo sempre aparece.

## 7. Pagamento
Instale **Mercado Pago** ou **PagBank**, conecte a conta da Leyas (CNPJ) e ative Pix, cartão e boleto. Faça um pedido de teste no modo sandbox antes de ir ao ar.

## 8. Textos e fotos da home
Aparência > Personalizar > **Loja Leyas**: frases da barra do topo, título e foto do banner, CNPJ e endereço do rodapé, formas de pagamento.
Aparência > Personalizar > Identidade do site: logo (opcional; sem logo o tema usa o da Leyas).
Menus (opcional): Aparência > Menus > "Departamentos". Sem menu, o tema lista as categorias principais.

## 9. Políticas
Publique a Política de privacidade (Configurações > Privacidade) e a página de Trocas e devoluções. Elas aparecem sozinhas no rodapé.

## 10. Ir ao ar
WooCommerce > Configurações > Visibilidade do site > **Ao vivo**.

## O que foi testado (WordPress 7.2 + WooCommerce 11.4.1, cópia local)
- Importação do CSV: 12 produtos + 23 variações, 0 erros.
- Página do produto: escolher 30 L bloqueia Laranja, Branco e Preto; escolher Preto + 100 L mostra R$ 79,90 e código LEY-SLC-100-PTO.
- Carrinho: botão "Adicionar" na grade atualiza o contador e o total do cabeçalho sem recarregar.
- Checkout (blocos do WooCommerce): entrega regional R$ 15 e retirada; pedido nº 120 concluído com pagamento de teste.
- Formulário de atacado: grava o lead em "Leads Leyas" e mostra a confirmação.
- Painel, Personalizar e páginas de configuração sem erros.

**Não testado aqui:** plugins de Correios, Melhor Envio, Mercado Pago/PagBank e Brazilian Market (não puderam ser baixados neste ambiente) e o envio de e-mails. Esses ficam para o teste no site real.
