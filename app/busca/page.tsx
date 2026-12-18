import type { Metadata } from "next";
import { ProductCard } from "@/components/ProductCard";
import { getProducts } from "@/lib/woo";

export const metadata: Metadata = { title: "Busca", robots: { index: false } };
type Props = { searchParams: Promise<{ q?: string }> };

export default async function Search({ searchParams }: Props) {
  const q = ((await searchParams).q || "").trim().slice(0, 80);
  const list = q ? await getProducts({ search: q, perPage: 48 }) : [];
  return (
    <section className="sec">
      <h1 className="h2">{q ? `Resultados para “${q}”` : "Buscar produtos"}</h1>
      <p className="small">{q ? `${list.length} produto(s) encontrado(s)` : "Digite o que procura na barra de busca."}</p>
      {list.length > 0 && <div className="grid" style={{ marginTop: 20 }}>{list.map((p) => <ProductCard key={p.id} p={p} />)}</div>}
    </section>
  );
}
