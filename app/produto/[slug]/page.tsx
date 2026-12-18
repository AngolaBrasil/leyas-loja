import type { Metadata } from "next";
import { notFound } from "next/navigation";
import Link from "next/link";
import { ProductBuy } from "@/components/ProductBuy";
import { ProductCard } from "@/components/ProductCard";
import { getProductBySlug, getProducts, getVariations } from "@/lib/woo";
import { stripTags } from "@/lib/format";

export const revalidate = 300;
type Props = { params: Promise<{ slug: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const p = await getProductBySlug(slug);
  if (!p) return {};
  return {
    title: p.name, description: stripTags(p.shortDescription).slice(0, 160), alternates: { canonical: `/produto/${slug}` },
    openGraph: { title: p.name, images: p.images[0] ? [p.images[0].src] : [] },
  };
}

export default async function ProductPage({ params }: Props) {
  const { slug } = await params;
  const p = await getProductBySlug(slug);
  if (!p) notFound();
  const [variations, related] = await Promise.all([
    getVariations(p),
    p.categories[0] ? getProducts({ category: p.categories[0].slug, perPage: 5 }) : Promise.resolve([]),
  ]);
  const site = process.env.NEXT_PUBLIC_SITE_URL || "";
  const priced = variations.filter((v) => v.prices);
  const jsonLd = {
    "@context": "https://schema.org", "@type": "Product", name: p.name, sku: p.sku, description: stripTags(p.shortDescription),
    image: p.images.map((i) => (i.src.startsWith("http") ? i.src : site + i.src)), brand: { "@type": "Brand", name: "Leyas" },
    offers: priced.length
      ? { "@type": "AggregateOffer", priceCurrency: "BRL", lowPrice: Math.min(...priced.map((v) => v.prices!.price)), highPrice: Math.max(...priced.map((v) => v.prices!.price)), offerCount: priced.length }
      : { "@type": "Offer", priceCurrency: "BRL", price: p.prices.price, availability: p.inStock ? "https://schema.org/InStock" : "https://schema.org/OutOfStock" },
    ...(p.rating ? { aggregateRating: { "@type": "AggregateRating", ratingValue: p.rating.average, reviewCount: p.rating.count } } : {}),
  };
  const cat = p.categories[p.categories.length - 1];
  return (
    <>
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd).replace(/</g, "\\u003c") }} />
      <div className="crumb"><Link href="/">Início</Link>{cat && <> › <Link href={`/categoria/${cat.slug}`}>{cat.name}</Link></>} › {p.name}</div>
      <ProductBuy product={p} variations={variations} />
      <details className="acc" open><summary>Descrição</summary><div className="ct" dangerouslySetInnerHTML={{ __html: p.description }} /></details>
      <details className="acc"><summary>Ficha técnica</summary><div className="ct">
        <table className="rates"><tbody>{p.attributes.map((a) => <tr key={a.taxonomy}><td>{a.name}</td><td style={{ fontWeight: 500 }}>{a.terms.map((t) => t.name).join(", ")}</td></tr>)}<tr><td>SKU</td><td style={{ fontWeight: 500 }}>{p.sku}</td></tr></tbody></table>
      </div></details>
      <details className="acc"><summary>Avaliações</summary><div className="ct">{p.rating ? `Nota ${p.rating.average.toFixed(1)} de 5 em ${p.rating.count} avaliações de compradores.` : "Ainda não há avaliações. Somente compradores verificados podem avaliar."}</div></details>
      {related.filter((r) => r.id !== p.id).length > 0 && (
        <section className="sec"><div className="shd"><h2>Produtos relacionados</h2></div>
          <div className="grid">{related.filter((r) => r.id !== p.id).slice(0, 4).map((r) => <ProductCard key={r.id} p={r} />)}</div></section>
      )}
    </>
  );
}
