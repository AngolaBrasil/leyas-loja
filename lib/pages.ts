import "server-only";
import { WC, isDemo } from "./woo";

/** Páginas institucionais editadas no WordPress (Páginas > slug). Em demonstração, texto provisório. */
export async function getWpPage(slug: string): Promise<{ title: string; html: string } | null> {
  if (isDemo) return null;
  try {
    const r = await fetch(`${WC}/wp-json/wp/v2/pages?slug=${encodeURIComponent(slug)}&_fields=title,content`, { next: { revalidate: 3600 } });
    if (!r.ok) return null;
    const [p] = (await r.json()) as { title: { rendered: string }; content: { rendered: string } }[];
    return p ? { title: p.title.rendered, html: p.content.rendered } : null;
  } catch {
    return null;
  }
}
