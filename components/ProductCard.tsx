import Link from "next/link";
import { brl } from "@/lib/format";
import type { Product } from "@/lib/types";
import { AddSimple } from "./AddSimple";

export function ProductCard({ p }: { p: Product }) {
  const href = `/produto/${p.slug}`;
  const color = p.attributes.find((a) => a.taxonomy === "pa_cor");
  const img = p.images[0];
  return (
    <article className="card">
      {p.badge && <span className={`tag${p.badge === "Oferta" ? " o" : ""}`}>{p.badge}</span>}
      <Link href={href} className="ph" aria-label={p.name}>
        {img ? <img src={img.src} alt={img.alt} loading="lazy" /> : <span className="small">Sem foto</span>}
      </Link>
      {p.categories[0] && <span className="cat-l">{p.categories[p.categories.length - 1].name}</span>}
      <h3><Link href={href}>{p.name}</Link></h3>
      <div className="price">
        {p.prices.sale !== null && <s>{brl(p.prices.regular)}</s>}
        {p.priceRange && p.priceRange.min !== p.priceRange.max ? <>a partir de {brl(p.priceRange.min)}</> : brl(p.prices.price)}
      </div>
      {color && (
        <div className="dots" aria-label={`${color.terms.length} cores disponíveis`}>
          {color.terms.slice(0, 6).map((t) => <i key={t.slug} title={t.name} style={{ background: t.hex || "#ccc" }} />)}
          {color.terms.length > 6 && <em>+{color.terms.length - 6}</em>}
        </div>
      )}
      {p.type === "variable" ? (
        <Link className="btn b-gr" href={href}>{color ? "Escolher cor" : "Ver opções"}</Link>
      ) : (
        <AddSimple p={{ id: p.id, slug: p.slug, name: p.name, price: p.prices.price, image: img?.src }} disabled={!p.inStock} />
      )}
    </article>
  );
}
