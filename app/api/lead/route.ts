import { NextResponse } from "next/server";
import { WC, isDemo } from "@/lib/woo";

const hits = new Map<string, { n: number; t: number }>();
const clean = (v: unknown, max: number) => String(v ?? "").replace(/[\u0000-\u001f\u007f]/g, " ").trim().slice(0, max);

export async function POST(req: Request) {
  const ip = (req.headers.get("x-forwarded-for") || "").split(",")[0].trim() || "anon";
  const now = Date.now();
  const h = hits.get(ip);
  if (h && now - h.t < 600_000 && h.n >= 5) return NextResponse.json({ error: "Muitas tentativas. Tente em alguns minutos." }, { status: 429 });
  hits.set(ip, h && now - h.t < 600_000 ? { n: h.n + 1, t: h.t } : { n: 1, t: now });

  let b: Record<string, unknown>;
  try { b = await req.json(); } catch { return NextResponse.json({ error: "Requisição inválida." }, { status: 400 }); }
  if (b.website) return NextResponse.json({ ok: true }); // honeypot
  const lead = {
    tipo: b.tipo === "contato" ? "contato" : "atacado",
    nome: clean(b.nome, 120), empresa: clean(b.empresa, 160), doc: clean(b.doc, 20), segmento: clean(b.segmento, 60),
    email: clean(b.email, 160), tel: clean(b.tel, 20), mensagem: String(b.mensagem ?? "").trim().slice(0, 3000), consent: b.consent === "1",
  };
  if (!lead.nome || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(lead.email) || !lead.tel || !lead.mensagem) return NextResponse.json({ error: "Preencha os campos obrigatórios." }, { status: 400 });
  if (!lead.consent) return NextResponse.json({ error: "É preciso autorizar o uso dos dados (LGPD)." }, { status: 400 });
  if (isDemo) return NextResponse.json({ ok: true, demo: true });

  const secret = process.env.LEYAS_LEAD_SECRET;
  if (!secret) { console.error("[lead] LEYAS_LEAD_SECRET não configurado"); return NextResponse.json({ error: "Formulário em configuração. Use o WhatsApp." }, { status: 500 }); }
  try {
    const r = await fetch(`${WC}/wp-json/leyas/v1/lead`, { method: "POST", headers: { "Content-Type": "application/json", "X-Leyas-Secret": secret }, body: JSON.stringify(lead), cache: "no-store" });
    if (!r.ok) throw new Error(`HTTP ${r.status}`);
    return NextResponse.json({ ok: true });
  } catch (e) {
    console.error("[lead]", e);
    return NextResponse.json({ error: "Não foi possível enviar agora. Use o WhatsApp." }, { status: 502 });
  }
}
