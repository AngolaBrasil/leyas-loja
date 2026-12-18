"use client";
import { useState } from "react";
import { brl } from "@/lib/format";
import type { ShippingRate } from "@/lib/types";

export function Frete({ items }: { items: { id: number; quantity: number; variation?: { attribute: string; value: string }[] }[] }) {
  const [cep, setCep] = useState("");
  const [rates, setRates] = useState<ShippingRate[] | null>(null);
  const [demo, setDemo] = useState(false);
  const [err, setErr] = useState("");
  const [loading, setLoading] = useState(false);
  const mask = (v: string) => v.replace(/\D/g, "").slice(0, 8).replace(/^(\d{5})(\d)/, "$1-$2");

  async function calc(e: React.FormEvent) {
    e.preventDefault();
    setErr(""); setRates(null);
    const pc = cep.replace(/\D/g, "");
    if (pc.length !== 8) return setErr("Digite um CEP com 8 números.");
    if (!items.length) return setErr("Escolha as opções do produto primeiro.");
    setLoading(true);
    try {
      const r = await fetch("/api/frete", { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ postcode: pc, items }) });
      const j = await r.json();
      if (!r.ok) throw new Error(j.error || "Falha ao calcular");
      setRates(j.rates); setDemo(!!j.demo);
    } catch (e) {
      setErr(e instanceof Error ? e.message : "Falha ao calcular o frete.");
    } finally { setLoading(false); }
  }

  return (
    <form className="box" onSubmit={calc}>
      <b>Calcule o frete e o prazo</b>
      <div className="in">
        <input value={cep} onChange={(e) => setCep(mask(e.target.value))} placeholder="00000-000" inputMode="numeric" aria-label="CEP" />
        <button className="btn b-pe" style={{ padding: "10px 20px" }} disabled={loading}>{loading ? "Calculando…" : "Calcular"}</button>
      </div>
      {err && <p className="err" role="alert">{err}</p>}
      {rates && (rates.length ? (
        <table className="rates"><tbody>
          {rates.map((r) => (
            <tr key={r.id}><td>{r.name}{r.deliveryTime && <div className="small">{r.deliveryTime}</div>}{r.note && <div className="small">{r.note}</div>}</td>
              <td>{r.price === null ? "–" : r.price === 0 ? "Grátis" : brl(r.price)}</td></tr>
          ))}
        </tbody></table>
      ) : <p className="small">Nenhuma modalidade disponível para este CEP. Fale com a gente no WhatsApp.</p>)}
      {demo && <p className="small">Modo demonstração: na loja conectada, preço e prazo vêm em tempo real das transportadoras configuradas no WooCommerce.</p>}
    </form>
  );
}
