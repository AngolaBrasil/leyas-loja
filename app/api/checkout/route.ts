import { NextResponse } from "next/server";
import { WC, isDemo } from "@/lib/woo";

/**
 * Envia o carrinho para o checkout nativo do WooCommerce (onde ficam pagamentos, frete, cupons e conta).
 * O plugin Leyas Complementos recebe ?leyas_checkout=..., recria o carrinho com preços do próprio WooCommerce
 * e redireciona para /finalizar-compra/. Nenhum preço vindo do navegador é usado.
 */
export async function POST(req: Request) {
  let body: { items?: { id: number; variationId?: number; quantity: number }[] };
  try { body = await req.json(); } catch { return NextResponse.json({ message: "Requisição inválida." }, { status: 400 }); }
  const items = (body.items || []).slice(0, 50)
    .filter((i) => Number.isInteger(i.id) && i.id > 0 && Number.isInteger(i.quantity) && i.quantity > 0 && i.quantity <= 999)
    .map((i) => [i.id, Number.isInteger(i.variationId) ? i.variationId : 0, i.quantity]);
  if (!items.length) return NextResponse.json({ message: "Carrinho vazio." }, { status: 400 });
  if (isDemo) return NextResponse.json({ message: "Modo demonstração: conecte o WooCommerce (WC_STORE_URL) para finalizar compras de verdade." });
  const payload = Buffer.from(JSON.stringify(items)).toString("base64url");
  return NextResponse.json({ url: `${WC}/?leyas_checkout=${payload}` });
}
