"use client";
import { useState } from "react";
import { useCart } from "./CartProvider";

export function AddSimple({ p, disabled }: { p: { id: number; slug: string; name: string; price: number; image?: string }; disabled?: boolean }) {
  const { add } = useCart();
  const [ok, setOk] = useState(false);
  return (
    <button
      className="btn b-gr"
      disabled={disabled}
      onClick={() => {
        add({ productId: p.id, slug: p.slug, name: p.name, image: p.image, unitPrice: p.price, quantity: 1 });
        setOk(true);
        setTimeout(() => setOk(false), 1500);
      }}
    >
      {disabled ? "Indisponível" : ok ? "Adicionado ✓" : "Comprar"}
    </button>
  );
}
