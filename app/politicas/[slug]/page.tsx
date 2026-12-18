import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { getWpPage } from "@/lib/pages";

export const revalidate = 3600;
const T: Record<string, string> = { privacidade: "Política de privacidade", entrega: "Política de entrega", "trocas-e-devolucoes": "Trocas e devoluções", "termos-de-uso": "Termos de uso" };
type Props = { params: Promise<{ slug: string }> };
export async function generateMetadata({ params }: Props): Promise<Metadata> { const { slug } = await params; return { title: T[slug] || "Política" }; }
export default async function Politica({ params }: Props) {
  const { slug } = await params;
  if (!T[slug]) notFound();
  const p = await getWpPage(slug);
  return (
    <>
      <div className="page-hd"><h1 className="h2">{T[slug]}</h1></div>
      <section className="sec prose">{p ? <div dangerouslySetInnerHTML={{ __html: p.html }} /> :
        <p>Texto pendente. Crie no WordPress uma página com o slug “{slug}”; ela aparece aqui automaticamente. O conteúdo jurídico deve ser revisado pela Leyas.</p>}</section>
    </>
  );
}
