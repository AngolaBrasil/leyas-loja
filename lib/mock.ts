/**
 * Catálogo de DEMONSTRAÇÃO usado quando WC_STORE_URL não está definido.
 * Espelha woocommerce/leyas-produtos.csv do pacote. Preços ilustrativos, não comerciais.
 */
import type { Category, Product, Variation } from "./types";

const DEMO = "<p><em>Produto de demonstração: preço, medidas e fotos serão substituídos pelos dados reais da Leyas.</em></p>";

export const mockCategories: Category[] = [
  { id: 1, name: "Sacos de lixo", slug: "sacos-de-lixo", parent: 0, count: 3, image: "/img/cat-sacos-lixo.jpg" },
  { id: 2, name: "Sacos coloridos", slug: "sacos-coloridos", parent: 1, count: 1, image: "/img/cat-coloridos.jpg" },
  { id: 3, name: "Embalagens", slug: "embalagens", parent: 0, count: 2, image: "/img/cat-embalagens.jpg" },
  { id: 4, name: "Limpeza", slug: "limpeza", parent: 0, count: 3, image: "/img/cat-limpeza.jpg" },
  { id: 5, name: "Descartáveis", slug: "descartaveis", parent: 0, count: 2, image: "/img/cat-descartaveis.jpg" },
  { id: 6, name: "Higiene", slug: "higiene", parent: 0, count: 2, image: "/img/p-papel.jpg" },
];
const cat = (slug: string) => {
  const c = mockCategories.find((x) => x.slug === slug)!;
  return { id: c.id, name: c.name, slug: c.slug };
};

const CORES = [
  ["azul", "Azul", "#1E5BD8"], ["vermelho", "Vermelho", "#D62828"], ["amarelo", "Amarelo", "#F5C518"],
  ["verde", "Verde", "#2E9E44"], ["laranja", "Laranja", "#F58B24"], ["branco", "Branco", "#FFFFFF"], ["preto", "Preto", "#141414"],
] as const;
const COD: Record<string, string> = { azul: "AZL", vermelho: "VML", amarelo: "AMR", verde: "VRD", laranja: "LRJ", branco: "BCO", preto: "PTO" };

const simple = (id: number, slug: string, name: string, sku: string, price: number, img: string, c: string, short: string, extra: Partial<Product> = {}): Product => ({
  id, slug, name, sku, type: "simple", shortDescription: `<p>${short}</p>`, description: `<p>${short}</p>${DEMO}`,
  prices: { price, regular: extra.prices?.regular ?? price, sale: null }, images: [{ src: img, alt: name }],
  categories: [cat(c)], attributes: [], variations: [], inStock: true, onSale: false, ...extra,
});

// --- Saco colorido: Cor x Capacidade, apenas combinações que existem ---
const caps: [string, string, number, string[]][] = [
  ["30-litros", "30 litros", 29.9, ["azul", "vermelho", "amarelo", "verde"]],
  ["60-litros", "60 litros", 54.9, CORES.map((c) => c[0])],
  ["100-litros", "100 litros", 79.9, CORES.map((c) => c[0])],
];
let vid = 1000;
export const mockVariations: Record<number, Variation[]> = { 101: [] };
for (const [capSlug, , price, cores] of caps)
  for (const cor of cores)
    mockVariations[101].push({
      id: ++vid, sku: `LEY-SLC-${capSlug.split("-")[0]}-${COD[cor]}`, attributes: { pa_cor: cor, pa_capacidade: capSlug },
      prices: { price, regular: price, sale: null }, inStock: true, image: "/img/p-colorido.jpg",
    });

const pretoCaps: [string, string, number][] = [["60-litros", "60 litros", 64.9], ["100-litros", "100 litros", 89.9], ["200-litros", "200 litros", 139.9]];
mockVariations[102] = pretoCaps.map(([s, , p]) => ({ id: ++vid, sku: `LEY-SLP-${s.split("-")[0]}`, attributes: { pa_capacidade: s }, prices: { price: p, regular: p, sale: null }, inStock: true, image: "/img/p-saco-preto.jpg" }));

export const mockProducts: Product[] = [
  {
    id: 101, slug: "saco-de-lixo-colorido-50-un", name: "Saco de Lixo Colorido – Pacote com 50 un.", sku: "LEY-SLC", type: "variable",
    shortDescription: "<p>Escolha a cor e a capacidade na mesma página. Ideal para coleta seletiva em empresas, condomínios e escolas.</p>",
    description: "<p>Sacos de lixo coloridos para identificação de resíduos (coleta seletiva): azul (papel), vermelho (plástico), amarelo (metal), verde (vidro), laranja (perigosos), branco (serviços de saúde, conforme norma aplicável) e preto (rejeito comum).</p>" + DEMO,
    prices: { price: 29.9, regular: 29.9, sale: null }, priceRange: { min: 29.9, max: 79.9 },
    images: [{ src: "/img/p-colorido.jpg", alt: "Rolos de sacos de lixo coloridos" }, { src: "/img/cat-coloridos.jpg", alt: "Sacos coloridos em pé" }],
    categories: [cat("sacos-de-lixo"), cat("sacos-coloridos")],
    attributes: [
      { id: 1, name: "Cor", taxonomy: "pa_cor", hasVariations: true, terms: CORES.map(([slug, name, hex], i) => ({ id: 10 + i, slug, name, hex })) },
      { id: 2, name: "Capacidade", taxonomy: "pa_capacidade", hasVariations: true, terms: caps.map(([slug, name], i) => ({ id: 20 + i, slug, name })) },
    ],
    variations: mockVariations[101].map((v) => ({ id: v.id, attributes: v.attributes })),
    inStock: true, onSale: false, featured: true,
  },
  {
    id: 102, slug: "saco-de-lixo-preto-reforcado-100-un", name: "Saco de Lixo Preto Reforçado – Pacote com 100 un.", sku: "LEY-SLP", type: "variable",
    shortDescription: "<p>Saco de lixo preto reforçado para uso residencial, comercial e condominial.</p>",
    description: "<p>Saco de lixo preto reforçado, alta resistência para resíduos pesados.</p>" + DEMO,
    prices: { price: 64.9, regular: 64.9, sale: null }, priceRange: { min: 64.9, max: 139.9 },
    images: [{ src: "/img/p-saco-preto.jpg", alt: "Rolo e saco de lixo preto" }, { src: "/img/cat-sacos-lixo.jpg", alt: "Sacos de lixo pretos cheios" }],
    categories: [cat("sacos-de-lixo")],
    attributes: [{ id: 2, name: "Capacidade", taxonomy: "pa_capacidade", hasVariations: true, terms: pretoCaps.map(([slug, name], i) => ({ id: 30 + i, slug, name })) }],
    variations: mockVariations[102].map((v) => ({ id: v.id, attributes: v.attributes })),
    inStock: true, onSale: false, featured: true, badge: "Mais vendido",
  },
  simple(103, "detergente-neutro-5-litros", "Detergente Neutro 5 Litros", "LEY-DET-5L", 26.9, "/img/p-detergente.jpg", "limpeza", "Detergente neutro concentrado para limpeza geral.", { featured: true }),
  simple(104, "papel-higienico-institucional-300m-8-rolos", "Papel Higiênico Institucional 300 m – 8 rolos", "LEY-PH-300", 79.9, "/img/p-papel.jpg", "higiene", "Papel higiênico rolão para dispensers institucionais.", { featured: true }),
  simple(105, "esponja-multiuso-dupla-face-10-un", "Esponja Multiuso Dupla Face – 10 un.", "LEY-ESP-10", 12.9, "/img/p-esponja.jpg", "limpeza", "Esponja dupla face para limpeza pesada e delicada.",
    { featured: true, onSale: true, badge: "Oferta", prices: { price: 12.9, regular: 14.9, sale: 12.9 } }),
  simple(106, "desinfetante-5-litros", "Desinfetante e Limpadores – Linha Profissional", "LEY-DES-5L", 24.9, "/img/cat-limpeza.jpg", "limpeza", "Desinfetante para pisos e superfícies."),
  simple(107, "bobina-picotada-40x60", "Bobina Plástica Picotada 40x60 cm", "LEY-BOB-40x60", 34.9, "/img/cat-embalagens.jpg", "embalagens", "Bobina picotada para hortifrúti, açougue e embalagem geral."),
  simple(108, "copos-e-pratos-descartaveis", "Kit Copos e Pratos Descartáveis", "LEY-COP-200", 9.9, "/img/cat-descartaveis.jpg", "descartaveis", "Copos e pratos descartáveis para eventos e refeitórios."),
];
