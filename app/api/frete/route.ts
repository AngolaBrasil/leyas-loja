import { NextResponse } from "next/server";
import { WC, isDemo } from "@/lib/woo";
import { fromMinor } from "@/lib/format";
import type { ShippingRate } from "@/lib/types";

type Item = { id: number; quantity: number; variation?: { attribute: string; value: string }[] };

/**
 * Cota o frete usando o carrinho da WooCommerce Store API: cria um carrinho temporário (Cart-Token),
 * adiciona os itens e informa o CEP. Os valores vêm dos métodos configurados no WooCommerce
 * (Correios PAC/SEDEX, Melhor Envio, retirada, taxa fixa, frete grátis...).
 */
export async function POST(req: Request) {
  let body: { postcode?: string; items?: Item[] };
  try { body = await req.json(); } catch { return NextResponse.json({ error: "Requisição inválida." }, { status: 400 }); }
  const postcode = String(body.postcode || "").replace(/\D/g, "");
  const items = (Array.isArray(body.items) ? body.items : []).slice(0, 50).filter((i) => Number.isInteger(i.id) && i.id > 0 && Number.isInteger(i.quantity) && i.quantity > 0 && i.quantity <= 999);
  if (postcode.length !== 8) return NextResponse.json({ error: "CEP inválido." }, { status: 400 });
  if (!items.length) return NextResponse.json({ error: "Nenhum item para cotar." }, { status: 400 });

  if (isDemo) {
    const rates: ShippingRate[] = [
      { id: "demo:pac", name: "Correios PAC", price: null, deliveryTime: "", note: "calculado pelos Correios na loja conectada" },
      { id: "demo:sedex", name: "Correios SEDEX", price: null, deliveryTime: "", note: "calculado pelos Correios na loja conectada" },
      { id: "demo:me", name: "Transportadoras (Jadlog, Loggi, J&T...)", price: null, deliveryTime: "", note: "via Melhor Envio" },
      { id: "demo:regional", name: "Entrega regional Leyas", price: null, deliveryTime: "", note: "se o CEP estiver na zona local" },
      { id: "demo:pickup", name: "Retirada no local", price: 0, deliveryTime: "" },
    ];
    return NextResponse.json({ demo: true, rates });
  }

  const base = `${WC}/wp-json/wc/store/v1`;
  try {
    const init = await fetch(`${base}/cart`, { cache: "no-store" });
    const token = init.headers.get("Cart-Token");
    if (!token) throw new Error("Store API não devolveu Cart-Token.");
    const h = { "Content-Type": "application/json", "Cart-Token": token };
    for (const it of items) {
      const r = await fetch(`${base}/cart/add-item`, { method: "POST", headers: h, cache: "no-store", body: JSON.stringify({ id: it.id, quantity: it.quantity, variation: it.variation || [] }) });
      if (!r.ok) throw new Error(`Item ${it.id} não pôde ser cotado.`);
    }
    const r = await fetch(`${base}/cart/update-customer`, {
      method: "POST", headers: h, cache: "no-store",
      body: JSON.stringify({ shipping_address: { postcode: postcode.replace(/^(\d{5})/, "$1-"), country: "BR" } }),
    });
    if (!r.ok) throw new Error("Não foi possível informar o CEP.");
    const cart = (await r.json()) as { shipping_rates: { shipping_rates: { rate_id: string; name: string; price: string; delivery_time?: string; currency_minor_unit: number }[] }[] };
    const rates: ShippingRate[] = (cart.shipping_rates || []).flatMap((pkg) =>
      pkg.shipping_rates.map((s) => ({ id: s.rate_id, name: s.name, price: fromMinor(s.price, s.currency_minor_unit ?? 2), deliveryTime: s.delivery_time || "" })),
    );
    rates.sort((a, b) => (a.price ?? 0) - (b.price ?? 0));
    return NextResponse.json({ demo: false, rates });
  } catch (e) {
    console.error("[frete]", e);
    return NextResponse.json({ error: "Não foi possível calcular agora. Tente de novo ou fale no WhatsApp." }, { status: 502 });
  }
}
