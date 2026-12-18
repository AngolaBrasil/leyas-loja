const brlFmt = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" });
export const brl = (v: number) => brlFmt.format(v);

/** Store API devolve preços em unidades menores (centavos) como string. */
export const fromMinor = (v: string | number | undefined | null, minor = 2): number =>
  v === undefined || v === null || v === "" ? 0 : Number(v) / 10 ** minor;

/** Remove tags para usar descrição em metadados. */
export const stripTags = (html: string) => html.replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim();

export const whatsappUrl = (text: string) => {
  const n = (process.env.NEXT_PUBLIC_WHATSAPP || "").replace(/\D/g, "");
  return `https://wa.me/${n}?text=${encodeURIComponent(text)}`;
};

export const COLOR_HEX: Record<string, string> = {
  azul: "#1E5BD8", vermelho: "#D62828", amarelo: "#F5C518", verde: "#2E9E44", laranja: "#F58B24",
  branco: "#FFFFFF", preto: "#141414", cinza: "#8A8F94", marrom: "#7B4B2A", transparente: "#E9F1F4",
};
