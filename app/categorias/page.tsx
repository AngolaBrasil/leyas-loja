import type { Metadata } from "next";
import Link from "next/link";
import { getCategories } from "@/lib/woo";

export const revalidate = 300;
export const metadata: Metadata = { title: "Todas as categorias" };
export default async function Categorias() {
  const cats = await getCategories();
  return (
    <section className="sec"><h1 className="h2" style={{ marginBottom: 20 }}>Todas as categorias</h1>
      <div className="cats">{cats.map((c) => (
        <Link className="cat" key={c.id} href={`/categoria/${c.slug}`}>
          <div className="img">{c.image && <img src={c.image} alt={c.name} loading="lazy" />}</div><div className="lb">{c.name}</div>
        </Link>))}</div>
    </section>
  );
}
