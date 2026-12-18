"use client";
import Link from "next/link";
import { brl } from "@/lib/format";
import { Icon } from "./Icon";
import { useCart } from "./CartProvider";

export function CartButton() {
  const { count, subtotal } = useCart();
  return (
    <Link className="act cartbtn" href="/carrinho" aria-label={`Carrinho, ${count} itens`}>
      <Icon name="cart" size={24} />
      <span className="badge">{count}</span>
      <span className="lbl"><b>Carrinho</b><span className="sub">{brl(subtotal)}</span></span>
    </Link>
  );
}
