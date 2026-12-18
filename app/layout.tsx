import type { Metadata } from "next";
import Link from "next/link";
import { Inter, Montserrat } from "next/font/google";
import "./globals.css";
import { CartProvider } from "@/components/CartProvider";
import { CartButton } from "@/components/CartButton";
import { Icon } from "@/components/Icon";
import { isDemo } from "@/lib/woo";
import { whatsappUrl } from "@/lib/format";

const inter = Inter({ subsets: ["latin"], variable: "--font-inter", display: "swap" });
const montserrat = Montserrat({ subsets: ["latin"], weight: ["600", "700", "800"], variable: "--font-montserrat", display: "swap" });
const SITE = process.env.NEXT_PUBLIC_SITE_URL || "http://localhost:3000";

export const metadata: Metadata = {
  metadataBase: new URL(SITE),
  title: { default: "Leyas Distribuidora | Sacos de lixo, limpeza e descartáveis", template: "%s | Leyas Distribuidora" },
  description: "Sacos de lixo, embalagens, descartáveis e produtos de limpeza para casa e empresa. Pix, cartão e várias opções de frete.",
  openGraph: { type: "website", locale: "pt_BR", siteName: "Leyas Distribuidora" },
  icons: { icon: "/img/leyas-logo.png" },
};

const DEP = [
  ["Sacos de lixo", "/categoria/sacos-de-lixo"], ["Sacos coloridos", "/categoria/sacos-coloridos"], ["Embalagens", "/categoria/embalagens"],
  ["Limpeza", "/categoria/limpeza"], ["Descartáveis", "/categoria/descartaveis"], ["Higiene", "/categoria/higiene"], ["Atacado", "/atacado"],
];

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="pt-BR" className={`${inter.variable} ${montserrat.variable}`}>
      <body>
        <CartProvider>
          {isDemo && <div className="demo">Modo demonstração: catálogo, preços e frete ilustrativos. Conecte o WooCommerce em WC_STORE_URL para dados reais.</div>}
          <div className="top"><div className="wrap">
            <span><b>✓</b>Entregas conforme cobertura logística</span><span><b>✓</b>Compra 100% segura</span><span><b>✓</b>Pix, cartão e boleto</span>
            <a href={whatsappUrl("Olá! Vim pelo site da Leyas.")} target="_blank" rel="noopener"><b>WhatsApp</b>Fale com a gente</a>
          </div></div>
          <header className="hd">
            <div className="wrap hmain">
              <Link className="logo" href="/" aria-label="Leyas Distribuidora – início"><img src="/img/leyas-logo.png" alt="Leyas Distribuidora" width={48} height={64} /></Link>
              <form className="search" role="search" action="/busca">
                <Icon name="search" />
                <input name="q" aria-label="Buscar produtos" placeholder="Busque por sacos de lixo, detergente, copos..." />
                <button>Buscar</button>
              </form>
              <div className="acts">
                <a className="act acc-l" href="/minha-conta"><Icon name="user" size={24} /><span><b>Minha conta</b>Pedidos e dados</span></a>
                <CartButton />
              </div>
            </div>
            <nav className="dep" aria-label="Departamentos"><div className="wrap">
              <Link href="/categorias"><Icon name="menu" />Todas as categorias</Link>
              {DEP.map(([n, h]) => <Link key={h} href={h}>{n}</Link>)}
              <Link className="of" href="/ofertas">Ofertas</Link>
            </div></nav>
          </header>
          <main className="wrap">{children}</main>
          <footer className="ft"><div className="wrap">
            <div className="cols">
              <div><span className="flogo"><img src="/img/leyas-logo.png" alt="Leyas Distribuidora" width={54} height={72} /></span>
                <p style={{ maxWidth: 280, lineHeight: 1.6 }}>Sacos de lixo, embalagens, descartáveis e produtos de limpeza para casa e empresa.</p></div>
              <div><h4>Institucional</h4><Link href="/sobre">Sobre a Leyas</Link><Link href="/contato">Contato</Link><Link href="/atacado">Comprar no atacado</Link></div>
              <div><h4>Minha conta</h4><a href="/minha-conta">Minha conta</a><a href="/minha-conta">Meus pedidos</a><Link href="/carrinho">Carrinho</Link></div>
              <div><h4>Políticas</h4><Link href="/politicas/privacidade">Privacidade</Link><Link href="/politicas/entrega">Entrega</Link><Link href="/politicas/trocas-e-devolucoes">Trocas e devoluções</Link><Link href="/politicas/termos-de-uso">Termos de uso</Link></div>
              <div><h4>Pagamento</h4><div className="pay"><span>Pix</span><span>Cartão de crédito</span><span>Boleto</span></div>
                <h4 style={{ marginTop: 18 }}>Segurança</h4><div className="pay"><span>Site com SSL</span><span>LGPD</span></div></div>
            </div>
            <div className="legal"><span>Leyas Distribuidora · CNPJ [pendente] · Endereço [pendente]</span><span>Desenvolvido por CONEKTAH | Potencial Bullets</span></div>
          </div></footer>
          <nav className="mnav" aria-label="Navegação rápida">
            <Link href="/"><Icon name="home" />Início</Link><Link href="/categorias"><Icon name="menu" />Categorias</Link>
            <Link href="/carrinho"><Icon name="cart" />Carrinho</Link><a href="/minha-conta"><Icon name="user" />Conta</a>
          </nav>
        </CartProvider>
      </body>
    </html>
  );
}
