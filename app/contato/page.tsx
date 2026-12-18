import type { Metadata } from "next";
import { LeadForm } from "@/components/LeadForm";
import { whatsappUrl } from "@/lib/format";

export const metadata: Metadata = { title: "Contato" };
export default function Contato() {
  return (
    <>
      <div className="page-hd"><h1 className="h2">Fale com a Leyas</h1><p>WhatsApp: [pendente] · E-mail: [pendente] · Endereço: [pendente] · Horário: [pendente]</p>
        <div className="ctas" style={{ marginTop: 18 }}><a className="btn b-wa" href={whatsappUrl("Olá! Vim pelo site da Leyas.")} target="_blank" rel="noopener">WhatsApp</a></div></div>
      <section className="sec"><LeadForm tipo="contato" /></section>
    </>
  );
}
