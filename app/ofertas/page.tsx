import type { Metadata } from "next";
import { ProductCard } from "@/components/ProductCard";
import { getProducts } from "@/lib/woo";

export const revalidate = 300;
export const metadata: Metadata = { title: "Ofertas" };
export default async function Ofertas() {
  const list = await getProducts({ onSale: true, perPage: 48 });
  return (
    <section className="sec"><span className="kicker">Por tempo limitado</span><h1 className="h2">Ofertas especiais</h1>
      {list.length ? <div className="grid" style={{ marginTop: 20 }}>{list.map((p) => <ProductCard key={p.id} p={p} />)}</div> : <p>Nenhuma oferta ativa no momento.</p>}
    </section>
  );
}
