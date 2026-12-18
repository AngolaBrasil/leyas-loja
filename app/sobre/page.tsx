import type { Metadata } from "next";
import { getWpPage } from "@/lib/pages";

export const revalidate = 3600;
export const metadata: Metadata = { title: "Sobre a Leyas" };
export default async function Sobre() {
  const p = await getWpPage("sobre");
  return (
    <>
      <div className="page-hd"><h1 className="h2">{p?.title || "Sobre a Leyas Distribuidora"}</h1></div>
      <section className="sec prose">{p ? <div dangerouslySetInnerHTML={{ __html: p.html }} /> :
        <p>A Leyas Distribuidora atende residências, empresas, condomínios e revendedores com sacos de lixo, embalagens, descartáveis e produtos de limpeza. [Texto final pendente: história, missão e diferenciais. Edite a página “sobre” no WordPress.]</p>}</section>
    </>
  );
}
