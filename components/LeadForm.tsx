"use client";
import { useState } from "react";

const SEG = ["Condomínio", "Restaurante", "Hospital/Clínica", "Escola", "Supermercado", "Empresa de limpeza", "Revendedor", "Outro"];

export function LeadForm({ tipo = "atacado", produto = "" }: { tipo?: "atacado" | "contato"; produto?: string }) {
  const [state, setState] = useState<"idle" | "sending" | "ok" | "err">("idle");
  const [msg, setMsg] = useState("");
  async function submit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setState("sending");
    const data = Object.fromEntries(new FormData(e.currentTarget).entries());
    try {
      const r = await fetch("/api/lead", { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ ...data, tipo }) });
      const j = await r.json();
      if (!r.ok) throw new Error(j.error);
      setMsg(j.demo ? "Modo demonstração: a mensagem não foi enviada. Na loja conectada ela chega no e-mail comercial e em “Leads Leyas”." : "Recebemos sua mensagem. Retornaremos em breve.");
      setState("ok");
    } catch (e) {
      setMsg(e instanceof Error && e.message ? e.message : "Não foi possível enviar. Tente pelo WhatsApp.");
      setState("err");
    }
  }
  if (state === "ok") return <p className="box" role="status">{msg}</p>;
  return (
    <form className="form" onSubmit={submit}>
      <input type="text" name="website" tabIndex={-1} autoComplete="off" className="sr" aria-hidden="true" />
      <label>Nome*<input name="nome" required maxLength={120} autoComplete="name" /></label>
      {tipo === "atacado" && <label>Empresa<input name="empresa" maxLength={160} autoComplete="organization" /></label>}
      {tipo === "atacado" && <label>CPF ou CNPJ<input name="doc" maxLength={20} inputMode="numeric" /></label>}
      {tipo === "atacado" && (
        <label>Segmento<select name="segmento" defaultValue=""><option value="">Selecione</option>{SEG.map((s) => <option key={s}>{s}</option>)}</select></label>
      )}
      <label>E-mail*<input type="email" name="email" required maxLength={160} autoComplete="email" /></label>
      <label>WhatsApp*<input type="tel" name="tel" required maxLength={20} autoComplete="tel" /></label>
      <label className="full">{tipo === "atacado" ? "Produtos e quantidades*" : "Mensagem*"}
        <textarea name="mensagem" rows={5} required maxLength={3000} defaultValue={produto ? `${produto} – quantidade: ` : ""} /></label>
      <label className="full ck"><input type="checkbox" name="consent" value="1" required /> Autorizo o uso dos meus dados para retorno deste contato, conforme a <a href="/politicas/privacidade" style={{ textDecoration: "underline" }}>política de privacidade</a>.</label>
      {state === "err" && <p className="err full" role="alert">{msg}</p>}
      <button className="btn b-or full" disabled={state === "sending"}>{state === "sending" ? "Enviando…" : tipo === "atacado" ? "Solicitar orçamento" : "Enviar mensagem"}</button>
    </form>
  );
}
