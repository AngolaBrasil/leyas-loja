# Testes executados (18/12/2026)

| Teste | Como | Resultado |
|---|---|---|
| TypeScript estrito | `tsc --noEmit` | 0 erros |
| Build de produção | `next build` (Next 16.5.3, output standalone) | OK, 16 rotas |
| Rotas respondem | servidor standalone + curl: `/`, produto, categoria, busca, atacado, carrinho, sitemap | 200; rota inexistente 404 |
| Seleção de variações | Chrome headless (puppeteer): escolher 30 L | Laranja, Branco e Preto ficam indisponíveis; SKU muda de LEY-SLC-30-AZL para LEY-SLC-30-VML ao escolher Vermelho; preço R$ 29,90 |
| Carrinho | adicionar no produto → badge 1 → /carrinho lista “Vermelho · 30 litros” | OK |
| Erros de console | Chrome headless em todas as telas acima | nenhum |
| Integração Store API (sem WordPress real) | servidor que imita as respostas documentadas da Store API | página de produto mapeia atributos/variações; variação sem estoque não é pré-selecionada; frete faz GET /cart → Cart-Token → add-item → update-customer e lista 3 modalidades ordenadas por preço; checkout gera URL `?leyas_checkout=` só com itens válidos |
| Validação das APIs | CEP inválido, itens inválidos, lead sem consentimento | 400 com mensagem clara |
| Plugin PHP 1.1.0 | `php -l` | sem erros de sintaxe |
| Layout | capturas 1440 px e 390 px | ver pasta telas/ |

## Não testado
- Contra um WooCommerce real (não existe instalação ainda). O formato das respostas segue a documentação oficial da Store API; o campo `variations` do produto não aparece na documentação, por isso há um plano B que lê o rótulo da variação.
- Ponte de checkout e rota de leads do plugin rodando dentro do WordPress.
- Pagamentos e transportadoras reais (dependem das contas da Leyas).
