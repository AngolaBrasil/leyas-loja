import type { MetadataRoute } from "next";
import { getCategories, getProducts } from "@/lib/woo";

export const revalidate = 3600;
export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const site = process.env.NEXT_PUBLIC_SITE_URL || "http://localhost:3000";
  const [cats, prods] = await Promise.all([getCategories(), getProducts({ perPage: 100 })]);
  return [
    ...["", "/categorias", "/ofertas", "/atacado", "/sobre", "/contato"].map((p) => ({ url: site + p })),
    ...cats.map((c) => ({ url: `${site}/categoria/${c.slug}` })),
    ...prods.map((p) => ({ url: `${site}/produto/${p.slug}` })),
  ];
}
