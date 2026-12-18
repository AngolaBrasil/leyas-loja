"use client";
import { useMemo, useState } from "react";
import { useRouter } from "next/navigation";
import { brl, whatsappUrl } from "@/lib/format";
import type { Product, Variation } from "@/lib/types";
import { useCart } from "./CartProvider";
import { Frete } from "./Frete";

/**
 * Seleção de variações (cor, capacidade...) usando somente combinações que existem no WooCommerce.
 * Opção sem variação correspondente às escolhas atuais aparece riscada (indisponível).
 */
export function ProductBuy({ product, variations }: { product: Product; variations: Variation[] }) {
  const router = useRouter();
  const { add } = useCart();
  const varAttrs = product.attributes.filter((a) => a.hasVariations);
  const first = variations.find((v) => v.inStock) || variations[0];
  const [sel, setSel] = useState<Record<string, string>>(first ? { ...first.attributes } : {});
  const [qty, setQty] = useState(1);
  const [img, setImg] = useState(0);
  const [added, setAdded] = useState(false);

  const matches = (v: Variation, s: Record<string, string>) =>
    Object.entries(s).every(([k, val]) => !v.attributes[k] || v.attributes[k] === val); // "" no WC = qualquer valor
  const current = useMemo(
    () => (product.type === "variable" ? variations.find((v) => varAttrs.every((a) => sel[a.taxonomy]) && matches(v, sel)) : undefined),
    [sel, variations], // eslint-disable-line react-hooks/exhaustive-deps
  );
  const available = (tax: string, slug: string) => variations.some((v) => v.inStock && matches(v, { ...sel, [tax]: slug }));

  function choose(tax: string, slug: string) {
    const next = { ...sel, [tax]: slug };
    // Se a combinação não existe, ajusta os outros atributos para a primeira variação válida com essa escolha.
    if (!variations.some((v) => matches(v, next))) {
      const v = variations.find((x) => x.attributes[tax] === slug && x.inStock) || variations.find((x) => x.attributes[tax] === slug);
      if (v) Object.assign(next, v.attributes);
    }
    setSel(next);
    setImg(0);
  }

  const prices = current?.prices || product.prices;
  const inStock = product.type === "variable" ? !!current?.inStock : product.inStock;
  const sku = current?.sku || product.sku;
  const gallery = [...(current?.image ? [{ src: current.image, alt: product.name }] : []), ...product.images].filter(
    (g, i, arr) => arr.findIndex((x) => x.src === g.src) === i,
  );
  const label = varAttrs.map((a) => a.terms.find((t) => t.slug === sel[a.taxonomy])?.name).filter(Boolean).join(" · ");
  const freteItems = product.type === "variable"
    ? current ? [{ id: current.id, quantity: qty, variation: Object.entries(current.attributes).map(([attribute, value]) => ({ attribute, value })) }] : []
    : [{ id: product.id, quantity: qty }];

  function addToCart(go?: boolean) {
    if (!inStock) return;
    add({
      productId: product.id, variationId: current?.id, slug: product.slug, name: product.name, variationLabel: label || undefined,
      image: gallery[0]?.src, unitPrice: prices.price, quantity: qty,
    });
    if (go) router.push("/carrinho");
    else { setAdded(true); setTimeout(() => setAdded(false), 1800); }
  }

  return (
    <div className="pdp">
      <div className="gal">
        <div className="thumbs">
          {gallery.map((g, i) => (
            <button key={g.src} aria-label={`Foto ${i + 1}`} aria-current={i === img} onClick={() => setImg(i)}><img src={g.src} alt="" /></button>
          ))}
        </div>
        <div className="stage">{gallery[img] && <img src={gallery[img].src} alt={gallery[img].alt} />}</div>
      </div>
      <div>
        <div className="meta">
          <span className={`pill${inStock ? "" : " no"}`}>{inStock ? "Em estoque" : "Indisponível"}</span>
          <span>SKU: <b>{sku}</b></span>
          {product.rating && <span>★ {product.rating.average.toFixed(1)} ({product.rating.count} avaliações)</span>}
        </div>
        <h1>{product.name}</h1>
        <div className="lead" dangerouslySetInnerHTML={{ __html: product.shortDescription }} />
        <div className="pbox">
          <div className="price">{prices.sale !== null && <s>{brl(prices.regular)}</s>}{brl(prices.price)}</div>
          <div className="small">Pix ou cartão de crédito (parcelamento conforme as condições do pagamento)</div>
        </div>

        {varAttrs.map((a) => {
          const isColor = a.taxonomy === "pa_cor" || a.terms.some((t) => t.hex);
          const chosen = a.terms.find((t) => t.slug === sel[a.taxonomy]);
          return (
            <div className="opt" key={a.taxonomy}>
              <div className="lbl" id={`l-${a.taxonomy}`}>{a.name}: <span>{chosen?.name || "selecione"}</span></div>
              <div className="chips" role="radiogroup" aria-labelledby={`l-${a.taxonomy}`}>
                {a.terms.map((t) => {
                  const ok = available(a.taxonomy, t.slug);
                  return (
                    <button key={t.slug} type="button" role="radio" aria-checked={sel[a.taxonomy] === t.slug} aria-disabled={!ok}
                      title={ok ? t.name : `${t.name} – indisponível nesta combinação`} className={`chip${isColor ? "" : " tx"}`}
                      onClick={() => choose(a.taxonomy, t.slug)}>
                      {isColor && <span className="d" style={{ background: t.hex || "#ccc" }} />}{t.name}
                    </button>
                  );
                })}
              </div>
            </div>
          );
        })}

        <div className="pbuy">
          <div className="step">
            <button type="button" aria-label="Diminuir quantidade" onClick={() => setQty((q) => Math.max(1, q - 1))}>−</button>
            <span aria-live="polite">{qty}</span>
            <button type="button" aria-label="Aumentar quantidade" onClick={() => setQty((q) => Math.min(999, q + 1))}>+</button>
          </div>
          <button className="btn b-gr" disabled={!inStock} onClick={() => addToCart()}>{added ? "Adicionado ✓" : "Adicionar ao carrinho"}</button>
          <button className="btn b-or" disabled={!inStock} onClick={() => addToCart(true)}>Comprar agora</button>
        </div>

        <Frete items={freteItems} />

        <div className="ctas">
          <a className="btn b-ol" href={`/atacado?produto=${encodeURIComponent(product.name)}`}>Orçamento para atacado</a>
          <a className="btn b-wa" href={whatsappUrl(`Olá! Tenho interesse em: ${product.name}${label ? ` (${label})` : ""}`)} target="_blank" rel="noopener">Dúvidas no WhatsApp</a>
        </div>
      </div>
    </div>
  );
}
