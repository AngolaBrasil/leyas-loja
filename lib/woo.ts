/**
 * Camada de dados: WooCommerce Store API (/wp-json/wc/store/v1), pública e sem chaves.
 * Sem WC_STORE_URL a vitrine roda em MODO DEMONSTRAÇÃO com lib/mock.ts.
 */
import "server-only";
import { COLOR_HEX, fromMinor } from "./format";
import { mockCategories, mockProducts, mockVariations } from "./mock";
import type { Attribute, Category, Product, Variation } from "./types";

export const WC = (process.env.WC_STORE_URL || "").replace(/\/+$/, "");
export const isDemo = !WC;
const REVALIDATE = Number(process.env.CATALOG_REVALIDATE || 300);

async function store<T>(path: string, init?: RequestInit & { revalidate?: number }): Promise<T> {
  const res = await fetch(`${WC}/wp-json/wc/store/v1${path}`, {
    ...init,
    headers: { Accept: "application/json", ...(init?.headers || {}) },
    next: init?.method && init.method !== "GET" ? undefined : { revalidate: init?.revalidate ?? REVALIDATE },
    cache: init?.method && init.method !== "GET" ? "no-store" : undefined,
  });
  if (!res.ok) throw new Error(`Store API ${path}: HTTP ${res.status}`);
  return res.json() as Promise<T>;
}

/* ---------- mapeamento Store API -> tipos da vitrine ---------- */
type RawPrices = { price: string; regular_price: string; sale_price: string; currency_minor_unit: number; price_range?: { min_amount: string; max_amount: string } | null };
type RawProduct = {
  id: number; slug: string; name: string; sku: string; type: string; short_description: string; description: string; on_sale: boolean;
  prices: RawPrices; images: { src: string; alt: string; name?: string }[]; categories: { id: number; name: string; slug: string }[];
  attributes: { id: number; name: string; taxonomy: string | null; has_variations: boolean; terms: { id: number; name: string; slug: string }[] }[];
  variations: { id: number; attributes: { name: string; value: string }[] }[];
  is_in_stock: boolean; average_rating?: string; review_count?: number;
};

const money = (p: RawPrices) => {
  const m = p.currency_minor_unit ?? 2;
  const sale = p.sale_price && p.sale_price !== p.regular_price ? fromMinor(p.sale_price, m) : null;
  return { price: fromMinor(p.price, m), regular: fromMinor(p.regular_price, m), sale };
};

function mapProduct(r: RawProduct): Product {
  const attributes: Attribute[] = (r.attributes || []).map((a) => ({
    id: a.id, name: a.name, taxonomy: a.taxonomy || a.name, hasVariations: a.has_variations,
    terms: (a.terms || []).map((t) => ({ ...t, hex: COLOR_HEX[t.slug] })),
  }));
  const byName = new Map(attributes.map((a) => [a.name.toLowerCase(), a.taxonomy]));
  const pr = r.prices.price_range;
  const m = r.prices.currency_minor_unit ?? 2;
  return {
    id: r.id, slug: r.slug, name: r.name, sku: r.sku, type: r.type,
    shortDescription: r.short_description, description: r.description,
    prices: money(r.prices),
    priceRange: pr ? { min: fromMinor(pr.min_amount, m), max: fromMinor(pr.max_amount, m) } : undefined,
    images: (r.images || []).map((i) => ({ src: i.src, alt: i.alt || i.name || r.name })),
    categories: r.categories || [], attributes,
    variations: (r.variations || []).map((v) => ({
      id: v.id,
      attributes: Object.fromEntries(v.attributes.map((a) => [byName.get(a.name.toLowerCase()) || a.name, a.value])),
    })),
    inStock: r.is_in_stock, onSale: r.on_sale,
    badge: r.on_sale ? "Oferta" : undefined,
    rating: r.review_count ? { average: Number(r.average_rating || 0), count: r.review_count } : undefined,
  };
}

/* ---------- API pública da camada ---------- */
export async function getCategories(): Promise<Category[]> {
  if (isDemo) return mockCategories;
  const raw = await store<{ id: number; name: string; slug: string; parent: number; count: number; description: string; image: { src: string } | null }[]>(
    "/products/categories?per_page=100",
  );
  return raw.map((c) => ({ id: c.id, name: c.name, slug: c.slug, parent: c.parent, count: c.count, description: c.description, image: c.image?.src }));
}

export type ProductQuery = { category?: string; featured?: boolean; onSale?: boolean; search?: string; orderby?: "date" | "popularity" | "price"; perPage?: number };

export async function getProducts(q: ProductQuery = {}): Promise<Product[]> {
  if (isDemo) {
    let list = mockProducts;
    if (q.category) {
      const cat = mockCategories.find((c) => c.slug === q.category);
      const ids = cat ? [cat.id, ...mockCategories.filter((c) => c.parent === cat.id).map((c) => c.id)] : [];
      list = list.filter((p) => p.categories.some((c) => ids.includes(c.id)));
    }
    if (q.featured) list = list.filter((p) => p.featured);
    if (q.onSale) list = list.filter((p) => p.onSale);
    if (q.search) {
      const s = q.search.toLowerCase();
      list = list.filter((p) => (p.name + " " + p.sku).toLowerCase().includes(s));
    }
    return list.slice(0, q.perPage ?? 24);
  }
  const p = new URLSearchParams({ per_page: String(q.perPage ?? 24) });
  if (q.category) p.set("category", q.category); // aceita slug ou ID
  if (q.featured) p.set("featured", "true");
  if (q.onSale) p.set("on_sale", "true");
  if (q.search) p.set("search", q.search);
  if (q.orderby) p.set("orderby", q.orderby);
  const raw = await store<RawProduct[]>(`/products?${p}`, { revalidate: q.search ? 0 : undefined });
  return raw.map(mapProduct);
}

export async function getProductBySlug(slug: string): Promise<Product | null> {
  if (isDemo) return mockProducts.find((p) => p.slug === slug) || null;
  try {
    return mapProduct(await store<RawProduct>(`/products/${encodeURIComponent(slug)}`));
  } catch {
    const list = await store<RawProduct[]>(`/products?slug=${encodeURIComponent(slug)}`);
    const hit = list.find((p) => p.slug === slug);
    return hit ? mapProduct(hit) : null;
  }
}

export async function getVariations(product: Product): Promise<Variation[]> {
  if (product.type !== "variable") return [];
  if (isDemo) return mockVariations[product.id] || [];
  const raw = await store<(RawProduct & { parent: number })[]>(`/products?type=variation&parent=${product.id}&per_page=100`);
  const attrsById = new Map(product.variations.map((v) => [v.id, v.attributes]));
  // Fallback: a variação também traz "variation": "Cor: Azul, Capacidade: 60 litros" (nomes, não slugs).
  const parse = (label: string) => {
    const out: Record<string, string> = {};
    for (const part of (label || "").split(",")) {
      const [k, v] = part.split(":").map((x) => x?.trim());
      const attr = product.attributes.find((a) => a.name.toLowerCase() === (k || "").toLowerCase());
      const term = attr?.terms.find((t) => t.name.toLowerCase() === (v || "").toLowerCase());
      if (attr && term) out[attr.taxonomy] = term.slug;
    }
    return out;
  };
  return raw.map((r) => ({
    id: r.id, sku: r.sku, attributes: attrsById.get(r.id) || parse((r as unknown as { variation: string }).variation), prices: money(r.prices), inStock: r.is_in_stock,
    image: r.images?.[0]?.src,
  }));
}
