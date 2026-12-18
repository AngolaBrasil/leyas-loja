import type { Metadata } from "next";
import { notFound } from "next/navigation";
import Link from "next/link";
import { ProductCard } from "@/components/ProductCard";
import { getCategories, getProducts } from "@/lib/woo";
import { stripTags } from "@/lib/format";

export const revalidate = 300;
type Props = { params: Promise<{ slug: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const c = (await getCategories()).find((x) => x.slug === slug);
  return c ? { title: c.name, description: stripTags(c.description || "") || `${c.name} com Pix, cartão e várias opções de frete.`, alternates: { canonical: `/categoria/${slug}` } } : {};
}

export default async function CategoryPage({ params }: Props) {
  const { slug } = await params;
  const cats = await getCategories();
  const c = cats.find((x) => x.slug === slug);
  if (!c) notFound();
  const [products] = await Promise.all([getProducts({ category: slug, perPage: 48 })]);
  const subs = cats.filter((x) => x.parent === c.id);
  const parent = cats.find((x) => x.id === c.parent);
  return (
    <>
      <div className="crumb"><Link href="/">Início</Link>{parent && <> › <Link href={`/categoria/${parent.slug}`}>{parent.name}</Link></>} › {c.name}</div>
      <div className="shd" style={{ marginTop: 14 }}><div><h1 className="h2">{c.name}</h1><span className="small">{products.length} produto(s)</span></div></div>
      {subs.length > 0 && <div className="chips" style={{ marginBottom: 20 }}>{subs.map((s) => <Link className="chip tx" key={s.id} href={`/categoria/${s.slug}`}>{s.name}</Link>)}</div>}
      {products.length ? <div className="grid">{products.map((p) => <ProductCard key={p.id} p={p} />)}</div> : <p>Nenhum produto nesta categoria ainda.</p>}
    </>
  );
}
