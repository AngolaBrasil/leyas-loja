import type { Metadata } from "next";
import { LeadForm } from "@/components/LeadForm";
import { whatsappUrl } from "@/lib/format";

export const metadata: Metadata = { title: "Comprar no atacado", description: "Condições especiais para empresas, condomínios, restaurantes, clínicas, escolas e revendedores." };
type Props = { searchParams: Promise<{ produto?: string }> };

export default async function Atacado({ searchParams }: Props) {
  const produto = ((await searchParams).produto || "").slice(0, 160);
  return (
    <>
      <div className="page-hd"><span className="kicker" style={{ color: "var(--verde-claro)" }}>Atacado e B2B</span><h1 className="h2">Comprar no atacado</h1>
        <p>Condições especiais para empresas, condomínios, restaurantes, clínicas, escolas, supermercados, empresas de limpeza e revendedores.</p>
        <div className="ctas" style={{ marginTop: 18 }}><a className="btn b-wa" href={whatsappUrl("Olá! Quero um orçamento no atacado.")} target="_blank" rel="noopener">Falar no WhatsApp</a></div></div>
      <div className="benef">
        <div><b>Descontos por volume</b>Regras comerciais a definir com a Leyas</div><div><b>Compra com CNPJ</b>Nota fiscal para sua empresa</div>
        <div><b>Entrega programada</b>Transportadora ou frota regional</div><div><b>Atendimento dedicado</b>Um consultor para sua conta</div><div><b>Revenda</b>Condições para revendedores</div>
      </div>
      <section className="sec"><h2 style={{ marginBottom: 16 }}>Solicite seu orçamento</h2><LeadForm tipo="atacado" produto={produto} /></section>
    </>
  );
}
