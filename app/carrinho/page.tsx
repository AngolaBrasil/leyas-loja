"use client";
import Link from "next/link";
import { useState } from "react";
import { lineKey, useCart } from "@/components/CartProvider";
import { Frete } from "@/components/Frete";
import { brl } from "@/lib/format";

export default function CartPage() {
  const { lines, subtotal, setQty, remove } = useCart();
  const [msg, setMsg] = useState("");
  const [going, setGoing] = useState(false);

  async function checkout() {
    setGoing(true); setMsg("");
    try {
      const r = await fetch("/api/checkout", { method: "POST", headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ items: lines.map((l) => ({ id: l.productId, variationId: l.variationId, quantity: l.quantity })) }) });
      const j = await r.json();
      if (j.url) { window.location.href = j.url; return; }
      setMsg(j.message || "Checkout indisponível.");
    } catch { setMsg("Não foi possível abrir o checkout. Tente novamente."); }
    setGoing(false);
  }

  if (!lines.length) return (
    <section className="sec"><h1 className="h2">Meu carrinho</h1><p>Seu carrinho está vazio.</p><Link className="btn b-gr" href="/">Continuar comprando</Link></section>
  );
  return (
    <section className="sec">
      <h1 className="h2" style={{ marginBottom: 20 }}>Meu carrinho</h1>
      <div className="two">
        <div>
          <table className="cart-t"><tbody>
            {lines.map((l) => {
              const k = lineKey(l);
              return (
                <tr key={k}>
                  <td style={{ width: 76 }}>{l.image && <img src={l.image} alt="" />}</td>
                  <td><Link href={`/produto/${l.slug}`}><b>{l.name}</b></Link>{l.variationLabel && <div className="small">{l.variationLabel}</div>}<div className="small">{brl(l.unitPrice)} cada</div></td>
                  <td><div className="step"><button aria-label="Diminuir" onClick={() => setQty(k, l.quantity - 1)}>−</button><span>{l.quantity}</span><button aria-label="Aumentar" onClick={() => setQty(k, l.quantity + 1)}>+</button></div></td>
                  <td style={{ textAlign: "right", fontWeight: 700 }}>{brl(l.unitPrice * l.quantity)}<br /><button className="small" style={{ border: 0, background: "none", textDecoration: "underline" }} onClick={() => remove(k)}>remover</button></td>
                </tr>
              );
            })}
          </tbody></table>
          <Frete items={lines.map((l) => ({ id: l.variationId || l.productId, quantity: l.quantity }))} />
        </div>
        <aside className="cart-sum">
          <div style={{ display: "flex", justifyContent: "space-between" }}><span>Subtotal</span><b>{brl(subtotal)}</b></div>
          <div className="small">Frete, cupom e forma de pagamento (Pix, cartão ou boleto) são escolhidos no checkout seguro.</div>
          <button className="btn b-or" onClick={checkout} disabled={going}>{going ? "Abrindo checkout…" : "Finalizar compra"}</button>
          {msg && <p className="err" role="alert">{msg}</p>}
          <Link className="btn b-ol" href="/">Continuar comprando</Link>
        </aside>
      </div>
    </section>
  );
}
