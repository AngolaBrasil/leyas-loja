import Link from "next/link";
import { ProductCard } from "@/components/ProductCard";
import { Icon } from "@/components/Icon";
import { getCategories, getProducts } from "@/lib/woo";
import { whatsappUrl } from "@/lib/format";

export const revalidate = 300;

const CORES: [string, string, string][] = [
  ["#1E5BD8", "Azul", "Papel e papelão"], ["#D62828", "Vermelho", "Plástico"], ["#F5C518", "Amarelo", "Metal"], ["#2E9E44", "Verde", "Vidro"],
  ["#F58B24", "Laranja", "Resíduos perigosos"], ["#FFFFFF", "Branco", "Serviços de saúde*"], ["#141414", "Preto", "Rejeito comum"],
];

export default async function Home() {
  const [cats, destaques] = await Promise.all([getCategories(), getProducts({ featured: true, perPage: 5 })]);
  const lista = destaques.length ? destaques : await getProducts({ orderby: "popularity", perPage: 5 });
  const topCats = cats.filter((c) => c.parent === 0 || c.slug === "sacos-coloridos").slice(0, 6);
  return (
    <>
      <section className="hero">
        <img src="/img/hero.jpg" alt="Rolos de sacos de lixo pretos e coloridos" />
        <div className="txt">
          <span className="eyebrow">Distribuidora de limpeza e descartáveis</span>
          <h1>Soluções em limpeza para sua <em>casa e empresa</em></h1>
          <p>Sacos de lixo, embalagens, descartáveis e produtos de limpeza com qualidade e excelente custo-benefício.</p>
          <div className="ctas">
            <Link className="btn b-or" href="/categoria/sacos-de-lixo">Comprar agora <Icon name="chev" size={18} /></Link>
            <Link className="btn b-gh" href="/atacado">Comprar no atacado</Link>
          </div>
          <div className="trust"><span>Pix na hora</span><span>Cartão parcelado</span><span>PAC, SEDEX e transportadoras</span></div>
        </div>
      </section>

      <div className="benef">
        <div><b>Pagamento via Pix</b>Rápido, prático e seguro</div>
        <div><b>Cartão de crédito</b>Parcelamento conforme o pagamento</div>
        <div><b>Diversas opções de frete</b>Correios, transportadoras e retirada</div>
        <div><b>Atendimento especializado</b>Fale com a gente no WhatsApp</div>
        <div><b>Compre no atacado</b>Condições para empresas</div>
      </div>

      <section className="sec">
        <div className="shd"><div><span className="kicker">Departamentos</span><h2>Compre por categoria</h2></div><Link href="/categorias">Ver todas <Icon name="chev" size={16} /></Link></div>
        <div className="cats">
          {topCats.map((c) => (
            <Link className="cat" key={c.id} href={`/categoria/${c.slug}`}>
              <div className="img">{c.image && <img src={c.image} alt={c.name} loading="lazy" />}</div>
              <div className="lb">{c.name}<Icon name="chev" size={16} /></div>
            </Link>
          ))}
        </div>
      </section>

      <section className="sec">
        <div className="shd"><div><span className="kicker">Os favoritos dos clientes</span><h2>Destaques da loja</h2></div><Link href="/categorias">Ver todos os produtos <Icon name="chev" size={16} /></Link></div>
        <div className="grid g5">{lista.map((p) => <ProductCard key={p.id} p={p} />)}</div>
      </section>

      <section className="sec coleta">
        <div className="im"><img src="/img/cat-coloridos.jpg" alt="Sacos de lixo coloridos para coleta seletiva" loading="lazy" /></div>
        <div className="tx">
          <span className="kicker">Um produto, várias cores</span><h2>Sacos coloridos para coleta seletiva</h2>
          <p>Escolha a cor e a capacidade na mesma página. Cada cor ajuda a separar um tipo de resíduo em empresas, condomínios e escolas.</p>
          <div className="legend">{CORES.map(([hex, n, d]) => <div key={n}><i style={{ background: hex }} /><span><b>{n}</b> <small>{d}</small></span></div>)}</div>
          <Link className="btn b-gr" href="/categoria/sacos-coloridos">Escolher cores <Icon name="chev" size={18} /></Link>
          <p className="small">*Confira a norma aplicável ao seu estabelecimento.</p>
        </div>
      </section>

      <section className="sec seg">
        <div>
          <span className="kicker" style={{ color: "var(--verde-claro)" }}>Atacado e B2B</span>
          <h2 style={{ color: "#fff" }}>Fornecedor para o seu negócio</h2>
          <p>Compra com CNPJ, volumes grandes, entrega programada e atendimento dedicado para quem compra todo mês.</p>
          <div className="chips-s">{["Condomínios", "Restaurantes", "Clínicas e hospitais", "Escolas", "Supermercados", "Empresas de limpeza", "Revendedores"].map((s) => <span key={s}>{s}</span>)}</div>
        </div>
        <div className="ctas"><Link className="btn b-or" href="/atacado">Solicitar orçamento</Link><a className="btn b-wa" href={whatsappUrl("Olá! Quero comprar no atacado.")} target="_blank" rel="noopener">WhatsApp empresarial</a></div>
      </section>

      <section className="sec">
        <div className="shd"><div><span className="kicker">Entrega</span><h2>Escolha como receber</h2></div></div>
        <div className="ship">
          <div><b>Correios PAC</b><small>Econômico, para todo o Brasil</small></div>
          <div><b>Correios SEDEX</b><small>Expresso, quando você tem pressa</small></div>
          <div><b>Transportadoras</b><small>Ideal para volumes grandes e fardos</small></div>
          <div><b>Entrega regional</b><small>Frota própria na região da Leyas</small></div>
          <div><b>Retirada no local</b><small>Sem custo de frete</small></div>
        </div>
        <p className="small" style={{ marginTop: 10 }}>Preço e prazo de cada opção aparecem ao informar o CEP no produto ou no carrinho.</p>
      </section>
    </>
  );
}
