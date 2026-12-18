import { redirect } from "next/navigation";
import { WC, isDemo } from "@/lib/woo";

/** Conta, pedidos e senha ficam no WooCommerce (seguro e sem duplicar login). */
export default function MinhaConta() {
  if (!isDemo) redirect(`${WC}/minha-conta/`);
  return <section className="sec"><h1 className="h2">Minha conta</h1><p>Modo demonstração: na loja conectada este link abre a área “Minha conta” do WooCommerce (pedidos, endereços, dados e senha).</p></section>;
}
