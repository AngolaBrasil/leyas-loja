export type Money = { price: number; regular: number; sale: number | null };

export type Term = { id: number; name: string; slug: string; hex?: string };
export type Attribute = { id: number; name: string; taxonomy: string; hasVariations: boolean; terms: Term[] };

export type Variation = {
  id: number;
  sku: string;
  attributes: Record<string, string>; // taxonomy -> term slug, ex.: { pa_cor: "azul" }
  prices: Money | null;
  inStock: boolean;
  image?: string;
};

export type Product = {
  id: number;
  slug: string;
  name: string;
  sku: string;
  type: "simple" | "variable" | string;
  shortDescription: string; // HTML vindo do WooCommerce
  description: string; // HTML vindo do WooCommerce
  prices: Money;
  priceRange?: { min: number; max: number };
  images: { src: string; alt: string }[];
  categories: { id: number; name: string; slug: string }[];
  attributes: Attribute[];
  variations: { id: number; attributes: Record<string, string> }[];
  inStock: boolean;
  onSale: boolean;
  featured?: boolean;
  badge?: string;
  rating?: { average: number; count: number };
};

export type Category = { id: number; name: string; slug: string; parent: number; count: number; image?: string; description?: string };

export type ShippingRate = { id: string; name: string; price: number | null; deliveryTime: string; note?: string };

export type CartLine = {
  productId: number;
  variationId?: number;
  slug: string;
  name: string;
  variationLabel?: string;
  image?: string;
  unitPrice: number;
  quantity: number;
};
