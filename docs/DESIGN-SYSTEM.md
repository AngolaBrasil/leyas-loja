# Design system Leyas v1.1

## Cores (contraste medido, WCAG 2.1)
| Token | Hex | Uso | Contraste |
|---|---|---|---|
| petroleo | #104454 | cabeçalho, botões secundários, títulos de destaque | branco sobre ele 10,6:1 |
| petroleo-900 | #0B3340 | barra superior, rodapé | – |
| azul | #174480 | gradientes, hover | branco 9,7:1 |
| verde (marca) | #69A83B | acentos, bordas, ícones | **não usar para texto sobre branco** (2,9:1) |
| verde-claro | #8BD15A | destaque de texto sobre petróleo | 5,8:1 |
| verde-acao | #3F7A1C | botão Comprar, preços | branco 5,2:1 |
| laranja (marca) | #F58B24 | CTA principal e “Oferta” | **texto escuro #172B36 sobre ele (6,0:1)**; branco sobre laranja falha (2,4:1) |
| texto | #172B36 | texto principal | – |
| texto-3 | #5F707A | textos auxiliares | ≥4,5:1 sobre branco |
| fundo / borda | #F5F7F8 / #E3E8EB | superfícies | – |

Por isso os botões laranja usam texto escuro e o “Comprar” usa o verde escuro: mantêm a paleta da marca e passam no contraste mínimo.

## Tipografia
Montserrat 600–800 (títulos) e Inter 400–700 (texto), carregadas via `next/font` (sem requisição externa no navegador). Escala: H1 52/31 px (desktop/celular), H2 30/24, corpo 15–16.

## Formas
Raio 8 (campos), 12 (cards), 20 (blocos), botões em pílula. Sombras: `sh-1` sutil, `sh-2` no hover.

## Imagens
Somente fotos reais de produto, fundo branco, quadradas (mín. 1000×1000) para cards e galeria; fotos por cor nas variações. As imagens atuais são recortes provisórios do layout aprovado e têm baixa resolução.

## Componentes
Cabeçalho fixo com busca em pílula; barra de departamentos; hero com foto; faixa de benefícios com borda colorida; cards de categoria com foto; card de produto (selo, categoria, nome, preço, bolinhas de cor, botão); seletor de variação em “chips”; caixa de frete; barra inferior no celular (Início, Categorias, Carrinho, Conta).
