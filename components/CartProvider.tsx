"use client";
import { createContext, useCallback, useContext, useEffect, useMemo, useState } from "react";
import type { CartLine } from "@/lib/types";

type Ctx = {
  lines: CartLine[];
  count: number;
  subtotal: number;
  add: (l: CartLine) => void;
  setQty: (key: string, q: number) => void;
  remove: (key: string) => void;
  clear: () => void;
};
const CartCtx = createContext<Ctx | null>(null);
export const lineKey = (l: Pick<CartLine, "productId" | "variationId">) => `${l.productId}:${l.variationId ?? 0}`;
const KEY = "leyas_cart_v1";

export function CartProvider({ children }: { children: React.ReactNode }) {
  const [lines, setLines] = useState<CartLine[]>([]);
  useEffect(() => {
    try {
      const raw = localStorage.getItem(KEY);
      if (raw) setLines(JSON.parse(raw));
    } catch {}
  }, []);
  const persist = useCallback((next: CartLine[]) => {
    setLines(next);
    try { localStorage.setItem(KEY, JSON.stringify(next)); } catch {}
  }, []);
  const value = useMemo<Ctx>(() => ({
    lines,
    count: lines.reduce((s, l) => s + l.quantity, 0),
    subtotal: lines.reduce((s, l) => s + l.quantity * l.unitPrice, 0),
    add: (l) => {
      const k = lineKey(l);
      const found = lines.find((x) => lineKey(x) === k);
      persist(found ? lines.map((x) => (lineKey(x) === k ? { ...x, quantity: x.quantity + l.quantity } : x)) : [...lines, l]);
    },
    setQty: (k, q) => persist(lines.map((x) => (lineKey(x) === k ? { ...x, quantity: Math.max(1, Math.min(999, q)) } : x))),
    remove: (k) => persist(lines.filter((x) => lineKey(x) !== k)),
    clear: () => persist([]),
  }), [lines, persist]);
  return <CartCtx.Provider value={value}>{children}</CartCtx.Provider>;
}

export function useCart() {
  const c = useContext(CartCtx);
  if (!c) throw new Error("useCart fora do CartProvider");
  return c;
}
