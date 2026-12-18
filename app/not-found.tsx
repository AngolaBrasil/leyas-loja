import Link from "next/link";
export default function NotFound() {
  return <section className="sec" style={{ textAlign: "center" }}><h1 className="h2">Página não encontrada</h1><p>O endereço pode ter mudado.</p>
    <div className="ctas" style={{ justifyContent: "center" }}><Link className="btn b-or" href="/">Ir para a loja</Link><Link className="btn b-gr" href="/ofertas">Ver ofertas</Link></div></section>;
}
